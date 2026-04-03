<?php
session_start();
include "config.php";

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($result);

if(!$user){
echo "User not found";
exit();
}

/* PROFILE UPDATE */
if(isset($_POST['update_profile']))
{
$name = $_POST['name'];
$email = $_POST['email'];

$imgName = $user['profile_pic'];

if(!empty($_FILES['profile_pic']['name'])){
    $imgName = time().$_FILES['profile_pic']['name'];
    move_uploaded_file($_FILES['profile_pic']['tmp_name'],"uploads/".$imgName);
}

mysqli_query($conn,"UPDATE users SET name='$name', email='$email', profile_pic='$imgName' WHERE id='$user_id'");

echo "<script>alert('Profile Updated');window.location='settings.php';</script>";
}

/* PASSWORD CHANGE */
if(isset($_POST['change_password']))
{
$old = $_POST['old_password'];
$new = $_POST['new_password'];

$check = mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id' AND password='$old'");

if(mysqli_num_rows($check)>0)
{
mysqli_query($conn,"UPDATE users SET password='$new' WHERE id='$user_id'");
echo "<script>alert('Password Changed');</script>";
}
else
{
echo "<script>alert('Wrong Old Password');</script>";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Elite Settings</title>

<style>

body{
font-family:Arial;
margin:0;
background:linear-gradient(to right,#4facfe,#00f2fe);
transition:0.3s;
}

/* DARK MODE */
.dark{
background:#121212;
color:white;
}

/* CARD */
.card{
width:400px;
margin:80px auto;
background:white;
padding:25px;
border-radius:12px;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
transition:0.3s;
}

.dark .card{
background:#1e1e1e;
}

/* PROFILE IMAGE */
.profile-img{
width:100px;
height:100px;
border-radius:50%;
object-fit:cover;
display:block;
margin:auto;
}

/* INPUT */
input{
width:100%;
padding:10px;
margin:10px 0;
border-radius:6px;
border:1px solid #ccc;
}

/* BUTTON */
button{
width:100%;
padding:10px;
border:none;
background:#4facfe;
color:white;
border-radius:6px;
cursor:pointer;
transition:0.3s;
}

/* BUTTON HOVER */
button:hover{
transform:scale(1.05);
background:#007bff;
}

/* DARK MODE BUTTON */
.toggle{
position:absolute;
top:20px;
right:20px;
background:black;
color:white;
padding:8px 12px;
cursor:pointer;
border-radius:6px;
}

.back-home{
position:fixed;
top:20px;
left:20px;
padding:12px 20px;
background:#111;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
font-weight:bold;
box-shadow:0 4px 10px rgba(0,0,0,0.3);
z-index:1000;
transition:0.3s;
}

.back-home:hover{
background:#333;
transform:scale(1.05);
}

</style>

</head>

<body>

<a href="home.php">
<button class="back-home">← Back to Home</button>
</a>

<div class="toggle" onclick="toggleDark()">🌙 Dark</div>

<div class="card">

<h2>⚙ Settings</h2>

<img src="uploads/<?php echo !empty($user['profile_pic']) ? $user['profile_pic'] : 'default.jpg'; ?>" class="profile-img">

<form method="POST" enctype="multipart/form-data">

<input type="file" name="profile_pic">

<input type="text" name="name" value="<?php echo $user['name'] ?? ''; ?>"

<input type="email" name="email" value="<?php echo $user['email'] ?? ''; ?>"

<button name="update_profile">Update Profile</button>

</form>

<hr>

<form method="POST">

<h3>Change Password</h3>

<input type="password" name="old_password" placeholder="Old Password">

<input type="password" name="new_password" id="newPass" placeholder="New Password">

<div id="strength"></div>

<button name="change_password">Change Password</button>

</form>

</div>

<script>

/* DARK MODE */
function toggleDark(){
document.body.classList.toggle("dark");
}

/* PASSWORD STRENGTH */
document.getElementById("newPass").addEventListener("input", function(){
let val = this.value;
let strength = document.getElementById("strength");

if(val.length < 5){
strength.innerHTML = "Weak 🔴";
strength.style.color = "red";
}
else if(val.length < 8){
strength.innerHTML = "Medium 🟡";
strength.style.color = "orange";
}
else{
strength.innerHTML = "Strong 🟢";
strength.style.color = "green";
}
});

</script>

</body>
</html>