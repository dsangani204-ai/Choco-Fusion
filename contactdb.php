<?php
$conn = mysqli_connect("localhost", "root", "", "choco_shop");

if(!$conn)
{
    die("Connection Failed: " . mysqli_connect_error());
}
?>