<?php
session_start();

if(isset($_GET['action']) && isset($_GET['index']))
{
    $index = $_GET['index'];
    $action = $_GET['action'];

    if(isset($_SESSION['cart'][$index]))
    {
        // INCREASE
        if($action == "increase")
        {
            $_SESSION['cart'][$index]['qty']++;
        }

        // DECREASE
        if($action == "decrease")
        {
            $_SESSION['cart'][$index]['qty']--;

            // Remove if qty = 0
            if($_SESSION['cart'][$index]['qty'] <= 0)
            {
                unset($_SESSION['cart'][$index]);
                $_SESSION['cart'] = array_values($_SESSION['cart']);
            }
        }
    }
}

// Redirect back
header("Location: add_to_cart.php");
exit();
?>