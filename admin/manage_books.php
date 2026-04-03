<?php
session_start();
include "../config.php";

$result = mysqli_query($conn,"SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Books</title>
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
a{padding:5px 10px;background:#4facfe;color:white;border-radius:5px;text-decoration:none;}
</style>
</head>
<body>

<!-- TOP BUTTON -->
<div class="top-bar">
    <a href="layout.php" class="back-btn">⬅ Back to Admin Panel</a>
</div>

<h2>📚 Manage Books</h2>

<table>
<tr>
<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>Price</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['author']; ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td>
<a href="books.php?id=<?php echo $row['id']; ?>">View</a>
<a href="delete_book.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</body>
</html>