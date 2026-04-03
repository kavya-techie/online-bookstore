<?php
session_start();
include("config.php");

if(isset($_POST['login']))
{
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) == 1)
{
$row = mysqli_fetch_assoc($result); // ✅ FIRST fetch data

// ✅ THEN check verification
if($row['is_verified'] == 0){
echo "<script>alert('Please verify your email first');</script>";
exit();
}

// ✅ THEN login
$_SESSION['user_id'] = $row['id'];
$_SESSION['user_name'] = $row['name'];
$_SESSION['user_email'] = $row['email'];

echo "<script>alert('Welcome ".$row['name']." 💗'); window.location='home.php';</script>";
exit();
}
else
{
echo "<script>alert('Invalid Email or Password')</script>";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Online Bookstore</title>

<style>

body{
margin:0;
font-family:Arial;
background-image:url("book.jpg");
background-size:cover;
background-position:center;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.form-box{
background:rgba(255,255,255,0.95);
padding:40px;
width:350px;
border-radius:10px;
box-shadow:0px 0px 20px rgba(0,0,0,0.3);
text-align:center;
}

h2{
margin-bottom:20px;
color:#333;
}

input{
width:100%;
padding:10px;
margin:10px 0;
border-radius:5px;
border:1px solid #ccc;
}

button{
width:100%;
padding:12px;
background:#6c63ff;
color:white;
border:none;
border-radius:5px;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#4a47c6;
}

.register-link{
margin-top:15px;
display:block;
}

</style>
</head>

<body>

<div class="form-box">

<h2>📚 Login</h2>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

</form>

<a href="register.php" class="register-link">Create new account</a>

</div>

</body>
</html>