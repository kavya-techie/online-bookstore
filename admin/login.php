<?php
session_start();

/* ADMIN CREDENTIALS */
$admin_user = "admin_123";
$admin_pass = "kavya_123";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username === $admin_user && $password === $admin_pass){
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_name'] = $username;
        header("Location: dashboard.php");
        exit();
    }else{
        echo "<script>alert('Invalid Admin Credentials ❌');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body{
font-family:Arial;
background:linear-gradient(135deg,#667eea,#764ba2);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
margin:0;
}
.box{
background:white;
padding:40px;
border-radius:12px;
width:300px;
text-align:center;
box-shadow:0 5px 20px rgba(0,0,0,0.3);
}
input{
width:100%;
padding:10px;
margin:15px 0;
border-radius:6px;
border:1px solid #ccc;
}
button{
width:100%;
padding:12px;
background:#764ba2;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}
button:hover{
background:#5a3d91;
}
</style>
</head>
<body>

<div class="box">
<h2>🔐 Admin Login</h2>

<form method="POST">
<input type="text" name="username" placeholder="Enter Username" required>
<input type="password" name="password" placeholder="Enter Admin Password" required>
<button name="login">Login</button>
</form>

</div>

</body>
</html>