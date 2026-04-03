<?php
session_start();
include("config.php");

if(isset($_POST['verify']))
{
$user_otp = $_POST['otp'];
$email = $_SESSION['email'];

$result = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
$row = mysqli_fetch_assoc($result);

if($row['verify_code'] == $user_otp)
{
mysqli_query($conn,"UPDATE users SET is_verified=1 WHERE email='$email'");

echo "<script>alert('Account Verified Successfully'); window.location='login.php';</script>";
}
else
{
echo "<script>alert('Invalid OTP');</script>";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify Email</title>
<style>
body{
font-family:Arial;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
background:#f5f5f5;
}
.box{
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.2);
text-align:center;
}
input{
padding:10px;
width:100%;
margin:10px 0;
}
button{
padding:10px;
background:#4facfe;
color:white;
border:none;
width:100%;
}
</style>
</head>
<body>

<div class="box">
<h2>Enter Verification Code</h2>

<form method="POST">
<input type="text" name="code" placeholder="Enter OTP" required>
<button name="verify">Verify</button>
</form>

</div>

</body>
</html>