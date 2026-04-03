<?php

session_start();
include "config.php";

if(!isset($_GET['id']) || !isset($_GET['type']))
{
header("Location: cart.php");
exit();
}

$id = $_GET['id'];
$type = $_GET['type'];

if($type == "plus")
{
mysqli_query($conn,"UPDATE cart_items SET quantity = quantity + 1 WHERE id='$id'");
}

if($type == "minus")
{
mysqli_query($conn,"UPDATE cart_items 
SET quantity = quantity - 1 
WHERE id='$id' AND quantity > 1");
}

header("Location: cart.php");
exit();

?>