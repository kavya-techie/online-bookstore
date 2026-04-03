<?php
include "../config.php";

if(!isset($_GET['id'])){
    echo "No book selected ❌";
    exit();
}

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM books WHERE id='$id'");
$book = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>

<title><?php echo $book['title']; ?></title>

<style>

body{
font-family:Arial;
background:#f5f5f5;
margin:0;
}

.container{
width:85%;
margin:50px auto;
display:flex;
gap:40px;
}

.book-img{
width:320px;
}

.book-img img{
width:100%;
border-radius:10px;
}

.book-details{
flex:1;
}

.title{
font-size:32px;
font-weight:bold;
}

.author{
margin-top:10px;
color:gray;
}

.price{
margin-top:15px;
font-size:24px;
color:#27ae60;
font-weight:bold;
}

.description{
margin-top:20px;
line-height:1.6;
}

.cart-btn{
margin-top:25px;
padding:12px 20px;
background:#4facfe;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}

.review-box{
width:85%;
margin:40px auto;
background:white;
padding:20px;
border-radius:10px;
}

</style>

</head>

<body>

<div class="container">

<div class="book-img">
<img src="../books/<?php echo $book['image']; ?>">
</div>

<div class="book-details">

<div class="title">
<?php echo $book['title']; ?>
</div>

<div class="author">
by <?php echo $book['author']; ?>
</div>

<div class="price">
₹<?php echo $book['price']; ?>
</div>

<div class="description">
<?php echo $book['description']; ?>
</div>

<button class="cart-btn"
onclick="window.location='add_cart.php?book_id=<?php echo $book['id']?>'">
🛒 Add to Cart
</button>

</div>

</div>

<div class="review-box">

<h2>⭐ Reviews</h2>

<p>⭐⭐⭐⭐⭐ Amazing book!</p>
<p>⭐⭐⭐⭐ Very interesting story.</p>

</div>

</body>

</html>