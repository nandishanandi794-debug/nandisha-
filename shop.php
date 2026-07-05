<?php
//empty php page
?>
<!DOCTYPE html>
<html>
<head>
<title>Scroll Page</title>

<style>
body{
margin:0;
padding:20px;
min-height:100vh;
}
</style>

</head>

<body>

<?php
// Your PHP code can go here
?>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <style>
        .top-bar{
            background-color:#d8f5d0;
            height:1.5cm;
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:0 20px;
        }

        

        .nav-center{
            display:flex;
            gap:25px;
        }

        .nav-center a{
            text-decoration:none;
            color:black;
            font-weight:bold;
            font-size:16px;
        }

        .nav-right .cart-icon{
            font-size:22px;
            cursor:pointer;
            color:black;
        }

        .nav-center a:hover{
            color:green;
            border-bottom:2px solid green;
        }
    </style>
</head>
<body>

<div class="top-bar">
    <div class="nav-left">
        <span class="menu-icon"></span>
    </div>

    <div class="nav-center">
        <a href="shop.php">🏠 home</a>
        <!DOCTYPE html>
<html>
<head>
    <title>Plant Website</title>
        <a href="indoor.php">indoor plants</a>
        <a href="outdoor.php">Outdoor Plants</a>
        <a href="seeds.php">Seeds</a>
        <a href="fertilizer.php">Fertilizer</a>
        <a href="pots.php">pots</a>
        <a href="clinic.php">Plant Clinic</a>
</div>

<div class="nav-right">
</div>
</div>


<!-- 3 line button -->
<span class="menu-btn" onclick="openMenu()">☰</span>

<!-- Side Menu -->
<div id="menu" class="sidemenu">

<a href="javascript:void(0)" class="closebtn" onclick="closeMenu()">×</a>

<a href="#">Home</a>
<a href="#">Shop</a>
<a href="#">Blog</a>
<a href="#">About Us</a>
<a href="#">Contact Us</a>
<a href="javascript:void(0)" onclick="openLogin()">Login / Register</a>
<herf>
</body>
</html>

<!-- Login Side Panel -->
<div id="loginPanel" class="loginmenu">
    <a href="javascript:void(0)" class="closebtn" onclick="closeLogin()">×</a>

    <h2>Login</h2>
    <input type="text" placeholder="Username" class="input-box">
    <input type="password" placeholder="Password" class="input-box">
    <button class="btn">Login</button>

    <h3>Register</h3>
    <input type="text" placeholder="New Username" class="input-box">
    <input type="email" placeholder="Email" class="input-box">
    <input type="password" placeholder="New Password" class="input-box">
    <button class="btn">Register</button>
</div>


<style>
.loginmenu {
    height: 100%;
    width: 0;
    position: fixed;
    top: 0;
    left: 0;
    background-color: #f1f1f1;
    overflow-x: hidden;
    transition: 0.4s;
    padding-top: 60px;
    z-index: 999;
}

.loginmenu h2, .loginmenu h3 {
    margin-left: 20px;
}

.input-box {
    width: 80%;
    margin: 10px 20px;
    padding: 8px;
}

.btn {
    margin: 10px 20px;
    padding: 8px 15px;
    background: green;
    color: white;
    border: none;
    cursor: pointer;
}
</style>


<script>
function openLogin() {
    document.getElementById("loginPanel").style.width = "300px";
}

function closeLogin() {
    document.getElementById("loginPanel").style.width = "0";
}
</script>

<!DOCTYPE html>
<html>
<head>
<title>Green Basket Nursery</title>

<style>

body{
margin:0;
font-family:Georgia, serif;
}

/* Top logo box */
.logo-box{
width:7cm;
height:4cm;
margin:auto;
margin-top:10px;
background:#e8f0e3;
display:flex;
align-items:center;
justify-content:center;
text-align:center;
border-radius:10px;
}

/* Logo text */
.logo-text{
font-size:28px;
color:#4b3b15;
font-weight:bold;
line-height:1.2;
}

</style>

</head>

<body>

<div class="logo-box">
<div class="logo-text">
🌿 Green <br>
Basket Nursery
</div>
</div>

</body>
</html>

</style>

<div class="hero">

<h1>Because Your Home</h1>
<h1>Deserves to Bloom</h1>

<p>Green Basket Nursery - Warmth, Trust, and Beauty</p>

<button class="shop-btn">Shop Now</button>

</div>

<style>

.hero{
height:500px;
background-image:url("plant1.jpeg"); 
background-size:cover;
background-position:center;
display:flex;
flex-direction:column;
justify-content:center;
padding-left:60px;
color:white;
}

.hero h1{
font-size:40px;
margin:5px;
}

.hero p{
font-size:18px;
margin-top:10px;
}

.shop-btn{
margin-top:20px;
padding:12px 25px;
font-size:16px;
border:none;
border-radius:8px;
background:white;
cursor:pointer;
}

.shop-btn:hover{
background:#e0e0e0;
}

</style>



<div class="plants-section">

<div class="plant-box">
<img src="plant2.jpeg">

<h3>Aloe Vera</h3>

<div class="stars">⭐⭐⭐⭐⭐</div>

<button class="buy">Buy Now</button>
<button class="cart" onclick="addToCart('Aloe Vera')">Add to Cart</button>

</div>


<div class="plant-box">
<img src="plant3.jpeg">

<h3>Peace Lily</h3>

<div class="stars">⭐⭐⭐⭐⭐</div>

<button class="buy">Buy Now</button>
<button class="cart" onclick="addToCart('Peace Lily')">Add to Cart</button>

</div>


<div class="plant-box">
<img src="plant4.jpeg">

<h3>Money Plant</h3>

<div class="stars">⭐⭐⭐⭐⭐</div>

<button class="buy">Buy Now</button>
<button class="cart" onclick="addToCart('Money Plant')">Add to Cart</button>

</div>


<div class="plant-box">
<img src="plant5.jpeg">

<h3>Snake Plant</h3>

<div class="stars">⭐⭐⭐⭐⭐</div>

<button class="buy">Buy Now</button>
<button class="cart" onclick="addToCart('Snake Plant')">Add to Cart</button>

</div>

</div>

<html>

<head>

<style>


.plants-section{
display:grid;
grid-template-columns:1fr 1fr;
gap:30px;
padding:40px;
}

.plant-box{
border:1px solid #ddd;
border-radius:10px;
padding:15px;
text-align:center;
box-shadow:0px 0px 8px #ccc;
background:white;
}

.plant-box img{
width:100%;
height:200px;
object-fit:cover;
border-radius:8px;
}

.plant-box h3{
margin-top:10px;
}

.stars{
color:gold;
font-size:18px;
margin:5px;
}

.buy{
background:green;
color:white;
border:none;
padding:8px 15px;
border-radius:5px;
cursor:pointer;
margin-top:5px;
}

.cart{
background:yellow;
border:none;
padding:8px 15px;
border-radius:5px;
cursor:pointer;
margin-top:5px;
}

</style>

</head>

<body>

<html>
<head>
<style>
.plants-section{
display:grid;
grid-template-columns:1fr 1fr;
gap:30px;
padding:40px;
}

.plant-box{
border:1px solid #ddd;
border-radius:10px;
padding:15px;
text-align:center;
box-shadow:0px 0px 8px #ccc;
background:white;
}

.plant-box img{
width:100%;
height:200px;
object-fit:cover;
border-radius:8px;
}

.plant-box h3{
margin:10px 0;
}

.buy-btn{
background:green;
color:white;
padding:10px 20px;
border:none;
border-radius:5px;
cursor:pointer;
}

.buy-btn:hover{
background:darkgreen;
}
<body>
</style>
</html>
<body>

<div class="plants-section">

<div class="plant-box">
<img src="jade.jpg">
<h3>Jade Plant</h3>
<p>Indoor Plant</p>
<button class="buy-btn">Buy Now</button>
</div>

<div class="plant-box">
<img src="rose.jpg">
<h3>Rose Plant</h3>
<p>Flower Plant</p>
<button class="buy-btn">Buy Now</button>
</div>

<div class="plant-box">
<img src="areca.jpg">
<h3>Areca Palm</h3>
<p>Indoor Plant</p>
<button class="buy-btn">Buy Now</button>
</div>

<div class="plant-box">
<img src="hibiscus.jpg">
<h3>Hibiscus</h3>
<p>Outdoor Flower</p>
<button class="buy-btn">Buy Now</button>
</div>

<div class="plant-box">
<img src="combo.jpg">
<h3>Indoor Combo Pack</h3>
<p>3 Indoor Plants</p>
<button class="buy-btn">Buy Now</button>
</div>

<div class="plant-box">
<img src="tulsi.jpg">
<h3>Tulsi Plant</h3>
<p>Medicinal Plant</p>
<button class="buy-btn">Buy Now</button>
</div>

</div>


<!-- Footer Section -->
<div class="footer">

    <div class="footer-box">
        <h3>About Us</h3>
        <p>We are Green Basket Nursery providing fresh indoor and outdoor plants for your home.</p>
    </div>

    <div class="footer-box">
        <h3>Follow Us</h3>
        <p>Instagram</p>
        <p><!-- Clear Black WhatsApp Logo -->
<a href="https://whatsapp.com/channel/0029VbCTl3I1SWt2Zp86ef3V" target="_blank" title="Follow Green Basket Nursery on WhatsApp">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="50" height="50" fill="black">
    <path d="M380.9 97.1C339-16 171.5-23.2 97.1 97.1-40.5 252.4 95 496 224 496c67.4 0 133.1-25.6 181.4-72.9 47.5-46.6 77-110.6 77-181.1 0-73.4-30-142.5-101.5-144.9zM224 464c-53.2 0-102.7-20.7-140-58.1-36.6-36.6-58-86.1-58-140 0-35.7 13.8-69.2 39-94.2 25.1-25.1 58.5-39 94.1-39h.3c52.7 0 102 28.9 126.7 76.6 12.5 23 20.1 48.4 21.2 74.9 1.1 27.3-6.2 54.5-21.1 78.8-21.7 34.9-56.4 60.5-94.2 72.4-17 5-34.7 7.5-52.9 7.5zM308.7 326.5c-2.1-3.5-4.2-3.7-7.8-3.9-2.1-.1-6.1-.1-9.5-.1-3.4 0-7.3.1-11.2.1-2.9 0-5.1.4-7.3 2.8-2.4 2.5-9.3 9.2-11.3 11.1-2.1 1.9-3.5 2-5.9 1.3-1.9-.5-10.1-3.7-19.2-11.5-7.1-6.2-11.9-13.8-13.3-16.4-1.4-2.6-.1-3.9 1-5.1 1.1-1.1 2.4-2.7 3.6-4.1 1.2-1.4 1.6-2.3 2.4-3.9.8-1.6.4-3-.2-4.2-.6-1.2-5.9-14.2-8.1-19.5-2.1-5.2-4.3-4.6-6-4.7-1.5-.1-3.3-.1-5-.1s-4.5.7-6.9 3.3c-2.4 2.6-9.2 9-9.2 21.9s9.4 25.5 10.7 27.3c1.3 1.9 18.5 28.3 44.8 39.6 26.3 11.3 26.3 7.6 31.1 7.1 4.8-.5 15.4-6.3 17.6-12.4 2.1-6.1 2.1-11.3 1.5-12.3z"/>
  </svg>
</a></p>
    </div>

    <div class="footer-box">
        <h3>Address</h3>
        <p>Green Basket Nursery</p>
        <p>kolar,karnataka,</p>
        <p>Phone:+918310135530</p>
    </div>

    <div class="footer-box">
        <h3>Headlines</h3>
        <p>🌱 New Plants Available</p>
        <p>🌼 Summer Sale Coming Soon</p>

        <!-- Extra content under headlines -->
        <p class="extra">Get 20% discount on your first order!</p>
    </div>

</div>

<style>
.footer {
    background-color: #90EE90; /* light green */
    display: flex;
    justify-content: space-around;
    padding: 20px;
    height: 150px; /* approx 7cm */
    bottom:0;
    left:0;
    color: #000;
}

.footer-box {
    width: 100%;
}

.footer-box h3 {
    margin-bottom: 20px;
}

.footer-box p {
    margin: 20px 0;
}

.extra {
    margin-top: 10px;
    font-weight: bold;
    color: darkgreen;
}
</style>