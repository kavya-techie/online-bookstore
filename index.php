<!DOCTYPE html>
<html>
<head>
<title>Online Bookstore</title>

<style>

body{
margin:0;
font-family:Arial;
height:100vh;
display:flex;
justify-content:center;
align-items:center;

/* Background book image */
background:url("book.jpg");
background-size:cover;
background-position:center;
}

/* Dark overlay */
body::before{
content:"";
position:absolute;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.5);
}

/* Center box */
.container{
position:relative;
background:rgba(255,255,255,0.9);
padding:50px;
border-radius:12px;
text-align:center;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

h1{
font-size:45px;
color:#333;
}

p{
font-size:18px;
color:#555;
margin-bottom:30px;
}

.btn{
display:inline-block;
padding:12px 25px;
margin:10px;
background:#6c63ff;
color:white;
text-decoration:none;
border-radius:6px;
font-size:18px;
transition:0.3s;
}

.btn:hover{
background:#4f46e5;
transform:scale(1.05);
}

</style>

</head>

<body>

<div class="container">

<h1>📚 Online Bookstore</h1>

<p>Discover books from every category</p>

<a href="login.php" class="btn">Login</a>
<a href="register.php" class="btn">Register</a>

</div>

</body>
</html>