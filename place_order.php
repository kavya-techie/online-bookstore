<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id']))
{
echo "Please login first";
exit();
}

$user_id = $_SESSION['user_id'];

/* get payment method and address */

$payment_method = $_POST['payment_method'];
$address = $_POST['address'];
$encoded_address = urlencode($address);

$api_key = "be12f0794eec41dc899b2e6ee8b686b6";

$url = "https://api.opencagedata.com/geocode/v1/json?q=$encoded_address&key=$api_key";

$response = file_get_contents($url);
$data = json_decode($response, true);

/* GET LAT LNG */
$lat = $data['results'][0]['geometry']['lat'] ?? 10.7905;
$lng = $data['results'][0]['geometry']['lng'] ?? 78.7047;

$date = date("Y-m-d H:i:s");

/* -----------------------------
   Convert Address → Coordinates
------------------------------ */

$encoded_address = urlencode($address);

$url = "https://nominatim.openstreetmap.org/search?format=json&q=".$encoded_address;

$response = file_get_contents($url);

$data = json_decode($response,true);

if(!empty($data)){
$lat = $data[0]['lat'];
$lon = $data[0]['lon'];
}else{
/* fallback location */
$lat = 10.7905;
$lon = 78.7047;
}

/* -----------------------------
   calculate total
------------------------------ */

$cart = mysqli_query($conn,
"SELECT cart_items.*, books.price
FROM cart_items
JOIN books ON cart_items.book_id = books.id
WHERE cart_items.user_id='$user_id'");

$total = 0;

while($row = mysqli_fetch_assoc($cart))
{
$total += $row['price'] * $row['quantity'];
}

/* -----------------------------
   insert order
------------------------------ */

mysqli_query($conn,
"INSERT INTO orders(user_id,total_amount,status,payment_method,order_date,latitude,longitude)
VALUES('$user_id','$total','Order Placed','$payment_method','$date','$lat','$lon')");

$order_id = mysqli_insert_id($conn);

/* -----------------------------
   insert order items
------------------------------ */

$cart = mysqli_query($conn,
"SELECT * FROM cart_items WHERE user_id='$user_id'");

while($row = mysqli_fetch_assoc($cart))
{

mysqli_query($conn,
"INSERT INTO order_items(order_id,book_id,quantity)
VALUES('$order_id','".$row['book_id']."','".$row['quantity']."')");

}

/* -----------------------------
   clear cart
------------------------------ */

mysqli_query($conn,
"DELETE FROM cart_items WHERE user_id='$user_id'");

/* redirect */

header("Location: orders.php");

?>