<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id']))
{
header("Location: login.php");
exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_GET['book_id']))
{
$book_id = $_GET['book_id'];

mysqli_query($conn,
"DELETE FROM wishlist 
WHERE user_id='$user_id' AND book_id='$book_id'");
}

header("Location: wishlist.php");
exit();
?>