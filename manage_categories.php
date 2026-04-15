<?php
session_start();

$file = "categories.txt";

if(!file_exists($file)){
    fopen($file,"w");
}

$categories = file($file, FILE_IGNORE_NEW_LINES);

$edit_category = null;

/* ADD CATEGORY */
if(isset($_POST['add_category'])){

$id = time();
$name = $_POST['name'];
$desc = $_POST['description'];

$data = $id."|".$name."|".$desc."\n";

file_put_contents($file,$data,FILE_APPEND);

header("Location: manage_categories.php");
exit();
}


/* DELETE */
if(isset($_GET['delete'])){

$id = $_GET['delete'];

$new_data = "";

foreach($categories as $cat){

$row = explode("|",$cat);

if($row[0] != $id){
$new_data .= $cat."\n";
}

}

file_put_contents($file,$new_data);

header("Location: manage_categories.php");
exit();

}


/* EDIT LOAD */
if(isset($_GET['edit'])){

$id = $_GET['edit'];

foreach($categories as $cat){

$row = explode("|",$cat);

if($row[0] == $id){

$edit_category = [
"id"=>$row[0],
"name"=>$row[1],
"description"=>$row[2]
];

}

}

}


/* UPDATE */
if(isset($_POST['update_category'])){

$id = $_POST['id'];
$name = $_POST['name'];
$desc = $_POST['description'];

$new_data = "";

foreach($categories as $cat){

$row = explode("|",$cat);

if($row[0] == $id){

$new_data .= $id."|".$name."|".$desc."\n";

}else{

$new_data .= $cat."\n";

}

}

file_put_contents($file,$new_data);

header("Location: manage_categories.php");
exit();

}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Categories - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="mnbody">

<!-- NAVBAR -->
<header class="navbar">
    <a href="view_menu.php" class="logo">Choco Fusion</a>

<nav>
        <a href="admin_dashboard.php">Admin Dashboard</a>
        <a href="manage_menu.php">Manage Menu</a>
        <a href="manage_categories.php" class="active">Manage Categories</a>
        <a href="manage_user.php">Manage Users</a>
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

<!-- MAIN CONTENT -->
<main class="mncontainer">
    <h1>Manage Food Categories</h1>

    <!-- ADD CATEGORY -->
    <!-- <section class="mncard">
        <h2>Add New Category</h2>

        <label>Category Name <span>*</span></label>
        <input type="text" placeholder="Enter category name">

        <label>Description (Optional)</label>
        <textarea placeholder="Enter description"></textarea>

        <button class="mnbtn-add">ADD CATEGORY</button>
    </section> -->
<section class="mncard">
<h2>Add New Category</h2>

<form method="POST">

<label>Category Name *</label>

<input type="text" name="name"
value="<?php echo $edit_category['name'] ?? ''; ?>" required>

<label>Description</label>

<textarea name="description"><?php echo $edit_category['description'] ?? ''; ?></textarea>

<?php if($edit_category){ ?>

<input type="hidden" name="id" value="<?php echo $edit_category['id']; ?>">

<a href="manage_categories.php">
<button name="update_category" class="mnbtn-add">
Update Category
</button>

<a href="manage_categories.php">
<button type="button" class="btn-cancel">
Cancel Edit
</button>
</a>

<?php } ?>

</form>


<?php if(count($categories) > 0){ ?>

<section class="mncard">

<h2>Categories List</h2>

<table border="1" width="100%" cellpadding="10">

<tr>
<th>ID</th>
<th>Name</th>
<th>Description</th>
<th>Action</th>
</tr>

<?php foreach($categories as $cat){

$row = explode("|",$cat);
?>

<tr>

<td><?php echo $row[0]; ?></td>

<td><?php echo $row[1]; ?></td>

<td><?php echo $row[2]; ?></td>

<td>

<a href="manage_categories.php?edit=<?php echo $row[0]; ?>" 
class="btn-edit">
✏ Edit
</a>

<a href="manage_categories.php?delete=<?php echo $row[0]; ?>" 
class="btn-delete"
onclick="return confirm('Delete category?')">
🗑 Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</section>

<?php } ?>

</section>

</main>

<!-- FOOTER -->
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
