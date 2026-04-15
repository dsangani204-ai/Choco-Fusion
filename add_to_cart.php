<?php
session_start();

if(isset($_GET['id']))
{
    $id = $_GET['id'];
    $name = $_GET['name'];
    $price = $_GET['price'];
    $img = $_GET['img'];

    if(!isset($_SESSION['cart']))
    {
        $_SESSION['cart'] = array();
    }

    $found = false;

    foreach($_SESSION['cart'] as $key => $item)
    {
        if($item['id'] == $id)
        {
            $_SESSION['cart'][$key]['qty']++;
            $found = true;
            break;
        }
    }

    if(!$found)
    {
        $_SESSION['cart'][] = array(
            "id"=>$id,
            "name"=>$name,
            "price"=>$price,
            "img"=>$img,
            "qty"=>1
        );
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Shopping Cart - Choco Fusion</title>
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

<!-- Cart Section -->
<section class="cart-section">

    <h1 class="cart-title">Shopping Cart</h1>

    <div class="cart-container">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Remove</th>
                </tr>
            </thead>

            <!-- <tbody> -->
                <!-- <tr>
                    <td class="product-info">
                        <img src="image/c1.jpg" alt="Brownie">
                        Dairy Milk Silk
                    </td>

                    <td>₹ 160.00</td>

                    <td>
                        <input type="number" value="1" min="1">
                        <button class="update-btn">✓</button>
                    </td>

                    <td>₹ 160.00</td>

                    <td>
                        <button class="remove-btn">✕</button>
                    </td>
                </tr>

                <tr class="total-row">
                    <td colspan="3" class="grand-text">Grand Total:</td>
                    <td colspan="2" class="grand-price">₹ 160.00</td>
                </tr> -->

                <!-- <tbody> -->

<?php
$total = 0;

if(isset($_SESSION['cart']))
{
foreach($_SESSION['cart'] as $key => $item)
{

$subtotal = $item['price'] * $item['qty'];
$total += $subtotal;
?>

<tr>

<td class="product-info">
<img src="<?php echo $item['img']; ?>">
<?php echo $item['name']; ?>
</td>

<td>₹ <?php echo $item['price']; ?></td>

<td>
    <a href="update_cart.php?action=decrease&index=<?php echo $key; ?>">
        <button>-</button>
    </a>

    <?php echo $item['qty']; ?>

    <a href="update_cart.php?action=increase&index=<?php echo $key; ?>">
        <button>+</button>
    </a>
</td>

<td>₹ <?php echo $subtotal; ?></td>

<td>
<a href="update_cart.php?action=decrease&index=<?php echo $key; ?>">
    <button class="remove-btn">✕</button>
</a>
</td>

</tr>

<?php
}
}
?>

<tr class="total-row">
<td colspan="3" class="grand-text">Grand Total:</td>
<td colspan="2" class="grand-price">₹ <?php echo $total; ?></td>
</tr>

</tbody>

            </tbody>
        </table>
    </div>

    <!-- Buttons -->
    <div class="cart-buttons">
        <a href="menu.php" class="continue-btn">← CONTINUE SHOPPING</a>
       <a href="cart_empty.php"><button class="clear-btn">🛒 CLEAR CART</button></a>
        <a href="checkout.php"><button class="checkout-btn">PROCEED TO CHECKOUT →</button></a>

<!-- <form method="POST" action="checkout.php">
    <a href="checkout.php">
        <button type="submit" name="place_order" class="checkout-btn">
            PROCEED TO CHECKOUT →
        </button>
    </a>
</form> -->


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
function updateCart(action, index)
{
    fetch("update_cart.php?action=" + action + "&index=" + index)
    .then(res => res.json())
    .then(data => {

        if(data.success)
        {
            // reload page (simple way)
            document.querySelector(".badge").innerText = data.cart_count;

            // OR advanced (without reload 👇)
            /*
            document.querySelector(".badge").innerText = data.cart_count;
            document.getElementById("total").innerText = "₹ " + data.total;
            */
        }
    });
}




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
            



</script>
</body>
</html>
