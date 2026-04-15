<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Choco Fusion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="rbody"> 

<!-- Navbar -->
<header>
        <a href="index.php" class="logo">Choco Fusion</a>

    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="specials.php">Specials</a>
        <a href="contact.php">Contact</a>
    </nav>

    <div class="auth">
        <a href="login2.php">Login</a>
        <a href="register3.php" class="active">Register</a>
    </div>
</header>

<!-- Register Section -->
<section class="register-section">
    <div class="register-box">
        <h2>Register</h2>

        <form method="POST">

    <label>Name</label>
    <input type="text" name="name" placeholder="Enter your name" required>

    <label>Email</label>
    <input type="email" name="email" placeholder="admin@example.com" required>

    <label>Password:</label>
    <input type="password" name="password" placeholder="******" required>

    <label>Confirm Password:</label>
    <input type="password" name="confirm_password" placeholder="******" required>

    <button type="submit" name="register">REGISTER</button>

</form>
        <p class="login-text">
            Already have an account?
            <a href="login2.php">Login now</a>
        </p>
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

<?php
include ("database/db.php");

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // Password match check
    if($password != $confirm){
        echo "<script>alert('Passwords do not match');</script>";
        exit();
    }

    // Email check
    $check = "SELECT * FROM register_users WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if(mysqli_num_rows($result) > 0) {
        echo "<script>alert('Email already exists');</script>";
    } 
    else {
        // $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO register_users (name, email, password) 
                VALUES ('$name', '$email', '$password')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Registration successful'); window.location='login2.php';</script>";
        } else {
            echo "<script>alert('Error');</script>";
        }
    }
}
?>

</body>
</html>
