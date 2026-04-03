<?php
include "config.php";

/* Check if book id exists */

if(!isset($_GET['id'])){
    echo "Book not found";
    exit();
}

$id = $_GET['id'];

/* Get book details */

$result = mysqli_query($conn,"SELECT * FROM books WHERE id='$id'");
$book = mysqli_fetch_assoc($result);
$category_id = $book['category_id'];

$related = mysqli_query($conn,
"SELECT * FROM books 
WHERE category_id='$category_id' AND id!='$id'
LIMIT 4");

if(!$book){
    echo "Book not found";
    exit();
}

/* Auto generated description */

$description = $book['title']." is an engaging book written by ".$book['author'].
". It has become popular among readers for its informative content and inspiring ideas. 
Whether you are a beginner or an experienced reader, this book provides valuable knowledge and an enjoyable reading experience.";

/* Price calculations */

$price = $book['price'];
$discount_percent = $book['discount'];

$discount_price = $price - ($price * $discount_percent / 100);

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
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 4px 12px rgba(0,0,0,0.15);
}

.book-img{
width:320px;
position:relative;
}

.book-img img{
width:100%;
border-radius:10px;
}

.book-info{
flex:1;
}

.title{
font-size:30px;
font-weight:bold;
}

.author{
color:gray;
margin-top:8px;
}

.rating{
margin-top:10px;
font-size:18px;
color:#f39c12;
}

.price{
margin-top:15px;
font-size:22px;
color:#27ae60;
}

.discount{
font-size:20px;
color:red;
}

.coupon{
margin-top:20px;
}

.coupon input{
padding:8px;
width:150px;
}

button{
padding:10px 18px;
border:none;
border-radius:6px;
cursor:pointer;
margin-top:10px;
}

.cart-btn{
background:#4facfe;
color:white;
}

.buy-btn{
background:#f39c12;
color:white;
}

.description{
width:85%;
margin:40px auto;
background:white;
padding:25px;
border-radius:10px;
}

</style>

</head>

<body>

<a href="home.php">
<button style="
padding:10px 18px;
background:#111;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
margin:20px;
font-weight:bold;
">
← Back to Home
</button>
</a>

<div class="container">

<div class="book-img">

<img src="books/<?php echo $book['image']; ?>">

</div>

<div class="book-info">

<div class="title">
<?php echo $book['title']; ?>
</div>

<div class="author">
by <?php echo $book['author']; ?>
</div>

<div style="margin-top:15px;font-size:22px;">

<span style="color:#e74c3c;font-weight:bold;">
₹<?php echo round($discount_price); ?>
</span>

<span style="text-decoration:line-through;color:gray;margin-left:10px;">
₹<?php echo $price; ?>
</span>

<span style="color:green;margin-left:10px;">
<?php echo $discount_percent; ?>% OFF
</span>

</div>

<div class="coupon">

Coupon Code:
<input type="text" placeholder="Enter code">

<button>Apply</button>

</div>

<br>

<button class="cart-btn"
onclick="window.location='add_cart.php?book_id=<?php echo $book['id']?>'">
🛒 Add to Cart
</button>

<button class="buy-btn"
onclick="window.location='checkout.php?book_id=<?php echo $book['id']?>'">
⚡ Buy Now
</button>

</div>

</div>

<div class="description">

<h2>📖 Book Description</h2>

<p>
<?php echo $description; ?>
</p>

<h3>⭐ Reviews</h3>

<p>⭐⭐⭐⭐⭐ Excellent book</p>
<p>⭐⭐⭐⭐ Very informative</p>

</div>
<div style="width:85%;margin:40px auto;">

<h2>📚 Related Books</h2>

<div style="display:flex;gap:25px;flex-wrap:wrap;">

<?php while($r = mysqli_fetch_assoc($related)) { ?>

<div style="
width:180px;
background:white;
padding:10px;
border-radius:8px;
box-shadow:0 2px 8px rgba(0,0,0,0.15);
text-align:center;
">

<a href="book_details.php?id=<?php echo $r['id']; ?>">

<img src="books/<?php echo $r['image']; ?>" style="width:100%;border-radius:6px;">

<h4 style="margin:10px 0 5px;">
<?php echo $r['title']; ?>
</h4>

<p style="color:green;">
₹<?php echo $r['price']; ?>
</p>

</a>

</div>

<?php } ?>

</div>

</div>
</body>
</html>