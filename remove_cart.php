<?php

session_start();
include "config.php";

if(!isset($_SESSION['user_id']))
{
echo "Please login first";
exit();
}

if(isset($_GET['id']))
{

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM cart_items WHERE id='$id'");

}

header("Location: cart.php");

exit();

?>