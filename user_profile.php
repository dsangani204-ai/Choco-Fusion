<?php
session_start();
include("database/db.php");
?>
<?php
$message = "";

// logged-in user
$email = $_SESSION['email'];

/* FETCH USER DATA */
$result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($result);

/* UPDATE PROFILE */
if(isset($_POST['update_profile'])){
    $name = $_POST['name'];
    $newEmail = $_POST['email'];

    mysqli_query($conn, "UPDATE users SET name='$name', email='$newEmail' WHERE email='$email'");

    $_SESSION['email'] = $newEmail;

    $message = "Profile Updated Successfully ✅";
}

/* CHANGE PASSWORD */
if(isset($_POST['change_password'])){
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if($current != $user['password']){
        $message = "Current Password Incorrect ❌";
    }
    else if($new != $confirm){
        $message = "New Password Not Match ❌";
    }
    else{
        mysqli_query($conn, "UPDATE users SET password='$new' WHERE email='$email'");
        $message = "Password Changed Successfully 🔒";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - Choco Fusion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navbar -->
    <!-- <nav class="navbar">
        <div class="logo">Choco Fusion</div>

        <ul class="nav-links">
            <li>Admin Dashboard</li>
            <li>Manage Menu</li>
            <li>Manage Categories</li>
            <li>Manage Users</li>
            <li>View Messages</li>
            <li>Manage Orders</li>
        </ul>

        <div class="profile">
            <div class="profile-btn">A admin@example.com ▾</div>

            <div class="dropdown">
                <p>Admin Home</p>
                <p>Manage Orders</p>
                <p class="active">My Profile</p>
                <hr>
                <p>Logout</p>
            </div>
        </div>
    </nav> -->

<!-- NAVBAR -->
<header>
        <a href="user_view_menu.php" class="logo">Choco Fusion</a>

    <nav>
        <nav>
            <a href="user_view_menu.php">Home</a>
            <a href="choco_menu.php">Choco menu</a>
            <a href="user_about.php">About us</a>
            <a href="user_special.php">Specials</a>
            <a href="user_contact.php">Contact</a>
        </nav>
    </nav>
    <!-- <div class="profile">
        <a href="ucart_empty.php" class="cart">🛒</a>
        <span class="user">U</span>
        <a href="user_profile.php" class="email" class="active">user@example.com</a>
    </div> -->

    <span class="badge">
            <?php
            $count = 0;
            if(isset($_SESSION['cart']))
            {
                foreach($_SESSION['cart'] as $item)
                {
                    $count += $item['qty'];
                }
            }
            echo $count;
            ?>
            </span>
<div class="profile">

<?php
$email = isset($_SESSION['email']) ? $_SESSION['email'] : "admin@gmail.com";
$firstLetter = strtoupper(substr($email,0,1));
?>

    <!-- PROFILE -->
    <div class="profile-wrapper">

    <!-- CART -->
    <a href="user_cart.php" class="cart-icon">🛒 <span class="badge"><?php echo $count; ?></span></a>

    <!-- PROFILE -->
    <div class="profile-box">

        <div class="user-circle"><?php echo $firstLetter; ?></div>

        <div class="user-email"><?php echo $email; ?></div>

        <div class="arrow" onclick="toggleMenu(event)">▼</div>

        <!-- DROPDOWN -->
        <div class="dropdown-menu" id="menu">
            <a href="user_profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        </div>

    </div>

</div>

</div>
    </header>
    


    <!-- Page Title -->
    <h1 class="page-title">My Profile</h1>

    <?php if($message!=""){ ?>
<div class="success-msg">
    <?php echo $message; ?>
</div>
<?php } ?>

    <!-- Main Card -->
    <div class="ucard">

        <!-- Update Profile -->
        <h2>Update Profile Information</h2>
        <form method="POST">

<div class="form-row">

<div class="form-group">
<label>Full Name</label>
<input type="text" name="name" value="<?php echo $user['name']; ?>">
</div>

<div class="form-group">
<label>Email Address</label>
<input type="email" name="email" value="<?php echo $user['email']; ?>">
</div>

</div>

<button class="btn" name="update_profile">UPDATE PROFILE</button>

</form>
    
<form method="POST">

<div class="form-group">
<label>Current Password</label>
<input type="password" name="current_password">
</div>

<div class="form-row">

<div class="form-group">
<label>New Password</label>
<input type="password" name="new_password">
</div>

<div class="form-group">
<label>Confirm New Password</label>
<input type="password" name="confirm_password">
</div>

</div>

<button class="btn" name="change_password">CHANGE PASSWORD</button>

</form>
       
        <!-- logout button -->
        <a href="login2.php"><button class="btn outline red">LOGOUT</button></a>

    </div><br><br><br>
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
function toggleMenu(event){
    event.stopPropagation(); // important

    var menu = document.getElementById("menu");

    if(menu.style.display === "block"){
        menu.style.display = "none";
    } else {
        menu.style.display = "block";
    }
}

/* outside click close */
window.onclick = function(){
    document.getElementById("menu").style.display = "none";
}
</script>

</body>
</html>