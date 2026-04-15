<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Choco Fusion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="body">
    <!-- Navbar -->
    <header>
        <a href="index.php" class="logo">Choco Fusion</a>

        <nav>
            <a href="home.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="specials.php">Specials</a>
            <a href="contact.php">Contact</a>
        </nav>

        <div class="auth">
    <?php
    if(isset($_SESSION['email']))
    {
        echo "Welcome ".$_SESSION['email'];
        echo " | <a href='logout.php'>Logout</a>";
    }
    else
    {
    ?>

        <a href="login2.php">Login</a>
        <a href="register3.php">Register</a>

    <?php
    }
    ?>
        </div>
    </header>


    <section class="hero">
    <div class="hero-overlay">
        <h1 style="color: #b7b0adcc;">Welcome to Choco Fusion!</h1>
        <h1>Get Delicious Chocolate!</h1>
        <p>Sweet & Healthy</p>

<?php
if(isset($_SESSION['email']))
{
    echo '<a href="home.php" class="hero-btn">SHOP NOW</a>';
}
else
{
    echo '<a href="login2.php" class="hero-btn">LOGIN NOW</a>';
}
?>

        <!-- <a href="login2.php" class="hero-btn">LOGIN NOW</a> -->
    </div>
</section>

    <!-- Footer -->
<!-- <footer class="footer">
    <div class="footer-content">
        <p class="email">orderchocolate@chocofusion.com</p>
        <p class="address">360022 near RK University Rajkot, Gujarat.</p>
    </div>

    <hr class="footer-line">

    <p class="copyright">
        © 2026 ChocoFusion. All Rights Reserved.
    </p>
</footer> -->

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
        
                <li><a href="#"><img src="image/facebook.jpg" alt="Instagram" class="social-icon">Facebook</a></li>
                <li><a href="#"><img src="image/insta.jpg" alt="Instagram" class="social-icon">Instagram</a></li>
            </ul>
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
