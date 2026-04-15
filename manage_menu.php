<?php
session_start();

include("database/db.php");
$edit_item = null;

// $items = json_decode(file_get_contents($file),true);

$edit_item = null;

/* LOAD CATEGORIES FROM categories.txt */

$cat_file = "categories.txt";
$categories = [];

if(file_exists($cat_file)){

$lines = file($cat_file, FILE_IGNORE_NEW_LINES);

foreach($lines as $line){

$data = explode("|",$line);

$categories[] = $data[1];

}

}

/* ADD  Item*/
if(isset($_POST['add_item']))
{
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $special = isset($_POST['special']) ? "Yes" : "No";

    $image = "";
    if(!empty($_FILES['image']['name'])){
        $image = "uploads/".time().$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'],$image);
    }

    $query = "INSERT INTO menu_items (name, category, price, description, special, image)
              VALUES ('$name', '$category', '$price', '$desc', '$special', '$image')";

    mysqli_query($conn, $query);

    header("Location: manage_menu.php");
    exit();
}


/* DELETE */
if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM menu_items WHERE id='$id'");

    header("Location: manage_menu.php");
    exit();
}

/* EDIT LOAD */
if(isset($_GET['edit']))
{
    $id = $_GET['edit'];

    $result = mysqli_query($conn, "SELECT * FROM menu_items WHERE id='$id'");
    $edit_item = mysqli_fetch_assoc($result);
}

/* UPDATE */
if(isset($_POST['update_item']))
{
    $id = $_POST['id'];

    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $special = isset($_POST['special']) ? "Yes" : "No";

    if(!empty($_FILES['image']['name'])){
        $image = "uploads/".time().$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'],$image);

        $query = "UPDATE menu_items 
                  SET name='$name', category='$category', price='$price', 
                      description='$desc', special='$special', image='$image'
                  WHERE id='$id'";
    }
    else{
        $query = "UPDATE menu_items 
                  SET name='$name', category='$category', price='$price', 
                      description='$desc', special='$special'
                  WHERE id='$id'";
    }

    mysqli_query($conn, $query);

    header("Location: manage_menu.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Menu - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="mmmbody">

<!-- NAVBAR -->
<header class="navbar">
        <a href="view_menu.php" class="logo">Choco Fusion</a>

    <nav>
        <a href="admin_dashboard.php">Admin Dashboard</a>
        <a href="manage_menu.php" class="active">Manage Menu</a>
        <a href="manage_categories.php">Manage Categories</a>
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
<main class="mmmcontainer">
    <h1>Manage Menu Items</h1>

    <!-- ADD ITEM FORM -->
    <section class="mmmcard">
        <form method="POST" enctype="multipart/form-data">
        <h2>Add New Menu Item</h2>

        <div class="mmmform-grid">
            <div>
                <label>Item Name</label>
                <input type="text" name="name" value="<?php echo $edit_item['name'] ?? ''; ?>">
            </div>

            <div>
                <label>Category</label>
                <!-- <select name="category">
                    <option>-- Select Category --</option>
                    <option>Chocolate</option>
                    <option>Cake</option>
                    <option>Ice Cream</option>
                </select> -->
                <select name="category">

                <option value="">-- Select Category --</option>

                <?php foreach($categories as $cat){ ?>

                <option value="<?php echo $cat; ?>"
                <?php if(isset($edit_item['category']) && $edit_item['category']==$cat) echo "selected"; ?>>

                <?php echo $cat; ?>

                </option>

                <?php } ?>

                </select>

            </div>

            <div>
                <label>Price (₹) *</label>
                <input type="number" name="price" value="<?php echo $edit_item['price'] ?? ''; ?>">
            </div>

            <div>
                <label>Image (Optional)</label>
                <input type="file" name="image">
            </div>
        </div>

        <label>Description (Optional)</label>
        <textarea name="description"><?php echo $edit_item['description'] ?? ''; ?></textarea>

        <!-- <div class="mmmtoggle-row">
            <label><input type="checkbox" checked> Available for Ordering</label>
            <label><input type="checkbox"> Mark as Special/Featured</label>
        </div> -->

        <div class="mmmtoggle-row">

<label>
<input type="checkbox" name="available" checked>
Available for Ordering
</label>

<label>
<input type="checkbox" name="special"
<?php if(isset($edit_item['special']) && $edit_item['special']=="Yes") echo "checked"; ?>>
Mark as Special/Featured
</label>

</div>


        <?php if($edit_item){ ?>

<input type="hidden" name="id" value="<?php echo $edit_item['id']; ?>">
<button name="update_item" class="mmmbtn-add">UPDATE ITEM</button>

<?php } else { ?>

<button name="add_item" class="mmmbtn-add">ADD ITEM</button>

<?php } 
?>
       
<?php $result = mysqli_query($conn, "SELECT * FROM menu_items");?>

<section class="mmmcard">

<h2>Menu Items</h2>

<table border="1" width="100%" cellpadding="10">

<tr>
<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Special</th>
<th>Action</th>
</tr>

<?php while($item = mysqli_fetch_assoc($result)) { ?>
<tr>

<td><?php echo $item['id']; ?></td>

<td>
<?php if($item['image']){ ?>
<img src="<?php echo $item['image']; ?>" width="60">
<?php } ?>
</td>

<td><?php echo $item['name']; ?></td>
<td><?php echo $item['category']; ?></td>
<td>₹<?php echo $item['price']; ?></td>
<td><?php echo $item['special']; ?></td>

<td>
<a href="manage_menu.php?edit=<?php echo $item['id']; ?>" class="btn-edit">✏️ Edit</a>
|
<a href="manage_menu.php?delete=<?php echo $item['id']; ?>" 
class="btn-delete"
onclick="return confirm('Delete item?')">🗑 Delete</a>
</td>

</tr>
<?php } ?>

</table>

</section>

</section>
    
     </form>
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
