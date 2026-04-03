<?php
session_start();
include "config.php";

$cart_count = 0;

if(isset($_SESSION['user_id']))
{
$user_id = $_SESSION['user_id'];

$count_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM cart_items WHERE user_id='$user_id'");
$count_row = mysqli_fetch_assoc($count_query);

$cart_count = $count_row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Online Bookstore</title>

<style>

body{
font-family:Arial;
margin:0;
background:#f5f5f5;
overflow-x:hidden;
}

/* HEADER */

header{
background:#111;
color:white;
padding:15px 25px;
display:flex;
align-items:center;
gap:20px;
width:100%;
box-sizing:border-box;
}

/* LOGO */

.logo{
display:flex;
align-items:center;
gap:10px;
}

.logo img{
width:45px;
}

/* CATEGORY BUTTON */

.cat-btn{
padding:8px 15px;
border:none;
background:#444;
color:white;
border-radius:6px;
cursor:pointer;
}

/* SEARCH */

.search-container{
flex:1;
display:flex;
justify-content:center;
}

.search-box{
display:flex;
}

.search-box input{
padding:10px;
width:320px;
border:none;
border-radius:5px 0 0 5px;
}

.search-box button{
padding:10px 15px;
border:none;
background:#007BFF;
color:white;
border-radius:0 5px 5px 0;
cursor:pointer;
}

/* MENU */

.menu{
display:flex;
align-items:center;
gap:20px;
margin-left:auto;
}

.menu a{
color:white;
text-decoration:none;
position:relative;
display:flex;
align-items:center;
gap:6px;
}

/* CART BADGE */

.cart-count{
position:absolute;
top:-8px;
right:-10px;
background:red;
color:white;
font-size:11px;
padding:2px 6px;
border-radius:50%;
}

/* SIDEBAR */

.sidebar{
position:fixed;
top:0;
left:-300px;
width:150px;
height:100vh;
background:white;
box-shadow:2px 0 15px rgba(0,0,0,0.3);
padding:20px;
transition:left 0.3s ease;
z-index:2000;
overflow-y:auto;
}

.sidebar.active{
left:0;
}

.sidebar a{
display:block;
padding:12px;
text-decoration:none;
color:black;
border-bottom:1px solid #eee;
}

.sidebar a:hover{
background:#f5f5f5;
}

.hidden-category {
display: none;
}

/* OVERLAY */

.overlay{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.4);
display:none;
z-index:1500;
}

.overlay.active{
display:block;
}

/* HERO */

.hero{
background:linear-gradient(135deg,#4facfe,#8e44ad);
color:black;
padding:50px 8%;
text-align:center;
}

.hero h1{
font-size:35px;
margin-bottom:10px;
}

.hero p{
font-size:20px;
margin-bottom:20px;
}

.hero-btn{
padding:12px 22px;
border:none;
border-radius:8px;
background:white;
color:#4facfe;
font-weight:bold;
cursor:pointer;
}

/* CONTAINER */

.container{
width:92%;
margin:40px auto;
}

/* CATEGORY */

.category{
margin-top:40px;
}

.category h2{
border-left:5px solid #007BFF;
padding-left:10px;
}

/* BOOK ROW */

.books{
display:flex;
gap:20px;
overflow-x:auto;
padding-bottom:10px;
scroll-behavior:smooth;
}

/* scrollbar visible */

.books::-webkit-scrollbar{
height:8px;
}

.books::-webkit-scrollbar-track{
background:#eee;
}

.books::-webkit-scrollbar-thumb{
background:#888;
border-radius:10px;
}

.books::-webkit-scrollbar-thumb:hover{
background:#555;
}

/* BOOK CARD */

.book{
position:relative;
min-width:180px;
background:white;
border-radius:10px;
padding:10px;
text-align:center;
box-shadow:0 2px 6px rgba(0,0,0,0.15);
transition:0.3s;
display:flex;
flex-direction:column;
justify-content:space-between;
}

.book:hover{
transform:translateY(-8px);
box-shadow:0 10px 20px rgba(0,0,0,0.3);
}

.book img{
width:100%;
height:220px;
object-fit:contain;
}

.wishlist{
position:absolute;
top:10px;
right:10px;
font-size:20px;
background:white;
border-radius:50%;
padding:5px 7px;
box-shadow:0 2px 6px rgba(0,0,0,0.2);
}

.title{
font-size:15px;
font-weight:bold;
margin-top:8px;
}

.author{
font-size:13px;
color:gray;
}

.price{
color:#27ae60;
font-size:16px;
font-weight:bold;
margin-top:5px;
}

.cart-btn{
margin-top:10px;
padding:10px;
background:linear-gradient(135deg,#4facfe,#8e44ad);
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}

.buy-btn{
margin-top:6px;
padding:10px;
background:linear-gradient(135deg,#ffd54f,#f9a825);
color:black;
border:none;
border-radius:6px;
cursor:pointer;
}

/* SHOW MORE BUTTON */

.show-more{
text-align:center;
margin-top:40px;
}

.show-more a{
background:#111;
color:white;
padding:12px 25px;
text-decoration:none;
border-radius:6px;
}
/* CHATBOT */

#chatBtn{
position:fixed;
bottom:20px;
right:20px;
background:#4facfe;
color:white;
padding:15px;
border-radius:50%;
cursor:pointer;
font-size:20px;
z-index:9999;
}

#chatBox{
position:fixed;
bottom:80px;
right:50px;
width:300px;
background:#1e1e1e;
border-radius:12px;
box-shadow:0 5px 20px rgba(0,0,0,0.6);
display:none;
z-index:9999;
color:white;
overflow:hidden;
}

.chat-header{
background:#000;
padding:12px;
display:flex;
justify-content:space-between;
font-weight:bold;
}

.chat-body{
padding:10px;
height:200px;
overflow-y:auto;
font-size:14px;
}

.chat-body button{
width:100%;
margin-top:5px;
padding:8px;
border:none;
background:#2a2a2a;
color:white;
cursor:pointer;
border-radius:5px;
}

.chat-input{
display:flex;
padding:10px;
gap:5px;
background:#111;
}

.chat-input input{
flex:1;
padding:8px;
border:none;
border-radius:5px;
background:#2a2a2a;
color:white;
}

.chat-input button{
padding:8px 12px;
background:#4facfe;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}

/* FOOTER */

.footer{
background:#111;
color:white;
margin-top:60px;
padding:40px 8%;
}

.footer-container{
display:flex;
justify-content:space-between;
flex-wrap:wrap;
gap:40px;
}

.footer h3{
margin-bottom:10px;
}

.footer p{
color:#ccc;
font-size:14px;
}

.footer a{
color:#ccc;
text-decoration:none;
display:block;
margin-top:5px;
}

.footer a:hover{
color:white;
}

.footer-bottom{
border-top:1px solid #444;
margin-top:20px;
padding-top:15px;
text-align:center;
font-size:14px;
color:#aaa;
}

</style>

<script>

function toggleSidebar(){
let sidebar=document.getElementById("sidebar");
let overlay=document.getElementById("overlay");

sidebar.classList.toggle("active");
overlay.classList.toggle("active");
}

function addToCart(button,bookId){
window.location="add_cart.php?book_id="+bookId;
}

function showMoreCategories(){
document.querySelectorAll('.hidden-category').forEach(el => el.style.display = 'block');
document.getElementById('show-more-link').style.display = 'none';
}

</script>

</head>

<body>

<div id="sidebar" class="sidebar">

<h3>📚 Categories</h3>

<?php
$cat_sidebar = mysqli_query($conn,"SELECT * FROM categories WHERE category_name != 'NEET'");
$count = 0;

while($c = mysqli_fetch_assoc($cat_sidebar))
{
$count++;
$hidden_class = ($count > 5) ? 'hidden-category' : '';
?>

<a href="category.php?id=<?php echo $c['id']; ?>" class="<?php echo $hidden_class; ?>">
<?php echo $c['category_name']; ?>
</a>

<?php } 

if ($count > 5) { ?>
<a href="#" id="show-more-link" onclick="showMoreCategories()">Show More Categories</a>
<?php } ?>

</div>

<div id="overlay" class="overlay" onclick="toggleSidebar()"></div>

<header>

<div class="logo">
<img src="images/logo.png">
<h2>Online Bookstore</h2>
<button class="cat-btn" onclick="toggleSidebar()">☰ Categories</button>
</div>

<div class="search-container">
<form class="search-box" method="GET" action="search.php">
<input type="text" name="query" placeholder="Search books...">
<button>Search</button>
</form>
</div>

<div class="menu">
<a href="wishlist.php">❤️ Wishlist</a>

<a href="cart.php">
🛒 Cart
<span class="cart-count"><?php echo $cart_count; ?></span>
</a>
<a href="profile.php">👤 Profile</a>
</div>

</header>

<section class="hero">

<h1>📚 Discover Your Next Favorite Book</h1>
<p>Explore thousands of books from education, fantasy, manga and more.</p>

<button class="hero-btn" onclick="window.scrollTo(0,700)">
Browse Books
</button>

</section>

<div class="container">

<!-- LATEST -->

<div class="category">
<h2>🔥 Latest Releases</h2>

<div class="books">

<?php
$latest = mysqli_query($conn,"SELECT * FROM books WHERE section='latest'");

while($book=mysqli_fetch_assoc($latest)){
?>

<div class="book" id="book<?php echo $book['id']?>">

<div class="wishlist">
<a href="add_wishlist.php?book_id=<?php echo $book['id']?>">❤️</a>
</div>

<a href="book_details.php?id=<?php echo $book['id']?>">
<img src="books/<?php echo $book['image']?>">
</a>

<a href="book_details.php?id=<?php echo $book['id']?>" style="text-decoration:none;color:black;">
<div class="title"><?php echo $book['title']?></div>
</a>
<div class="author">by <?php echo $book['author']?></div>
<div class="price">₹<?php echo $book['price']?></div>

<button class="cart-btn" onclick="addToCart(this,<?php echo $book['id']?>)">🛒 Add to Cart</button>

<a href="checkout.php?book_id=<?php echo $book['id']?>"><button class="buy-btn">⚡ Buy Now</button></a>

</div>

<?php } ?>

</div>
</div>

<!-- TOP PICKS -->

<div class="category">
<h2>⭐ Top Picks</h2>

<div class="books">

<?php
$top = mysqli_query($conn,"SELECT * FROM books WHERE section='top'");

while($book=mysqli_fetch_assoc($top)){
?>

<div class="book" id="book<?php echo $book['id']?>">
   
<div class="wishlist">
<a href="add_wishlist.php?book_id=<?php echo $book['id']?>">❤️</a>
</div>

<a href="book_details.php?id=<?php echo $book['id']?>">
<img src="books/<?php echo $book['image']?>">
</a>

<a href="book_details.php?id=<?php echo $book['id']?>" style="text-decoration:none;color:black;">
<div class="title"><?php echo $book['title']?></div>
</a>
<div class="author">by <?php echo $book['author']?></div>
<div class="price">₹<?php echo $book['price']?></div>

<button class="cart-btn" onclick="addToCart(this,<?php echo $book['id']?>)">🛒 Add to Cart</button>

<a href="checkout.php?book_id=<?php echo $book['id']?>"><button class="buy-btn">⚡ Buy Now</button></a>

</div>

<?php } ?>

</div>
</div>

<!-- AWARD WINNING -->

<div class="category">
<h2>🏆 Award Winning Books</h2>

<div class="books">

<?php
$award = mysqli_query($conn,"SELECT * FROM books WHERE section='award'");

while($book=mysqli_fetch_assoc($award)){
?>

<div class="book" id="book<?php echo $book['id']?>">

<div class="wishlist">
<a href="add_wishlist.php?book_id=<?php echo $book['id']?>">❤️</a>
</div>

<a href="book_details.php?id=<?php echo $book['id']?>">
<img src="books/<?php echo $book['image']?>">
</a>

<a href="book_details.php?id=<?php echo $book['id']?>" style="text-decoration:none;color:black;">
<div class="title"><?php echo $book['title']?></div>
</a>
<div class="author">by <?php echo $book['author']?></div>
<div class="price">₹<?php echo $book['price']?></div>

<button class="cart-btn" onclick="addToCart(this,<?php echo $book['id']?>)">🛒 Add to Cart</button>

<a href="checkout.php?book_id=<?php echo $book['id']?>"><button class="buy-btn">⚡ Buy Now</button></a>

</div>

<?php } ?>

</div>
</div>

<!-- TRENDING -->

<div class="category">
<h2>📈 Trending Books</h2>

<div class="books">

<?php
$trend = mysqli_query($conn,"SELECT * FROM books WHERE section='trending'");

while($book=mysqli_fetch_assoc($trend)){
?>

<div class="book" id="book<?php echo $book['id']?>">

<div class="wishlist">
<a href="add_wishlist.php?book_id=<?php echo $book['id']?>">❤️</a>
</div>

<img src="books/<?php echo $book['image']?>">

<a href="book_details.php?id=<?php echo $book['id']?>" style="text-decoration:none;color:black;">
<div class="title"><?php echo $book['title']?></div>
</a>
<div class="author">by <?php echo $book['author']?></div>
<div class="price">₹<?php echo $book['price']?></div>

<button class="cart-btn" onclick="addToCart(this,<?php echo $book['id']?>)">🛒 Add to Cart</button>

<a href="checkout.php?book_id=<?php echo $book['id']?>"><button class="buy-btn">⚡ Buy Now</button></a>

</div>

<?php } ?>
</div>
</div>

<div class="show-more">
<button onclick="toggleSidebar()"
style="background:#111;color:white;padding:12px 25px;border:none;border-radius:6px;cursor:pointer;">
Show More Categories →
</button>
</div>

</div>

<!-- CHAT BUTTON -->
<div id="chatBtn" onclick="toggleChat()">💬</div>

<!-- CHAT BOX -->
<div id="chatBox">

<div class="chat-header">
🤖 Chat Support
<span onclick="toggleChat()">✖</span>
</div>

<div class="chat-body" id="chatBody">

<p><b>Bot:</b> Hi <?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User'; ?> 💗</p>

<button onclick="quickMsg('books')">📚 View Books</button>
<button onclick="quickMsg('cart')">🛒 My Cart</button>
<button onclick="quickMsg('payment')">💳 Payment</button>
<button onclick="quickMsg('help')">💬 Help</button>

</div>

<div class="chat-input">
<input type="text" id="userInput" placeholder="Ask something..." onkeypress="handleEnter(event)">
<button onclick="sendUserMsg()">Send</button>
</div>

</div>

<!-- CHATBOT SCRIPT -->
<script>

function toggleChat(){
let box = document.getElementById("chatBox");

if(box.style.display === "block"){
box.style.display = "none";
}else{
box.style.display = "block";
}
}

function quickMsg(text){
document.getElementById("userInput").value = text;
sendUserMsg();
}

function sendUserMsg(){

let inputField = document.getElementById("userInput");
let input = inputField.value.toLowerCase().trim();
let chat = document.getElementById("chatBody");

if(input === "") return;

chat.innerHTML += "<p><b>You:</b> " + input + "</p>";

let reply = "";

// SMART RESPONSES
if(input === "hi" || input === "hello" || input === "hey"){
reply = "👋 Hi there 💗, How can I help you today?";
}
else if(input.includes("book") || input.includes("buy")){
reply = "📚 Scroll down or click Browse Books to explore!";
}
else if(input.includes("cart")){
reply = "🛒 Click cart icon at top right to view your cart.";
}
else if(input.includes("order") || input.includes("track")){
reply = "📦 You can track your order in your profile.";
}
else if(input.includes("payment")){
reply = "💳 We support secure payments during checkout.";
}
else if(input.includes("wishlist")){
reply = "❤️ Add books to wishlist by clicking heart icon.";
}
else if(input.includes("contact") || input.includes("support") || input.includes("problem")){
reply = "📩 Contact us: kavya23032009@gmail.com";
}
else if(input.includes("cant access") || input.includes("can't access") || input.includes("not working") || input.includes("error")){
reply = "⚠️ Please try refreshing the page or contact support: kavya23032009@gmail.com";
}
else{
reply = "🤖 Reach contact support @ kavya23032009@gmail.com 😅 Try asking about books, cart, or orders.";
}

chat.innerHTML += "<p><b>Bot:</b> " + reply + "</p>";

inputField.value = "";
chat.scrollTop = chat.scrollHeight;
}

function handleEnter(event){
if(event.key === "Enter"){
sendUserMsg();
}
}

</script>

<footer class="footer">

<div class="footer-container">

<div>
<h3>📚 Online Bookstore</h3>
<p>Your one stop shop for books from all categories including education, programming and fiction.</p>
</div>

<div>
<h3>Quick Links</h3>
<a href="home.php">Home</a>
<a href="cart.php">Cart</a>
<a href="wishlist.php">Wishlist</a>
<a href="profile.php">Profile</a>
</div>

<div>
<h3>Contact</h3>
<p>Email: kavya23032009@gmail.com</p>
<p>Phone: +91 7845051383</p>
<p>Location: Tamil Nadu, India</p>
</div>

</div>

<div class="footer-bottom">
Online Bookstore © 2026 | Developed by Kavya and team💗
</div>

</footer>

</body>
</html>