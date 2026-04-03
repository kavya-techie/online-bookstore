<?php

// Database Configuration
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "bookstore";

// Create Connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check Connection
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

// Set Character Encoding
mysqli_set_charset($conn, "utf8");

?>