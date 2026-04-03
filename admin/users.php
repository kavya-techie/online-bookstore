<?php
session_start();
include "../config.php";

if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn,"SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>Users</title>
<style>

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

body{font-family:Arial;background:#f5f5f5;padding:30px;}
table{width:100%;background:white;border-collapse:collapse;}
th,td{padding:10px;border:1px solid #ddd;text-align:center;}
th{background:#8e44ad;color:white;}
</style>
</head>
<body>

<!-- TOP BUTTON -->
<div class="top-bar">
    <a href="layout.php" class="back-btn">⬅ Back to Admin Panel</a>
</div>

<h2>👤 Users</h2>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>