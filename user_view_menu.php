<?php
session_start();
?>

<html>
<head>
    <meta charset="UTF-8">
    <title>Choco Fusion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="body">
    <!-- Navbar -->
    <header>
        <a href="user_index.php" class="logo">Choco Fusion</a>

        <nav>
            <a href="home.php" class="active">Home</a>
            <a href="choco_menu.php">Choco menu</a>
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
    </header>

    <!-- Hero Section -->
    <!-- <section class="ihero">
        <div class="ihero-content">
            <h1>Get Delicious Chocolate!</h1>
            <p>Sweet & Healthy</p>
            <a href="login2.php" class="ibtn">LOGIN NOW</a>
        </div>
    </section> -->

    <section class="hero">
    <div class="hero-overlay">
        <h1>Get Delicious Chocolate!</h1>
        <p>Sweet & Healthy</p>
        <a href="choco_menu.php" class="hero-btn">VIEW MENU</a>
    </div>
</section>


<!-- PRODUCTS -->
<section class="section dark">
    <h2 class="section-title">Our Special Chocolates</h2>
</section><br>

    <div class="hmenu-grid">

        <!-- Card 1 -->
        <div class="hhcard">
            <a href="login3.php" class="memail">
            <img src="image/h2.jpg" alt="Chocolate Brownie">
            <h3>Dark Chocolate</h3>
            <button>Add To Cart</button> </a>
        </div>

        <!-- Card 2 -->
        <div class="hhcard">
            <a href="login3.php" class="memail">
            <img src="image/h3.jpg" alt="Dairy Milk">
            <h3>Milk Chocolate</h3>
            <button>Add To Cart</button> </a>
        </div>

        <div class="hhcard">
            <a href="view_item3.php" class="memail">
            <img src="image/h4.jpg" alt="Dairy Milk">
            <h3>Nut Chocolate</h3>
            <button>Add To Cart</button> </a>
        </div>
        
         <div class="hhcard">
            <a href="view_item4.php" class="memail">
            <img src="image/h5.jpg" alt="Dairy Milk">
            <h3>Special Truffle</h3>
            <button>Add To Cart</button> </a>
        </div>
    </div>

    <!-- ABOUT US -->
 <!-- <section class="about-hero">
    <h1>About Us</h1>
    <p>Choco Fusion is a premium chocolate brand delivering handcrafted,
        rich and delicious chocolates made from the finest cocoa.
        Every bite is filled with love, quality and happiness.</p><br>

<div class="hcard">
    <img src="image/h1.jpg" alt="Chocolate Service">
        <h2>Chocolat About</h2>
        <p>
            A "chocolate service list" can refer to a variety of things, from a list
            of available chocolate products like bars, truffles, or boxes to services
            related to chocolate such as catering or chocolate making workshops.
        </p>
        <p>
            Our collection includes delicious dark chocolate, creamy milk chocolate, nut-filled delights, and special truffles designed for every chocolate lover. Each product is prepared with care, maintaining strict quality and hygiene standards to deliver freshness and excellence.
        </p>
        <p>
            We also offer chocolate catering for events, chocolate making workshops, and personalized chocolate gifts. Whether you're looking for a sweet treat or a unique gift, Choco Fusion has something to satisfy every chocolate craving.
        </p>

    </div>
</section> -->


<section class="about-hero">
    <h1>Why Choose Us?</h1>
    <p>We use both original recipes and classic versions of famous Chocolate items.</p>
</section>

<!-- Cards Section -->
<section class="cards-container">

    <div class="card">
        <h2>Chocolate Service</h2>
        <p>
            A "chocolate service list" can refer to a variety of things, from a list
            of available chocolate products like bars, truffles, or boxes to services
            related to chocolate such as catering or chocolate making workshops.
        </p>
        <button class="btn">SEE MORE</button>
    </div>

    <div class="card">
        <h2>Flavor Chocolate</h2>
        <p>
            Fresh chocolate can be described using a variety of terms relating to its
            flavor, texture, and aroma. From creamy and sweet to rich, smoky, or buttery,
            every flavor is crafted with care.
        </p>
        <button class="btn">SEE MORE</button>
    </div>

    <div class="card">
        <h2>Best Offers ChocoFusion</h2>
       <p>
            Follow us on social media and subscribe to our newsletter to stay updated on
            the latest offers, flash sales, and surprise discounts. Dine, save, and enjoy!
        </p>
        <button class="btn">SEE MORE</button>
    </div>

</section>


<!-- CONTACT US -->
<section class="section">
    <h2 class="section-title">Contact Us</h2>
    <p class="section-text">
        📧 orderchocolate@chocofusion.com <br><br>
        📞 +91 98765 43210 <br><br>
        📍 360022 Near RK University, Rajkot, Gujarat
    </p>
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
