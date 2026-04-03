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

$total = 0;

$cart = mysqli_query($conn,
"SELECT cart_items.*, books.price, books.discount
FROM cart_items
JOIN books ON cart_items.book_id = books.id
WHERE cart_items.user_id='$user_id'");

while($row = mysqli_fetch_assoc($cart))
{
$discount_price = $row['price'] - ($row['price'] * $row['discount'] / 100);
$total += $discount_price * $row['quantity'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>

<style>

body{
font-family:Arial;
background:#f5f5f5;
padding:40px;
}

.container{
width:500px;
margin:auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 2px 8px rgba(0,0,0,0.2);
}

.payment-option{
margin:15px 0;
font-size:18px;
}

button{
margin-top:20px;
width:100%;
padding:12px;
border:none;
background:linear-gradient(135deg,#4facfe,#8e44ad);
color:white;
font-size:16px;
border-radius:8px;
cursor:pointer;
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

<a href="home.php">
<button style="
padding:10px 18px;
background:#111;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
margin-bottom:20px;
margin-left:40px;
">
← Back to Home
</button>
</a>

<div class="container">

<h2>💳 Select Payment Method</h2>

<p>Total Amount: <b>₹<?php echo $total; ?></b></p>

<form action="place_order.php" method="POST">

<div style="margin-top:15px;">
<label>Delivery Address</label>
<input type="text" name="address" required
style="width:100%;padding:10px;margin-top:5px;border-radius:6px;border:1px solid #ccc;">
</div>

<div class="payment-option">
<input type="radio" name="payment_method" value="UPI" required>
UPI Payment
</div>

<div class="payment-option">
<input type="radio" name="payment_method" value="Cash on Delivery">
Cash on Delivery
</div>

<button type="submit">Place Order</button>

</form>

</div>
</body>
</html>