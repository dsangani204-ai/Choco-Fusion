<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - Choco Fusion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<header>
<a href="user_view_menu.php" class="logo">Choco Fusion</a>
    <nav>
        <nav>
            <a href="user_view_menu.php">Home</a>
            <a href="choco_menu.php">Choco menu</a>
            <a href="user_about.php" class="active">About Us</a>
            <a href="user_special.php">Specials</a>
            <a href="user_contact.php">Contact</a>
        </nav>

<!-- <div class="auth">

<!-- <?php
// if(isset($_SESSION['email']))
// {
// echo "Welcome ".$_SESSION['email'];
// echo " | <a href='logout.php'>Logout</a>";
// }
// else
// {
?> -->

<!-- <?php
//}
?> -->

<!--</div> -->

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

<!-- About Section -->
<!-- <section class="about-hero">
    <h1>Why Choose Us?</h1>
    <p>We use both original recipes and classic versions of famous Chocolate items.</p>
</section> -->

<!-- Cards Section -->
<!-- <section class="cards-container">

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

</section> -->



<!-- About Section -->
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

        <div class="more-text" id="more1">
        <p>
        We provide premium chocolate catering services for birthdays,
        weddings, and corporate events. Our handmade chocolates are
        prepared using high-quality cocoa beans to ensure rich taste
        and freshness in every bite.
        </p>
        </div>

        <button class="btn" onclick="toggleText('more1',this)">SEE MORE</button>
    </div>

    <div class="card">
        <h2>Flavor Chocolate</h2>
        <p>
            Fresh chocolate can be described using a variety of terms relating to its
            flavor, texture, and aroma. From creamy and sweet to rich, smoky, or buttery,
            every flavor is crafted with care.
        </p>
        <div class="more-text" id="more2">
        <p>
        Our flavor collection includes dark chocolate, milk chocolate,
        hazelnut chocolate, almond chocolate, and caramel truffle.
        Every flavor is carefully prepared for a unique chocolate
        experience.
        </p>
        </div>

        <button class="btn" onclick="toggleText('more2',this)">SEE MORE</button>

    </div>

    <div class="card">
        <h2>Best Offers ChocoFusion</h2>
       <p>
            Follow us on social media and subscribe to our newsletter to stay updated on
            the latest offers, flash sales, and surprise discounts. Dine, save, and enjoy!
        </p>
        <div class="more-text" id="more3">
            <p>
            We provide seasonal discounts, festival offers, and special
            gift packs for chocolate lovers. Subscribe to our newsletter
            to receive exclusive deals and surprise offers.
            </p>
            </div>

            <button class="btn" onclick="toggleText('more3',this)">SEE MORE</button>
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

function toggleText(id,btn)
{
let text=document.getElementById(id);

if(text.style.maxHeight)
{
text.style.maxHeight=null;
btn.innerHTML="SEE MORE";
}
else
{
text.style.maxHeight=text.scrollHeight+"px";
btn.innerHTML="SEE LESS";
}

}

</script>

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
