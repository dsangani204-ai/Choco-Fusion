<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Special Offer - LevelUpFood</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<header>
    <a href="index.php" class="logo">Choco Fusion</a>
<nav>
        <a href="home.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="specials.php" class="active">Specials</a>
        <a href="contact.php">Contact</a>
    </nav>
    <div class="auth">
        
        <a href="login2.php">Login</a>
        <a href="register3.php">Register</a>
    </div>
</header>

<!-- Special Offer Section -->
<section class="offer">
    <div class="offer-content">
        <h4>International Chocolate Day<h4>
        <h1>Chocolate</h1>
        <p>OFFERS FULL OF FLAVOR</p>
        <a class="offp">50% OFF</a>
        <h5>All you need is love. But a little chocolate now and then <br> doesn't hurt.<h5>
        <!-- <a href="#" class="offer-btn">REDEEM GIFT</a> -->
    </div>

    <div class="offer-image">
        <img src="image/gift.jpg" alt="Gift Box">
    </div>
</section>

<!-- Footer -->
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
