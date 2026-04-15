<?php
// session_start();

// if(isset($_POST['login']))
// {
//     $email = $_POST['email'];
//     $password = $_POST['password'];

//     // store in session
//     $_SESSION['email'] = $email;
//     $_SESSION['password'] = $password;

//     header("Location: admin_dashboard.php");
// }
?>

<?php
session_start();
// include("database/db.php");

// if(isset($_POST['login']))
// {
//     $email = $_POST['email'];
//     $password = $_POST['password'];

//     $query = "SELECT * FROM admin WHERE email='$email' AND password='$password'";
//     $result = mysqli_query($conn, $query);

//     if(mysqli_num_rows($result) == 1)
//     {
//         $_SESSION['email'] = $email;
//         header("Location: admin_dashboard.php");
//     }
//     else
//     {
//         echo "<script>alert('Invalid Email or Password');</script>";
//     }
// }

include("database/db.php");

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

$query = "SELECT * FROM users 
          WHERE email='$email' 
          AND password='$password' 
          AND role='Admin'";    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1)
    {
        $user = mysqli_fetch_assoc($result);

        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        // role based redirect
        if($user['role'] == "Admin")
        {
            header("Location: admin_dashboard.php");
        }
        else
        {
            header("Location: admin_dashboard.php");
        }
    }
    else
    {
        echo "<script>alert('Invalid Email or Password');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Choco Fusion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="lbody">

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
        <a href="login.php" class="active">Login</a>
        <a href="register3.php">Register</a>
    </div>
</header>

<!-- Login Section -->
<section class="login-section">
    <div class="login-box">
        <h2>Login</h2>

        <div class="login-toggle">
        <a href="login2.php"><button class="toua-btn active">Admin</button></a>
        <a href="login3.php"><button class="toua-btn">User</button></a>
        </div>
            
        <form method="POST" action="">
            <label>Email</label>
            <input type="email" placeholder="admin@example.com" name="email">

            <label>Password:</label>
            <input type="password" name="password" placeholder="******">

            <!-- <button type="submit" name="login"><a href="admin_dashboard.php" class="lemail">LOGIN</a></button> -->
             <button type="submit" name="login" class=>LOGIN</button>
        </form>

        <p class="register-text">
            Don't have an account?
            <a href="register3.php">Register now</a>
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
<script>
document.querySelector("form").addEventListener("submit", function(event)
{
    let isvalide = true;

    const email = document.querySelector("input[type='email']").value.trim();
    const password = document.querySelector("input[type='password']").value.trim();

    const email_regex = /^[a-z0-9.]+@[a-z.]+\.[a-z]{2,}$/;
    // const password_regex = /^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[!@#$%])[A-Za-z0-9!@#$%]{8,10}$/;

    // if(email === "")
    // {
    //     alert("Email is required.");
    //     isvalide = false;
    // }
    else if(!email_regex.test(email))
    {
        alert("Email format is incorrect.");
        isvalide = false;
    }

    if(password === "")
    {
        alert("Password is required.");
        isvalide = false;
    }
    else if(!password_regex.test(password))
    {
        alert("Password must contain A-Z, a-z, 0-9, (!@#$%) and length 8-10.");
        isvalide = false;
    }

    if(!isvalide)
    {
        event.preventDefault(); // ❗ ONLY stop if invalid
    }
});
</script>

</body>
</html>
