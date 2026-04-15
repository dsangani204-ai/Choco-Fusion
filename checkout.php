<?php
session_start();

include("database/db.php");

if(isset($_POST['place_order']))
{
    $email = $_SESSION['email'];

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address1'];
    $city = $_POST['city'];
    $postal = $_POST['postal_code'];

    $query = "INSERT INTO ordersdetail
    (email, name, phone, address, city, postal_code)
    VALUES('$email','$name','$phone','$address','$city','$postal')";

    if(mysqli_query($conn,$query))
    {
        unset($_SESSION['cart']);
        echo "<script>alert('Order Placed Successfully');</script>";
    }
    else
    {
        echo "Error: " . mysqli_error($conn);
    }
}

$total = 0;
$count = 0;

if(isset($_SESSION['cart'])){
$count = count($_SESSION['cart']);
}

$order_message = "";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Choco Fusion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<header class="navbar">
    <a href="view_menu.php" class="logo">Choco Fusion</a>

    <nav>
        <a href="admin_dashboard.php">Admin Dashboard</a>
        <a href="manage_menu.php">Manage Menu</a>
        <a href="manage_categories.php">Manage Categories</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="view_messages.php">View Messages</a>
        <a href="manage_order.php">Manage Orders</a>
    </nav>

    <!-- <div class="profile">
        <a href="add_to_cart.php" class="cart-icon">🛒 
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
        </a>
        <span class="user">A</span>
        <a href="admin_profile.php" class="email">admin@example.com</a>
    </div> -->

<div class="profile">

<?php
$email = isset($_SESSION['email']) ? $_SESSION['email'] : "admin@gmail.com";
$firstLetter = strtoupper(substr($email,0,1));
?>

    <!-- PROFILE -->
    <div class="profile-wrapper">

    <!-- CART -->
    <a href="add_to_cart.php" class="cart-icon">🛒 <span class="badge"><?php echo $count; ?></span></a>

    <!-- PROFILE -->
    <div class="profile-box">

        <div class="user-circle"><?php echo $firstLetter; ?></div>

        <div class="user-email"><?php echo $email; ?></div>

        <div class="arrow" onclick="toggleMenu(event)">▼</div>

        <!-- DROPDOWN -->
        <div class="dropdown-menu" id="menu">
            <a href="admin_profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        </div>

    </div>

</div>

</div>

</header>


<?php
$conn = mysqli_connect("localhost","root","","choco_shop");

if(isset($_POST['place_order']))
{
    $email = $_SESSION['email'];

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address1'];
    $city = $_POST['city'];
    $postal = $_POST['postal_code'];

    mysqli_query($conn,"INSERT INTO ordersdetail
    (email, name, phone, address, city, postal_code)
    VALUES('$email','$name','$phone','$address','$city','$postal')");

    unset($_SESSION['cart']);

    header("Location: manage_order.php");
    exit();
}
?>


<!-- Checkout Section -->
<section class="checkout-section">

    <h1 class="checkout-title">Checkout</h1>

    <?php if($order_message!=""){ ?>
<p style="color:green; font-weight:bold;">
<?php echo $order_message; ?>
</p>
<?php } ?>

    <div class="checkout-container">

        <!-- Left: Delivery Form -->
        <div class="delivery-form">
            <h2>Delivery Details</h2>

                <form method="POST">          <!-- //action="order_success.php"       -->
                <label>Full name</label>
                <input type="text" name="name" placeholder="Enter your full name" required>
                
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="e.g., 9876543210" required>

                <label>Address Line 1</label>
                <input type="text" name="address1" placeholder="House No, Building, Street" required>

                <label>Address Line 2 (Optional)</label>
                <input type="text" name="address2" placeholder="Apartment, suite, landmark, etc.">

                <div class="row">
                    <div class="col">
                        <label>City / Town</label>
                        <input type="text" name="city" placeholder="Enter your city or town" required>
                    </div>

                    <div class="col">
                        <label>Postal Code</label>
                        <input type="text" name="postal_code" placeholder="Enter your postal code" required>
                    </div>
                </div>

                <!-- <button type="submit" class="place-order-btn">
                    PLACE ORDER
                </button> -->

                <button type="submit" name="place_order" class="place-order-btn">
                    PLACE ORDER 
                </button>
            </form>
        </div>

        <!-- Right: Cart Summary -->
        <div class="cart-summary">
            <div class="summary-header">
                <h3>Your cart</h3>
                <!-- <span class="summary-badge">1</span> -->
                <span class="summary-badge"><?php echo $count; ?></span>
            </div>

            <div class="summary-box">

<?php
if(isset($_SESSION['cart']))
{
foreach($_SESSION['cart'] as $item)
{
$subtotal = $item['price'] * $item['qty'];
$total += $subtotal;
?>

<div class="summary-item">
<div>
<strong><?php echo $item['name']; ?></strong>
<p>Qty: <?php echo $item['qty']; ?></p>
</div>

<span>₹<?php echo $item['price']; ?></span>
</div>

<?php
}
}
?>

<div class="summary-total">
<strong>Total (INR)</strong>
<strong>₹<?php echo $total; ?></strong>
</div>

</div>

            <p class="review-text">Review your order before placing.</p>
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
