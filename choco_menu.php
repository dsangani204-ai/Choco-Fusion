<?php
session_start();

$count = 0;

if(isset($_SESSION['cart'])){
$count = count($_SESSION['cart']);
}

include("database/db.php");
$result = mysqli_query($conn, "SELECT * FROM menu_items");
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Food Menu - Choco Fusion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="mbody">

<!-- Navbar -->
<header>
    <a href="user_view_menu.php" class="logo">Choco Fusion</a>

    <nav>
         <a href="user_view_menu.php">Home</a>
            <a href="choco_menu.php" class="active">Choco menu</a>
            <a href="user_about.php">About Us</a>
            <a href="user_special.php">Specials</a>
            <a href="user_contact.php">Contact</a>
    </nav>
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
    </div>
</header>

<!-- Main Section -->
<section class="mmenu-section">
    <h1>Explore Our Chocolates Items!</h1>

    <?php
include("database/db.php");

$result = mysqli_query($conn, "SELECT * FROM menu_items");
?>

    <div class="mmenu-grid">

    <!-- Card 1 -->
        <!-- <div class="mcard">
            <a href="user_checkout.php" class="memail">
            <img src="image/c1.jpg" alt="Chocolate Brownie">
            <h3>Dairy Milk</h3>
            <p>Silk</p>
            <div class="mprice">₹ 160.00</div>
            <button>Buy Now</button>&nbsp;&nbsp;&nbsp;</a>
            <a href="user_cart.php" class="memail"><button>Add to cart</button></a>
        </div>

        Card 2 
        <div class="mcard">
            <a href="user_checkout.php" class="memail">
            <img src="image/c2.jpg" alt="Dairy Milk">
            <h3>dark chocolate</h3>
            <p>small choco pice</p>
            <div class="mprice">₹ 180.00</div>
            <button>Buy Now</button>&nbsp;&nbsp;&nbsp;</a>
            <a href="user_cart.php" class="memail"><button>Add to cart</button></a>
        </div>

        <div class="mcard">
            <a href="user_checkout.php" class="memail">
            <img src="image/c4.jpg" alt="Dairy Milk">
            <h3>Dark Chocolate</h3>
            <p>Sweet</p>
            <div class="mprice">₹ 200.00</div>
            <button>Buy Now</button>&nbsp;&nbsp;&nbsp;</a>
            <a href="user_cart.php" class="memail"><button>Add to cart</button></a>
        </div>
        
         <div class="mcard">
            <a href="user_item4.php" class="memail">
            <img src="image/c5.jpg" alt="Dairy Milk">
            <h3>dairy milk</h3>
            <p>silk</p>
            <div class="mprice">₹ 250.00</div>
            <button>Buy Now</button>&nbsp;&nbsp;&nbsp;</a>
            <a href="user_cart.php" class="memail"><button>Add to cart</button></a>
        </div>

        <div class="mcard">
            <a href="user_item5.php" class="memail">
            <img src="image/c6.jpg" alt="Dairy Milk">
            <h3>Chocolate</h3>
            <p>Rich and creamy</p>
            <div class="mprice">₹ 180.00</div>
            <button>Buy Now</button>&nbsp;&nbsp;&nbsp;</a>
            <a href="user_cart.php" class="memail"><button>Add to cart</button></a>
        </div>

         <div class="mcard">
            <a href="user_item6.php" class="memail">
            <img src="image/a4.jpeg" alt="Dairy Milk">
            <h3>Choco balls</h3>
            <p>sweet</p>
            <div class="mprice">₹ 120.00</div>
            <button>Buy Now</button>&nbsp;&nbsp;&nbsp;</a>
            <a href="user_cart.php" class="memail"><button>Add to cart</button></a>
        </div>

        <div class="mcard">
            <a href="user_item7.php" class="memail">
            <img src="image/a1.jpeg" alt="Dairy Milk">
            <h3>Chocolate</h3>
            <p>testy & cremy</p>
            <div class="mprice">₹ 200.00</div>
            <button>Buy Now</button>&nbsp;&nbsp;&nbsp;</a>
            <a href="user_cart.php" class="memail"><button>Add to cart</button></a>
        </div>

        <div class="mcard">
            <a href="user_item8.php" class="memail">
            <img src="image/a2.jpeg" alt="Dairy Milk">
            <h3>Chocolate</h3>
            <p>Rich and creamy</p>
            <div class="mprice">₹ 190.00</div>
            <button>Buy Now</button>&nbsp;&nbsp;&nbsp;</a>
            <a href="user_cart.php" class="memail"><button>Add to cart</button></a>
        </div> -->

<?php while($item = mysqli_fetch_assoc($result)) { ?>

<div class="mcard">

<img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">

<h3><?php echo $item['name']; ?></h3>

<p><?php echo $item['description']; ?></p>

<div class="mprice">₹ <?php echo $item['price']; ?></div>

<div class="btn-box">

<a href="user_checkout.php" class="memail">
<button>Buy Now</button>
</a>

<a href="user_cart.php?id=<?php echo $item['id']; ?>&name=<?php echo $item['name']; ?>&price=<?php echo $item['price']; ?>&img=<?php echo $item['image']; ?>" class="memail">
<button>Add to cart</button>
</a>

</div>

</div>

<?php } ?>

</div>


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
