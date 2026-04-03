<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT cart_items.*, books.title, books.price, books.image
        FROM cart_items 
        JOIN books ON cart_items.book_id = books.id
        WHERE cart_items.user_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>

<title>My Cart</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
font-family:Arial;
background:#f5f5f5;
}

/* HEADER */

header{
height:60px;
background:white;
display:flex;
align-items:center;
justify-content:center;
position:sticky;
top:0;
box-shadow:0 1px 3px rgba(0,0,0,0.1);
}

/* BACK BUTTON */

.back-btn{
position:absolute;
left:20px;
padding:8px 16px;
background:#111;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}

.cart-title{
font-size:22px;
font-weight:bold;
}

/* CONTAINER */

.container{
width:92%;
max-width:1100px;
margin:30px auto;
}

/* CART ITEM */

.cart-item{
display:flex;
align-items:center;
background:white;
padding:16px;
margin-bottom:12px;
border-radius:10px;
box-shadow:0 2px 6px rgba(0,0,0,0.07);
gap:16px;
}

.cart-item img{
width:85px;
height:115px;
object-fit:contain;
}

.info{
flex:1;
}

.title{
font-size:17px;
font-weight:600;
}

.price{
color:#27ae60;
font-weight:bold;
margin-top:6px;
}

/* QUANTITY */

.qty{
display:flex;
align-items:center;
gap:10px;
margin-top:10px;
}

.qty button{
padding:6px 14px;
border:none;
background:#f0f0f0;
cursor:pointer;
border-radius:5px;
}

/* REMOVE BUTTON */

.remove{
background:#ff4d4d;
color:white;
border:none;
padding:9px 14px;
border-radius:6px;
cursor:pointer;
}

/* SUMMARY */

.summary{
background:white;
padding:22px;
border-radius:10px;
margin-top:20px;
}

/* BUTTONS */

.buttons{
display:flex;
gap:12px;
margin-top:15px;
}

.continue{
flex:1;
padding:14px;
background:#444;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
}

.checkout{
flex:1;
background:linear-gradient(135deg,#4facfe,#8e44ad);
color:white;
border:none;
padding:14px;
font-size:16px;
border-radius:8px;
cursor:pointer;
}

.empty{
text-align:center;
padding:50px;
font-size:18px;
color:gray;
}

</style>

</head>

<body>

<header>

<a href="home.php">
<button class="back-btn">← Back to Home</button>
</a>

<h3 class="cart-title">My Cart</h3>

</header>

<div class="container">

<?php if(mysqli_num_rows($result) > 0){ ?>

<?php while($row = mysqli_fetch_assoc($result)){

$item_total = $row['price'] * $row['quantity'];
$total += $item_total;
?>

<div class="cart-item">

<img src="books/<?php echo htmlspecialchars($row['image']); ?>">

<div class="info">

<div class="title"><?php echo htmlspecialchars($row['title']); ?></div>

<div class="price">₹<?php echo $row['price']; ?></div>

<div class="qty">

<button onclick="updateCart(<?php echo $row['id']; ?>,'minus')">-</button>

<span><?php echo $row['quantity']; ?></span>

<button onclick="updateCart(<?php echo $row['id']; ?>,'plus')">+</button>

</div>

</div>

<div style="text-align:right">

<p style="font-weight:bold;font-size:16px;margin-bottom:10px">
₹<?php echo $item_total; ?>
</p>

<button class="remove" onclick="removeCart(<?php echo $row['id']; ?>)">Remove</button>

</div>

</div>

<?php } ?>

<div class="summary">

<h3>Order Total: ₹<?php echo $total; ?></h3>

<div class="buttons">

<button class="continue" onclick="window.location='home.php'">
Continue Shopping
</button>

<button class="checkout" onclick="proceedCheckout()">
Proceed to Checkout
</button>

</div>

</div>

<?php } else { ?>

<div class="empty">

🛒 Your cart is empty  
<br><br>

<button class="continue" onclick="window.location='home.php'">
Browse Books
</button>

</div>

<?php } ?>

</div>

<script>

function proceedCheckout(){
window.location.href="checkout.php";
}

function updateCart(id,type){
window.location.href="update_cart.php?id="+id+"&type="+type;
}

function removeCart(id){
if(confirm("Remove item from cart?")){
window.location.href="remove_cart.php?id="+id;
}
}

</script>

</body>
</html>