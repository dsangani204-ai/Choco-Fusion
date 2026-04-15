<?php
session_start();

// $file = "users.txt";

// if(!file_exists($file)){
// fopen($file,"w");
// }

// $users = file($file, FILE_IGNORE_NEW_LINES);

// $edit_user = null;
include("database/db.php");
/* ADD USER */
// if(isset($_POST['add_user'])){

// $id = count($users) + 1;
// $name = $_POST['name'];
// $email = $_POST['email'];
// $password = $_POST['password'];
// $role = $_POST['role'];
// $date = date("d-m-Y H:i:s");

// $data = $id."|".$name."|".$email."|".$password."|".$role."|".$date."\n";

// file_put_contents($file,$data,FILE_APPEND);

if(isset($_POST['add_user']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $query = "INSERT INTO users (name, email, password, role) 
              VALUES ('$name', '$email', '$password', '$role')";

    mysqli_query($conn, $query);

    header("Location: manage_user.php");
    exit();
}



/* DELETE USER */
// if(isset($_GET['delete'])){

// $id = $_GET['delete'];

// $new_data="";

// foreach($users as $user){

// $row = explode("|",$user);

// if($row[0] != $id){
// $new_data .= $user."\n";
// }

// }

// file_put_contents($file,$new_data);

// header("Location: manage_user.php");
// exit();}



if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    $query = "DELETE FROM users WHERE id='$id'";
    mysqli_query($conn, $query);

    header("Location: manage_user.php");
    exit();
}


/* EDIT LOAD */
// if(isset($_GET['edit'])){

// $id = $_GET['edit'];

// foreach($users as $user){

// $row = explode("|",$user);

// if($row[0] == $id){

// $edit_user = [
// "id"=>$row[0],
// "name"=>$row[1],
// "email"=>$row[2],
// "password"=>$row[3],
// "role"=>$row[4]
// ];}}}

if(isset($_GET['edit']))
{
    $id = $_GET['edit'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
    $edit_user = mysqli_fetch_assoc($result);
}





/* UPDATE USER */

// if(isset($_POST['update_user'])){

// $id = $_POST['id'];

// $new_data="";

// foreach($users as $user){

// $row = explode("|",$user);

// if($row[0] == $id){

// $new_data .= $id."|".$_POST['name']."|".$_POST['email']."|".$_POST['password']."|".$_POST['role']."|".date("d-m-Y H:i:s")."\n";
// }else{

// $new_data .= $user."\n";

// }

// }

// file_put_contents($file,$new_data);

// header("Location: manage_user.php");
// exit();

// }

if(isset($_POST['update_user']))
{
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $query = "UPDATE users 
              SET name='$name', email='$email', password='$password', role='$role' 
              WHERE id='$id'";

    mysqli_query($conn, $query);

    header("Location: manage_user.php");
    exit();
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - Admin</title>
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
        <a href="manage_user.php" class="active">Manage Users</a>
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

<!-- Main Content -->
<div class="mucontainer">
    <h1>Manage Users</h1>

    <div class="mucard">
        <h2>Add New User</h2>

        <!-- <form>
            <div class="murow">
                <div class="muform-group">
                    <label>Full Name</label>
                    <input type="text" placeholder="Enter full name">
                </div>

                <div class="muform-group">
                    <label>Email Address</label>
                    <input type="email" value="admin@example.com">
                </div>
            </div>

            <div class="murow">
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" placeholder="******">
                    <small>Minimum 6 characters.</small>
                </div>

                <div class="muform-group">
                    <label>Confirm Password</label>
                    <input type="password">
                </div>
            </div>

            <div class="muform-group">
                <label>Role</label>
                <select>
                    <option>User</option>
                    <option>Admin</option>
                </select>
            </div>

            <button type="submit" class="btn">ADD USER</button>
        </form> -->

<form method="POST" onsubmit="return validateForm()">

<input type="hidden" name="id" value="<?php echo $edit_user['id'] ?? ''; ?>">

<div class="murow">

<div class="muform-group">
<label>Full Name</label>
<input type="text" name="name" value="<?php echo $edit_user['name'] ?? ''; ?>">
</div>

<div class="muform-group">
<label>Email Address</label>
<input type="email" name="email" value="<?php echo $edit_user['email'] ?? ''; ?>">
</div>

</div>


<div class="murow">

<div class="muform-group">
<label>Password *</label>
<input type="password" id="password" name="password">
<small>Minimum 6 characters.</small>
</div>

<div class="muform-group">
<label>Confirm Password</label>
<input type="password" id="confirm_password" name="confirm_password">
</div>

</div>


<!-- ROLE NICHE AAJAYEGA -->
<div class="muform-group">
<label>Role</label>

<select name="role">

<option value="User"
<?php if(isset($edit_user['role']) && $edit_user['role']=="User") echo "selected"; ?>>
User
</option>

<option value="Admin"
<?php if(isset($edit_user['role']) && $edit_user['role']=="Admin") echo "selected"; ?>>
Admin
</option>

</select>

</div>


<?php if(isset($edit_user) && $edit_user){ ?>

<button name="update_user" class="btn">Update User</button>

<a href="manage_user.php">
<button type="button" class="btn-cancel">Cancel Edit</button>
</a>

<?php } else { ?>

<button name="add_user" class="btn">ADD USER</button>

<?php } ?>

</form>

    <?php $result = mysqli_query($conn, "SELECT * FROM users"); ?>

<div class="mucard">

<h2>User List</h2>

<table border="1" width="100%" cellpadding="10">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Registered On</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td>
<?php if($row['role']=="Admin"){ ?>
    <span class="role-admin">Admin</span>
<?php } else { ?>
    <span class="role-user">User</span>
<?php } ?>
</td>

<td><?php echo $row['created_at']; ?></td>

<td>

<a href="manage_user.php?edit=<?php echo $row['id']; ?>" class="btn-edit">
✏ Edit
</a>

|

<a href="manage_user.php?delete=<?php echo $row['id']; ?>" 
class="btn-delete"
onclick="return confirm('Delete user?')">
🗑 Delete
</a>

</td>

</tr>
<?php } ?>

</table>

</div>


    </div>
</div>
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

function validateForm(){

let password = document.getElementById("password").value;
let confirm = document.getElementById("confirm_password").value;

if(password.length < 6){

alert("Password must be at least 6 characters");
return false;

}

if(password !== confirm){

alert("Password and Confirm Password do not match");
return false;

}

return true;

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
