<?php
session_start();

$order_id = rand(1000,9999); // random order id
$count = 0;

if(isset($_SESSION['cart'])){
$count = count($_SESSION['cart']);
}

// cart clear after order
unset($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Success - Choco Fusion</title>
<link rel="stylesheet" href="style.css">

<style>

.success-section{
width:100%;
max-width:900px;
margin:80px auto;
text-align:center;
}

.success-box{
background:#dff0e5;
border:1px solid #b7d3c2;
padding:40px;
border-radius:8px;
}

.success-box h2{
color:#1c5b3a;
margin-bottom:10px;
}

.success-box p{
color:#444;
margin:10px 0;
}

.success-buttons{
margin-top:30px;
display:flex;
justify-content:center;
gap:20px;
}

.success-buttons:hover .success-btn{
background:#6b3a14;
color:white;
cursor: pointer;
}

.success-btn{
padding:12px 25px;
border-radius:6px;
border:none;
cursor:pointer;
font-weight:bold;
}

.btn-shop{
background:#6b3a14;
color:white;
cursor: pointer;
}

.btn-history{
background:white;
border:1px solid #ccc;
cursor: pointer;
}

</style>

</head>
<body>

<header class="navbar">
<a href="view_menu.php" class="logo">Choco Fusion</a>

<nav>
<a href="admin_dashboard.php">Admin Dashboard</a>
<a href="manage_menu.php">Manage Menu</a>
<a href="manage_categories.php">Manage Categories</a>
<a href="manage_users.php">Manage Users</a>
<a href="view_messages.php">View Messages</a>
<a href="manage_orders.php">Manage Orders</a>
</nav>

<div class="profile">
<a href="cart.php" class="cart-icon">🛒 <span class="badge"><?php echo $count; ?></span></a>
<span class="user">A</span>
<a href="admin_profile.php" class="email">admin@example.com</a>
</div>
</header>


<section class="success-section">

<div class="success-box">

<h2>Order Placed Successfully!</h2>

<p>Your order has been placed successfully! Order ID: <?php echo $order_id; ?></p>

<hr>

<p>
Thank you for choosing ChocoFusion.  
You will receive updates regarding your order shortly.
</p>

<div class="success-buttons">

<a href="view_menu.php">
<button class="success-btn btn-shop">CONTINUE SHOPPING</button>
</a>

<a href="#">
<button class="success-btn btn-history">VIEW ORDER HISTORY</button>
</a>

</div>

</div>

</section>


<footer class="footer">
    <div class="footer-container">
       
        <!-- Column 1 -->
        <div class="footer-col">
            <h2 class="logo">ChocoFusion</h2>
             <p>
               <img src="image\logo.jpg.jpg" alt="ChocoFusion Logo" class="flogo">
            </p>
        
            <p>ChocoFusion shop, LLC</p>
            <p> Asopalav Avenue, Nana Mava Main Rd, Satyam Park, Nana Mava, Rajkot, Gujarat 360005</p>
            <p>Phone +91 98765 43210</p>
        </div>

        <!-- Column 2 -->
        <div class="footer-col">
            <h3>MY ACCOUNT</h3>
            <ul>
                <li><a href="#">Cart</a></li>
                <li><a href="#">Checkout</a></li>
                <li><a href="#">My Account</a></li>
            </ul>
        </div>

        <!-- Column 3 -->
        <div class="footer-col">
            <h3>INFORMATIONS</h3>
            <ul>
                <li><a href="#">Customer Assistance</a></li>
                <li><a href="#">Delivery Informations</a></li>
                <li><a href="#">International Shipping</a></li>
            </ul>
        </div>

        <!-- Column 4 -->
        <div class="footer-col">
            <h3>ABOUT US</h3>
            <p>
                We provide premium handcrafted chocolates made from the finest cocoa.
                Experience luxury taste and sweet happiness in every bite.
            </p>
        </div>

        <div class="footer-col">
            <h3>Follow US</h3>
            <ul>
                <li><a href="#"><img src="image/facebook.jpg" alt="Facebook" class="social-icon">Facebook</a></li>
                <li><a href="#"><img src="image/insta.jpg" alt="Instagram" class="social-icon">Instagram</a></li>
        </div>
    </div> <br><br>

    <div class="footer-content">
        <p class="email">orderchocolate@chocofusion.com</p>
        <p class="address">360022 near RK University Rajkot, Gujarat.</p>
    </div>

    <div class="footer-bottom">
        © 2026 ChocoFusion Webshop - All Rights Reserved
    </div>

</footer>

</body>
</html>