<?php
session_start();

/* CLEAR SESSION SAFELY */
$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
<title>Logout</title>

<style>
body{
font-family:Arial;
margin:0;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#8e44ad,#c39bd3);
color:white;
}

/* BOX */
.box{
background:white;
color:black;
padding:40px;
border-radius:15px;
text-align:center;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
animation:fadeIn 0.6s ease-in-out;
}

/* ICON */
.icon{
font-size:50px;
margin-bottom:15px;
}

/* BUTTON */
a{
display:inline-block;
margin-top:20px;
padding:10px 20px;
background:#8e44ad;
color:white;
text-decoration:none;
border-radius:6px;
transition:0.3s;
}

a:hover{
background:#6c3483;
}

/* ANIMATION */
@keyframes fadeIn{
from{opacity:0;transform:translateY(20px);}
to{opacity:1;transform:translateY(0);}
}
</style>

<!-- AUTO REDIRECT -->
<script>
setTimeout(() => {
    window.location = "login.php";
}, 2500);
</script>

</head>

<body>

<div class="box">

<div class="icon">🚪</div>

<h2>Logged Out Successfully</h2>

<p>See you again soon 💗</p>

<a href="login.php">Go to Login</a>

</div>

</body>
</html>