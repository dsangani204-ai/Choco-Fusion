<?php
session_start();
include("database/db.php");

/* DELETE */
if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM contact_messages WHERE id='$id'");

    header("Location:view_messages.php");
    exit();
}

/* MARK READ / UNREAD */
if(isset($_GET['mark']))
{
    $id = $_GET['mark'];

    $result = mysqli_query($conn, "SELECT status FROM contact_messages WHERE id='$id'");
    $row = mysqli_fetch_assoc($result);

    $newStatus = ($row['status'] == "read") ? "unread" : "read";

    mysqli_query($conn, "UPDATE contact_messages SET status='$newStatus' WHERE id='$id'");

    header("Location:view_messages.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Messages - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="vmbody">



<!-- Navbar -->
<header class="navbar">
    <a href="view_menu.php" class="logo">Choco Fusion</a>
    <nav>
        <a href="admin_dashboard.php">Admin Dashboard</a>
        <a href="manage_menu.php">Manage Menu</a>
        <a href="manage_categories.php">Manage Categories</a>
        <a href="manage_user.php">Manage Users</a>
        <a href="view_messages.php" class="active">View Messages</a>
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

<!-- Main Content -->
<div class="vmcontainer">
    <h1>Contact Form Messages</h1>


<?php
include("database/db.php");

$result = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC");

if(!$result){
    die("Query Error: " . mysqli_error($conn));
}

if(mysqli_num_rows($result) == 0){
    echo "<h3>No messages found</h3>";
}

while($row = mysqli_fetch_assoc($result)) {

$name = $row['name'];
$email = $row['email'];
$text = $row['message'];
$status = $row['status'];
$date = $row['created_at'];
?>

<div class="vmmessage-card">

<div class="vmmessage-header">
<div>
<strong><?php echo $row['name']; ?></strong> (<?php echo $row['email']; ?>)
</div>

<div class="vmdate">
<?php echo $row['created_at']; ?>
</div>
</div>

<p class="vmmessage-text">
<?php echo $row['message']; ?>
</p>

<div class="vmactions">

<a href="?mark=<?php echo $row['id']; ?>" 
class="vmbtn <?php echo ($row['status'] == "read") ? "delete" : "unread"; ?>">
<?php echo ($row['status'] == "read") ? "MARK UNREAD" : "MARK READ"; ?>
</a>

<a href="?delete=<?php echo $row['id']; ?>" class="vmbtn delete">
DELETE
</a>

</div>

</div>

<?php } ?>



<?php
//else
// {
// echo "<p>No messages yet.</p>";
// }
?>

    <!-- <div class="vmmessage-card">
        <div class="vmmessage-header">
            <div>
                <strong>John Doe</strong> (john.doe@email.com)
            </div>
            <div class="vmdate">
                25 Apr 2025, 4:54 PM
            </div>
        </div>

        <p class="vmmessage-text">
            This is a test message. Great website!
        </p>

        <div class="vmactions">
            <button class="vmbtn unread">MARK UNREAD</button>
            <button class="vmbtn delete">DELETE</button>
        </div>
    </div> -->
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
