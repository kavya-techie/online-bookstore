<?php
session_start();
include "../config.php";

/* UPDATE STATUS */
if(isset($_POST['order_id'])){
    $id = $_POST['order_id'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id='$id'");
}

/* TOTALS */
$books = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM books"))['total'];
$users = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM users"))['total'];
$orders = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM orders"))['total'];
$revenue = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT SUM(total_amount) as total FROM orders WHERE status='Delivered'"))['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>

body{
font-family:Arial;
margin:0;
background:linear-gradient(135deg,#8e44ad,#c39bd3);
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

/* BUTTON */
.back-btn{
background:#111;
color:white;
padding:10px 18px;
border-radius:8px;
text-decoration:none;
font-weight:bold;
box-shadow:0 4px 10px rgba(0,0,0,0.3);
transition:0.3s;
}

.back-btn:hover{
background:#4facfe;
transform:scale(1.05);
}

/* HEADER */
.header{
padding:20px 40px;
font-size:24px;
font-weight:bold;
}

/* CONTAINER */
.container{
width:90%;
margin:auto;
}

/* CARDS */
.cards{
display:flex;
gap:20px;
flex-wrap:wrap;
margin-top:20px;
}

.cards a{
flex:1;
text-decoration:none;
color:white;
}

.card{
min-width:220px;
padding:25px;
border-radius:15px;
text-align:center;
transition:0.3s;
cursor:pointer;
box-shadow:0 4px 20px rgba(0,0,0,0.3);
}

.card:hover{
transform:translateY(-6px) scale(1.05);
}

/* DIFFERENT COLORS */
.card:nth-child(1){background:linear-gradient(135deg,#a18cd1,#fbc2eb);}
.card:nth-child(2){background:linear-gradient(135deg,#89f7fe,#66a6ff);}
.card:nth-child(3){background:linear-gradient(135deg,#f6d365,#fda085);}
.card:nth-child(4){background:linear-gradient(135deg,#c3cfe2,#c3cfe2);}

.number{
font-size:30px;
font-weight:bold;
margin-top:10px;
}

/* TABLE */
.table-box{
margin-top:40px;
background:white;
color:black;
padding:20px;
border-radius:12px;
box-shadow:0 4px 15px rgba(0,0,0,0.3);
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:12px;
text-align:center;
border-bottom:1px solid #ddd;
}

th{
background:#8e44ad;
color:white;
}

tr:hover{
background:#f1f1f1;
}

/* BUTTON */
button{
padding:6px 10px;
border:none;
border-radius:5px;
background:#8e44ad;
color:white;
cursor:pointer;
}

select{
padding:5px;
border-radius:5px;
}

</style>

</head>

<body>

<!-- TOP BUTTON -->
<div class="top-bar">
    <a href="layout.php" class="back-btn">⬅ Back to Admin Panel</a>
</div>

<div class="header">📊 Admin Dashboard</div>

<div class="container">

<!-- CARDS -->

<div class="cards">

<a href="manage_books.php">
<div class="card">
<h2>📚 Books</h2>
<div class="number"><?php echo $books; ?></div>
</div>
</a>

<a href="users.php">
<div class="card">
<h2>👤 Users</h2>
<div class="number"><?php echo $users; ?></div>
</div>
</a>

<a href="admin_orders.php">
<div class="card">
<h2>📦 Orders</h2>
<div class="number"><?php echo $orders; ?></div>
</div>
</a>

<a href="#">
<div class="card">
<h2>💰 Revenue</h2>
<div class="number">₹<?php echo $revenue ?? 0; ?></div>
</div>
</a>

</div>

<!-- RECENT ORDERS -->

<div class="table-box">

<h2>📦 Recent Orders</h2>

<table>

<tr>
<th>ID</th>
<th>User</th>
<th>Status</th>
<th>Amount</th>
<th>Update</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM orders ORDER BY id DESC LIMIT 6");

while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['user_id']; ?></td>

<td style="
color:
<?php 
if($row['status']=='Delivered') echo 'green';
else if($row['status']=='Shipped') echo 'orange';
else if($row['status']=='Out for Delivery') echo 'blue';
else if($row['status']=='Packed') echo 'purple';
else echo 'gray';
?>
">
<?php echo $row['status']; ?>
</td>

<td>₹<?php echo $row['total_amount']; ?></td>

<td>

<form method="POST">

<input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">

<select name="status">
<option <?php if($row['status']=="Order Placed") echo "selected"; ?>>Order Placed</option>
<option <?php if($row['status']=="Packed") echo "selected"; ?>>Packed</option>
<option <?php if($row['status']=="Shipped") echo "selected"; ?>>Shipped</option>
<option <?php if($row['status']=="Out for Delivery") echo "selected"; ?>>Out for Delivery</option>
<option <?php if($row['status']=="Delivered") echo "selected"; ?>>Delivered</option>
</select>

<button type="submit">Update</button>

</form>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>