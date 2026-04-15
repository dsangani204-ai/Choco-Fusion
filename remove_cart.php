<?php
session_start();

$id = $_GET['id'];

foreach($_SESSION['cart'] as $key=>$value)
{
if($value['id']==$id)
{
unset($_SESSION['cart'][$key]);
}
}

header("Location:add_to_cart.php");
?>