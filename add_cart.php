<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id']))
{
header("Location: login.php");
exit();
}

$user_id = $_SESSION['user_id'];
$book_id = $_GET['book_id'];

/* check if book already exists */

$check = mysqli_query($conn,
"SELECT * FROM cart_items WHERE user_id='$user_id' AND book_id='$book_id'");

if(mysqli_num_rows($check) > 0)
{
mysqli_query($conn,
"UPDATE cart_items 
SET quantity = quantity + 1
WHERE user_id='$user_id' AND book_id='$book_id'");
}
else
{
mysqli_query($conn,
"INSERT INTO cart_items(user_id,book_id,quantity)
VALUES('$user_id','$book_id',1)");
}

/* return to same page */

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>