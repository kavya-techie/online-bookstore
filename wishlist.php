<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id']))
{
echo "
<div style='
display:flex;
justify-content:center;
align-items:center;
height:100vh;
font-family:Arial;
background:linear-gradient(135deg,#667eea,#764ba2);
color:white;
text-align:center;
flex-direction:column;
'>
<h2>🔒 Please login first</h2>
<p>You need to login to access this page</p>

<a href='login.php' style='
margin-top:20px;
padding:12px 25px;
background:white;
color:#333;
border-radius:8px;
text-decoration:none;
font-weight:bold;
box-shadow:0 4px 10px rgba(0,0,0,0.3);
transition:0.3s;
'>
👉 Go to Login
</a>

</div>
";
exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT books.* FROM wishlist
JOIN books ON wishlist.book_id = books.id
WHERE wishlist.user_id='$user_id'";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>My Wishlist</title>

<style>

body{
font-family:Arial;
background:#f5f5f5;
padding:40px;
}

.container{
width:90%;
margin:auto;
}

.books{
display:flex;
flex-wrap:wrap;
gap:20px;
}

.book{
width:200px;
background:white;
padding:15px;
border-radius:10px;
box-shadow:0 2px 6px rgba(0,0,0,0.2);
text-align:center;
}

.book img{
width:100%;
height:220px;
object-fit:contain;
}

.price{
color:#27ae60;
font-weight:bold;
}

/* REMOVE BUTTON */

.remove-btn{
margin-top:12px;
width:100%;
padding:12px;
border:none;
background:#ff4d4d;
color:white;
border-radius:6px;
cursor:pointer;
font-weight:bold;
font-size:14px;
}

.remove-btn:hover{
background:#cc0000;
transform:scale(1.05);
}

.back-home{
display:inline-block;
margin-bottom:20px;
text-decoration:none;
font-weight:bold;
color:#007BFF;
}

</style>
<style>

.back-btn{
padding:10px 18px;
background:#111;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
margin-bottom:20px;
}

</style>

</head>

<body>

<div class="container">

<a class="back-home" href="home.php">⬅ Back to Home</a>

<h2>❤️ My Wishlist</h2>

<div class="books">

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<div class="book">

<img src="books/<?php echo $row['image']; ?>">

<h3><?php echo $row['title']; ?></h3>

<p><?php echo $row['author']; ?></p>

<p class="price">₹<?php echo $row['price']; ?></p>

<button class="remove-btn"
onclick="window.location='remove_wishlist.php?book_id=<?php echo $row['id']; ?>'">
❌ Remove
</button>
<a href="add_cart.php?book_id=<?php echo $row['id']; ?>">
<button style="
margin-top:6px;
width:100%;
padding:10px;
border:none;
background:linear-gradient(135deg,#4facfe,#8e44ad);
color:white;
border-radius:6px;
cursor:pointer;
font-weight:bold;">
🛒 Add to Cart
</button>
</a>
</div>

<?php
}
?>

</div>

</div>

</body>
</html>