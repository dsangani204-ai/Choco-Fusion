<?php
session_start();

$conn = mysqli_connect("localhost","root","","choco_shop");

$id = $_GET['id']; // URL se order id


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Order Details</title>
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

<!-- Order Section -->
<section class="order-section">

    <h1 class="page-title">Order Details</h1>

    <div class="order-card">

        <div class="order-header">
            <h3>Order #2</h3>
            <span class="status-badge">Processing</span>
            <div class="order-date">Placed: 16 Jan 2026, 5:54 PM</div>
        </div>

        <div class="order-info">

            <div class="info-box">
                <h4>Customer Information</h4>
                <p><strong>Name:</strong> Drashti Patel</p>
                <p><strong>Email:</strong> sanyajadrashiti1819@gmail.com</p>
                <p><strong>User ID:</strong> 3</p>
            </div>

            <div class="info-box">
                <h4>Delivery Address</h4>
                <p>drashti sanyaja</p>
                <p>ayodhya circle</p>
                <p>sardhar</p>
                <p>rajkot - 360025</p>
                <p><strong>Phone:</strong> 9087654321</p>
            </div>

            <div class="info-box">
                <h4>Payment & Status</h4>
                <p><strong>Method:</strong> COD</p>
                <p><strong>Status:</strong> Pending</p>

                <label class="update-label">Update Order Status:</label>
                <div class="update-row">
                    <select>
                        <option>Processing</option>
                        <option>Shipped</option>
                        <option>Delivered</option>
                        <option>Cancelled</option>
                    </select>
                    <button class="save-btn">✔ SAVE</button>
                </div>
            </div>

        </div>
    </div>

    <!-- Items Table -->
    <h2 class="items-title">Items in this Order</h2>

    <div class="table-container">
        <table class="order-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Item Name (at order)</th>
                    <th>Qty</th>
                    <th>Price (Each)</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td><img src="image/c1.jpg" alt="Dairy Milk"></td>
                    <td>dairy milk</td>
                    <td>3</td>
                    <td>₹ 160.00</td>
                    <td>₹ 480.00</td>
                </tr>

                <tr class="grand-total-row">
                    <td colspan="4" class="grand-text">Grand Total:</td>
                    <td class="grand-price">₹ 480.00</td>
                </tr>
            </tbody>
        </table>
    </div>

</section>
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
