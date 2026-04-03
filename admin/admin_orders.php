<?php
session_start();
include "../config.php";

if(isset($_POST['order_id'])){
    $id = $_POST['order_id'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id='$id'");
}

$sql = "SELECT * FROM orders ORDER BY order_date DESC";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Orders</title>

<style>

body{
font-family:Arial;
background:linear-gradient(135deg,#4facfe,#00f2fe);
padding:40px;
color:white;
}

/* TOP BAR */
.top-bar{
margin:20px 40px 0;
}

.back-btn{
background:black;
color:white;
padding:10px 18px;
border-radius:8px;
text-decoration:none;
font-weight:bold;
display:inline-block;
transition:0.3s;
}

/* HOVER EFFECT */
.back-btn:hover{
background:white;
color:black;
border:2px solid black;
}

.container{
width:90%;
margin:auto;
}

/* ORDER CARD */

.order{
background:white;
color:black;
padding:20px;
margin-bottom:20px;
border-radius:12px;
box-shadow:0 4px 12px rgba(0,0,0,0.3);
transition:0.3s;
}

.order:hover{
transform:scale(1.02);
}

/* STATUS COLOR */

.status{
font-weight:bold;
}

.status.delivered{color:green;}
.status.shipped{color:orange;}
.status.out{color:blue;}
.status.packed{color:purple;}
.status.placed{color:gray;}

/* FORM */

.status-select{
padding:6px;
border-radius:5px;
}

button{
padding:6px 12px;
border:none;
background:#4facfe;
color:white;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#007bff;
}

.track-btn{
background:#28a745;
margin-left:10px;
}

.track-btn:hover{
background:#1e7e34;
}

</style>

</head>

<body>

<!-- TOP BUTTON -->
<div class="top-bar">
    <a href="layout.php" class="back-btn">⬅ Back to Admin Panel</a>
</div>

<div class="container">

<h2>📦 Admin Orders</h2>

<?php
while($row = mysqli_fetch_assoc($result))
{

$statusClass = "";

if($row['status']=="Delivered") $statusClass="delivered";
else if($row['status']=="Shipped") $statusClass="shipped";
else if($row['status']=="Out for Delivery") $statusClass="out";
else if($row['status']=="Packed") $statusClass="packed";
else $statusClass="placed";
?>

<div class="order">

<b>Order ID:</b> <?php echo $row['id']; ?> <br>
<b>User ID:</b> <?php echo $row['user_id']; ?> <br>
<b>Total:</b> ₹<?php echo $row['total_amount']; ?> <br>
<b>Payment:</b> <?php echo $row['payment_method']; ?> <br>

<b>Status:</b> 
<span class="status <?php echo $statusClass; ?>">
<?php echo $row['status']; ?>
</span>

<br><br>

<form method = "POST">

<input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">

<select name="status" class="status-select">

<option <?php if($row['status']=="Order Placed") echo "selected"; ?>>Order Placed</option>
<option <?php if($row['status']=="Packed") echo "selected"; ?>>Packed</option>
<option <?php if($row['status']=="Shipped") echo "selected"; ?>>Shipped</option>
<option <?php if($row['status']=="Out for Delivery") echo "selected"; ?>>Out for Delivery</option>
<option <?php if($row['status']=="Delivered") echo "selected"; ?>>Delivered</option>

</select>

<button type="submit">Update</button>

<a href="../track_order.php?id=<?php echo $row['id']; ?>">
<button type="button" class="track-btn">Track</button>
</a>

</form>

</div>

<?php
}
?>

</div>

</body>
</html>