<?php
include "config.php";

$user_id = $_SESSION['user_id'];

$count_query = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id'");
$cart_count = mysqli_num_rows($count_query);
?>