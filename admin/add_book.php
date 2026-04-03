<?php
include "../config.php";

if(isset($_POST['submit'])){
$title=$_POST['title'];
$author=$_POST['author'];
$price=$_POST['price'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"../books/".$image);

mysqli_query($conn,"INSERT INTO books(title,author,price,image)
VALUES('$title','$author','$price','$image')");

echo "<script>alert('Book Added Successfully!');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Book</title>

<style>

body{
font-family:Arial;
background:#f5f5f5;
margin:0;
}

.container{
width:40%;
margin:60px auto;
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

h2{
text-align:center;
margin-bottom:20px;
}

input{
width:100%;
padding:10px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:6px;
}

button{
width:100%;
padding:12px;
background:linear-gradient(135deg,#4facfe,#8e44ad);
color:white;
border:none;
border-radius:6px;
cursor:pointer;
font-size:16px;
}

button:hover{
opacity:0.9;
}

</style>

</head>

<body>

<div class="container">

<h2>➕ Add New Book</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="title" placeholder="Book Title" required>

<input type="text" name="author" placeholder="Author Name" required>

<input type="number" name="price" placeholder="Price" required>

<input type="file" name="image" required>

<button name="submit">Add Book</button>

</form>

</div>

</body>
</html>