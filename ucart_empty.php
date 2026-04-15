<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Shopping Cart - Choco Fusion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar (User Side) -->
<header>
    <div class="logo">Choco Fusion</div>

    <nav>
        <a href="user_view_menu.php">Home</a>
        <a href="choco_menu.php">Choco Menu</a>
        <a href="user_about.php">About us</a>
        <a href="user_special.php">Specials</a>
        <a href="user_contact.php">Contact</a>
    </nav>

    <div class="profile">
        <a href="user_cart.php" class="cart-icon">🛒</a>
        <span class="user">U</span>
        <a href="user_profile.php" class="email">user@example.com</a>
    </div>
</header>

<!-- Cart Section -->
<section class="ucart-section">

    <h1 class="ucart-title">Shopping Cart</h1>

    <!-- Success Alert -->
    <div class="ualert-box">
        <span>Your shopping cart has been cleared.</span>
        <button class="close-btn">✕</button>
    </div>

    <!-- Empty Cart Box -->
    <div class="uempty-cart-box">
        <p>Your shopping cart is currently empty.</p>
        <a href="choco_menu.php" class="ucontinue-link">Continue Shopping</a>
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
