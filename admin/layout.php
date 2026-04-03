<style>
body{
font-family:Arial;
margin:0;
display:flex;
}

/* SIDEBAR */
.sidebar{
width:220px;
background:#111;
color:white;
height:100vh;
padding:20px;
}

/* LINKS */
.sidebar a{
display:block;
color:white;
text-decoration:none;
margin:12px 0;
padding:8px;
border-radius:6px;
transition:0.3s;
}

/* HOVER EFFECT */
.sidebar a:hover{
background:#4facfe;
transform:translateX(5px);
}

/* CONTENT AREA */
.content{
flex:1;
padding:30px;
background:#f5f5f5;
}
</style>
<body>

<div class="sidebar">

<h2>📚 Admin</h2>

<a href="dashboard.php">📊 Dashboard</a>

<!-- FIXED -->
<a href="manage_books.php">📚 Manage Books</a>

<a href="admin_orders.php">📦 Orders</a>

<a href="users.php">👤 Users</a>

<hr>

<!-- NEW BUTTON -->

<a href="logout.php">🚪 Logout</a>

</div>

<div class="content">

</body>