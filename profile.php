<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id']))
{
   echo "
<div style='
display:flex;
justify-content:center;
align-items:center;
height:100vh;
font-family:Arial;
background:linear-gradient(135deg,#667eea,#764ba2);
color:white;
text-align:center;
flex-direction:column;
'>
<h2>🔒 Please login first</h2>
<p>You need to login to access this page</p>

<a href='login.php' style='
margin-top:20px;
padding:12px 25px;
background:white;
color:#333;
border-radius:8px;
text-decoration:none;
font-weight:bold;
box-shadow:0 4px 10px rgba(0,0,0,0.3);
transition:0.3s;
'>
👉 Go to Login
</a>

</div>
";
exit();
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
$row = mysqli_fetch_assoc($query);

if($row){
    $image = $row['profile_image'];
} else {
    $image = "default.png"; // fallback image
}

if(isset($_POST['upload']))
{
    $filename = $_FILES['image']['name'];
    $tempname = $_FILES['image']['tmp_name'];

    $folder = "uploads/".$filename;

    move_uploaded_file($tempname,$folder);

    mysqli_query($conn,"UPDATE users SET profile_image='$filename' WHERE id='$user_id'");

    header("Location: profile.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>

<style>

body{
font-family:Arial;
margin:0;
padding:40px 0;
background: linear-gradient(135deg,#6a11cb,#2575fc);
display:flex;
justify-content:center;
}

.container{
width:420px;
background:white;
padding:30px;
border-radius:12px;
box-shadow:0px 10px 25px rgba(0,0,0,0.3);
text-align:center;
}

.profile-box{
position:relative;
display:inline-block;
}

.profile-pic{
width:120px;
height:120px;
border-radius:50%;
object-fit:cover;
border:4px solid #eee;
}

.edit-icon{
position:absolute;
bottom:5px;
right:5px;
background:white;
border-radius:50%;
padding:6px;
font-size:14px;
cursor:pointer;
box-shadow:0px 0px 5px rgba(0,0,0,0.3);
}

.info{
margin-top:20px;
text-align:left;
}

.info p{
margin:8px 0;
}

.menu{
margin-top:25px;
}

.menu a{
display:block;
padding:12px;
margin:8px 0;
background:#f3f3f3;
border-radius:6px;
text-decoration:none;
color:#333;
font-weight:bold;
transition:0.3s;
}

.menu a:hover{
background:#e1e1e1;
transform:scale(1.03);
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
}
</style>

</head>

<body>
    
<a href="home.php">
<button class="back-home">← Back to Home</button>
</a>
<div class="container">

<div class="profile-box">

<form method="POST" enctype="multipart/form-data" id="uploadForm">

<label for="fileInput">

<img src="uploads/<?php echo $image ? $image : 'default.png'; ?>" class="profile-pic">

<div class="edit-icon">✏️</div>

</label>

<input type="file" name="image" id="fileInput" hidden onchange="document.getElementById('uploadForm').submit();">

<input type="hidden" name="upload">

</form>

</div>

<div class="info">

<p>
<b>Name:</b> <?php echo $_SESSION['user_name']; ?>

<?php if($row['is_verified']==1){ ?>
<span style="color:green;"> ✔ Verified</span>
<?php } ?>

</p>

<p><b>Email:</b> <?php echo $_SESSION['user_email'] ?? "Not Available"; ?></p>

</div>

<div class="menu">

<a href="orders.php">📦 My Orders</a>

<a href="wishlist.php">❤️ Wishlist</a>

<a href="settings.php">⚙️ Settings</a>

<a href="logout.php">🚪 Logout</a>

</div>

</div>


</body>
</html>