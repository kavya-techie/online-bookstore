<?php
include "../config.php";

if(isset($_POST['add']))
{

$title = $_POST['title'];
$author = $_POST['author'];
$price = $_POST['price'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"../books/".$image);

mysqli_query($conn,
"INSERT INTO books(title,author,price,image)
VALUES('$title','$author','$price','$image')");

header("Location: books.php");

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Book</title>

</head>

<body>

<h2>Add Book</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="title" placeholder="Book Title" required><br><br>

<input type="text" name="author" placeholder="Author" required><br><br>

<input type="number" name="price" placeholder="Price" required><br><br>

<input type="file" name="image" required><br><br>

<button name="add">Add Book</button>

</form>

</body>
</html>