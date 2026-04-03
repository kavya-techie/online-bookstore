<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "bookstore";

$conn = new mysqli($host,$user,$password);

$sql = file_get_contents("database/bookstore.sql");

$conn->multi_query($sql);

echo "Database Restored Successfully 💗";

?>