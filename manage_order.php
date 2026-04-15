<?php
session_start();
?>
<?php

$conn = mysqli_connect("localhost","root","","choco_shop");

if(isset($_POST['update_status']))
{
    $id = $_POST['order_id'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id='$id'");

    // reload page (IMPORTANT)
    header("Location: manage_order.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="mobody">

<!-- Navbar -->
<header class="navbar">
    <a href="view_menu.php" class="logo">Choco Fusion</a>
    <nav>
        <a href="admin_dashboard.php">Admin Dashboard</a>
        <a href="manage_menu.php">Manage Menu</a>
        <a href="manage_categories.php">Manage Categories</a>
        <a href="manage_user.php">Manage Users</a>
        <a href="view_messages.php">View Messages</a>
        <a href="manage_order.php" class="active">Manage Orders</a>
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


<!-- <?php
// $conn = mysqli_connect("localhost","root","","choco_shop");

// $email = $_SESSION['email'];
// $name = "User Name"; // user table se le sakta hai
// $total = 540; // cart total

// $status = "Processing";

?> -->

echo $total;
exit();

<!-- Main Content -->
<div class="mocontainer">
    <h1>Manage Customer Orders</h1>

    <div class="mocard">
        <h2>All Orders</h2>

        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Update Status</th>
                    <!-- <th>Details</th> -->
        
                </tr>
            </thead>

            <!-- <tbody>
                <tr>
                    <td>#2</td>
                    <td>16 Jan 2026, 5:54 pm</td>
                    <td>
                        drashti sanjaya<br>
                        <small>sanjayadrashti1819@gmail.com</small>
                    </td>
                    <td>₹ 540.00</td>
                    <td><span class="mostatus processing">Processing</span></td>
                    <td>
                        <select>
                            <option>Processing</option>
                            <option>Out for Delivery</option>
                            <option>Delivered</option>
                        </select>
                        <button class="mobtn update">UPDATE</button>
                    </td>
                    <td>
                        <a href="admin_order_details.php"><button class="mobtn view">VIEW</button></a>
                    </td>
                </tr>

                <tr>
                    <td>#1</td>
                    <td>26 Apr 2025, 10:46 am</td>
                    <td>
                        Aastha kacchhi<br>
                        <small>test@example.com</small>
                    </td>
                    <td>₹ 550.00</td>
                    <td><span class="mostatus delivery">Out for Delivery</span></td>
                    <td>
                        <select>
                            <option>Out for Delivery</option>
                            <option>Delivered</option>
                        </select>
                        <button class="mobtn update">UPDATE</button>
                    </td>
                    <td>
                        <a href="admin_order_details.php"><button class="mobtn view">VIEW</button></a>
                    </td>
                </tr>
            </tbody> -->

<tbody>
<?php
$conn = mysqli_connect("localhost","root","","choco_shop");

$result = mysqli_query($conn,"SELECT * FROM orders ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result))
{
?>
<tr>
    <td>#<?php echo $row['id']; ?></td>

    <td>
        <?php echo date("d M Y, h:i a", strtotime($row['created_at'])); ?>
    </td>

    <td>
        <!-- <?php echo $row['user_name']; ?><br> -->
        <!-- <small> --><?php echo $row['user_email']; ?>  <!--  </small> -->
    </td>

    <td>₹ <?php echo $row['total']; ?></td>

   <td>
<span class="mostatus <?php echo strtolower(str_replace(' ','',$row['status'])); ?>">
    <?php echo $row['status']; ?>
</span>
</td>

    <td>
<form method="POST" action="">
    <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">

    <select name="status">
        <option value="Processing" <?php if($row['status']=="Processing") echo "selected"; ?>>Processing</option>
        <option value="Out for Delivery" <?php if($row['status']=="Out for Delivery") echo "selected"; ?>>Out for Delivery</option>
        <option value="Delivered" <?php if($row['status']=="Delivered") echo "selected"; ?>>Delivered</option>
    </select>
 <button type="submit" name="update_status" class="mobtn update">UPDATE</button>
    
</form>
</td>
    <!-- <td>
        <a href="admin_order_details.php?id=<?php echo $row['id']; ?>">
            <button class="mobtn view">VIEW</button>
        </a>
    </td> -->
    
</tr>
<?php } ?>
</tbody>



        </table>
    </div>
</div>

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
