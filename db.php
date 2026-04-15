<?php
// $conn = new mysqli("localhost", "root", "", "user_system");
// $connect = mysqli_connect("localhost", "root", "", "user_system");

// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }
?>

<?php
$conn = mysqli_connect("localhost", "root", "", "choco_shop");

if(!$conn)
{
    die("Connection Failed: " . mysqli_connect_error());
}
?>