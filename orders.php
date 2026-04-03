<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id']))
{
echo "Please login first";
exit();
}

$user_id = $_SESSION['user_id'];

$orders = mysqli_query($conn,
"SELECT * FROM orders WHERE user_id='$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>My Orders</title>

<style>

body{
font-family:Arial;
background:#f5f5f5;
padding:40px;
}

.container{
width:90%;
margin:auto;
}

.order-box{
background:white;
padding:20px;
margin-bottom:25px;
border-radius:10px;
box-shadow:0 2px 6px rgba(0,0,0,0.2);
}

.book{
display:flex;
align-items:center;
gap:15px;
margin-top:10px;
}

.book img{
width:60px;
}

/* ORDER TRACKING BAR */

.tracking{
position:relative;
display:flex;
justify-content:space-between;
margin-top:20px;
margin-bottom:20px;
}

.step{
flex:1;
text-align:center;
padding:10px;
border-bottom:4px solid #ddd;
font-size:14px;
}

.step.active{
border-color:#4caf50;
color:#4caf50;
font-weight:bold;
}

/* MOVING DELIVERY TRUCK */

.truck{
position:absolute;
bottom:-18px;
font-size:22px;
transform:scaleX(-1);
left:0;
transition:left 1.5s cubic-bezier(.4,0,.2,1);
}

/* BACK BUTTON */

.back-btn{
padding:10px 18px;
background:#111;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
margin-bottom:25px;
font-weight:bold;
}

</style>

</head>

<body>

<a href="home.php">
<button class="back-btn">← Back to Home</button>
</a>

<div class="container">

<h2>📦 My Orders</h2>

<?php while($order = mysqli_fetch_assoc($orders)) { ?>

<?php
$status = $order['status'];

$steps = [
"Order Placed",
"Packed",
"Shipped",
"Out for Delivery",
"Delivered"
];
?>

<div class="order-box">

<p><b>Order ID:</b> <?php echo $order['id']; ?></p>
<p><b>Date:</b> <?php echo $order['order_date']; ?></p>
<p><b>Payment:</b> <?php echo $order['payment_method']; ?></p>
<p><b>Status:</b> <?php echo $order['status']; ?></p>
<p><b>Total:</b> ₹<?php echo $order['total_amount']; ?></p>
<a href="track_order.php?id=<?php echo $order['id']; ?>">
<button style="
margin-top:10px;
padding:10px 16px;
background:#4facfe;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
">
📍 Track Order
</button>
</a>

<?php
$status = ucwords(strtolower($order['status']));

$steps = [
"Order Placed",
"Packed",
"Shipped",
"Out for Delivery",
"Delivered"
];

$index = array_search($status, $steps);

if($index === false){
$index = 0;
}

$positions = [0, 25, 50, 75, 95];

$truck_pos = $positions[$index];
?>
<!-- TRACKING BAR -->

<div class="tracking">

<?php
foreach($steps as $step){

$active = "";

if(array_search($step,$steps) <= array_search($status,$steps)){
$active = "active";
}

echo "<div class='step $active'>$step</div>";
}
?>

<div class="truck" data-pos="<?php echo $truck_pos; ?>">🚚</div>

</div>

<h4>Books</h4>

<?php

$order_id = $order['id'];

$items = mysqli_query($conn,
"SELECT order_items.*, books.title, books.image
FROM order_items
JOIN books ON order_items.book_id = books.id
WHERE order_items.order_id='$order_id'");

while($item = mysqli_fetch_assoc($items))
{
?>

<div class="book">

<img src="books/<?php echo $item['image']; ?>">

<div>

<b><?php echo $item['title']; ?></b>

<p>Quantity: <?php echo $item['quantity']; ?></p>

</div>

</div>

<?php } ?>

</div>

<?php } ?>

</div>

<script>

document.addEventListener("DOMContentLoaded", function(){

let trucks = document.querySelectorAll(".truck");

trucks.forEach(function(truck){

let pos = truck.getAttribute("data-pos");

setTimeout(function(){
truck.style.left = pos + "%";
},200);

});

});

</script>
</body>
</html>