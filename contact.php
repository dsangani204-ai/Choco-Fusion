<?php
session_start();

$msg="";

if(isset($_POST['send']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$message=$_POST['message'];

// $data = $name."|".$email."|".$message."|unread|".date("d M Y, h:i A")."\n";

// file_put_contents("messages.txt",$data,FILE_APPEND);



include("database/contactdb.php"); 

if(isset($_POST['send']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $query = "INSERT INTO contact_messages (name, email, message) 
              VALUES ('$name', '$email', '$message')";

    if(mysqli_query($conn, $query))
    {
        $msg = "Message Sent Successfully!";
    }
    else
    {
        $msg = "Error: " . mysqli_error($conn);
    }

    // // optional email
    // $to="yourgmail@gmail.com";
    // $subject="New Contact Message";
    // $body="Name: $name\nEmail: $email\nMessage: $message";
    // mail($to,$subject,$body);
}

$msg="Message Sent Successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - Choco Fusion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<header>
    <a href="index1.php" class="logo">Choco Fusion</a>
    <nav>
        <a href="home.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="specials.php">Specials</a>
        <a href="contact.php" class="active">Contact</a>
    </nav>

    <div class="auth">
            <a href="login2.php" class="cart">🛒</a>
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

<!-- Contact Section -->
<section class="contact-section">
    <h1>Contact Us</h1>

    <?php
if($msg!="")
{
echo "<p style='color:green;text-align:center;'>$msg</p>";
}
?>

    <form class="contact-form" method="POST">
        <h1>Send Us a Message</h1>
        <label>Name</label>
        <input type="text" name="name" placeholder="Enter your name">

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter your email">

        <label>Message</label>
        <textarea name="message" placeholder="Write your message"></textarea>

        <button type="submit" name="send">SEND MESSAGE</button>
    </form>
</section>
<!-- FOOTER -->
<footer class="footer">
    <div class="footer-container">
       
        <!-- Column 1 -->
        <div class="footer-col">
            <h2 class="logo">ChocoFusion</h2>
             <p>
               <img src="image/logo.jpg.jpg" alt="ChocoFusion Logo" class="flogo">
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
