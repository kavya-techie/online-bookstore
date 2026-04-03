<?php
include "config.php";

$id = $_GET['id'];

$category = mysqli_query($conn,"SELECT * FROM categories WHERE id='$id'");
$cat = mysqli_fetch_assoc($category);

$books = mysqli_query($conn,"SELECT * FROM books WHERE category_id='$id'");
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $cat['category_name']; ?></title>

<style>
body{
font-family:Arial;
background:#f5f5f5;
margin:0;
}

.container{
width:90%;
margin:40px auto;
}

h2{
margin-bottom:20px;
}

.books{
display:flex;
flex-wrap:wrap;
gap:20px;
}

.book{
width:180px;
background:white;
padding:10px;
border-radius:10px;
text-align:center;
box-shadow:0 2px 6px rgba(0,0,0,0.2);
transition:0.3s;
cursor:pointer;
}

.book:hover{
transform:translateY(-8px);
box-shadow:0 10px 20px rgba(0,0,0,0.3);
}

.book img{
width:100%;
height:220px;
object-fit:contain;
transition:0.3s;
}

.book:hover img{
transform:scale(1.05);
}

.title{
font-weight:bold;
margin-top:5px;
}

.price{
color:green;
margin-top:5px;
}
</style>

</head>

<body>

<div class="container">

<a href="home.php" style="
display:inline-block;
margin-bottom:15px;
padding:8px 15px;
background:black;
color:white;
text-decoration:none;
border-radius:6px;
font-size:14px;
">
← Back to Home
</a>

<h2>📚 <?php echo $cat['category_name']; ?></h2>

<div class="books">

<?php while($b=mysqli_fetch_assoc($books)){ ?>

<a href="book_details.php?id=<?php echo $b['id']; ?>" style="text-decoration:none;color:black;">
<div class="book">

<img src="books/<?php echo $b['image']; ?>">

<div class="title"><?php echo $b['title']; ?></div>

<div class="price">₹<?php echo $b['price']; ?></div>

</div>
</a>

<?php } ?>

</div>

</div>

</body>
</html>