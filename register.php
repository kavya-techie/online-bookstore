<?php
include("config.php");

if(isset($_POST['register']))
{

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$phone = $_POST['phone'];
$address = $_POST['address'];

$check = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn,$check);

if(mysqli_num_rows($result) > 0)
{
echo "<script>alert('Email already registered. Please login');</script>";
}
else
{
$code = rand(100000,999999);

$sql = "INSERT INTO users(name,email,password,phone,address,verify_code,is_verified)
VALUES('$name','$email','$password','$phone','$address','$code',0)";

mysqli_query($conn,$sql);

echo "<script>
alert('Your verification code is: $code');
window.location='verify.php?email=$email';
</script>";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register - Online Bookstore</title>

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

input,textarea{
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

.login-link{
margin-top:15px;
display:block;
}

</style>
</head>

<body>

<div class="form-box">

<h2>📚 Register</h2>

<form method="POST">

<input type="text" name="name" placeholder="Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<input type="text" name="phone" placeholder="Phone Number" required>

<textarea name="address" placeholder="Address"></textarea>

<button type="submit" name="register">Register</button>

</form>

<a href="login.php" class="login-link">Already have account? Login</a>

</div>

</body>
</html>