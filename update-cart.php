<?php

include 'includes/session.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(isset($_GET['id']) && isset($_GET['action']))
{
    $product_id = $_GET['id'];
    $action = $_GET['action'];

    if(isset($_SESSION['cart'][$product_id]))
    {
        if($action == 'increase')
        {
            $_SESSION['cart'][$product_id]['quantity'] += 1;
        }

        if($action == 'decrease')
        {
            $_SESSION['cart'][$product_id]['quantity'] -= 1;

            if($_SESSION['cart'][$product_id]['quantity'] <= 0)
            {
                unset($_SESSION['cart'][$product_id]);
            }
        }

        if($action == 'remove')
        {
            unset($_SESSION['cart'][$product_id]);
        }
    }
}

header("Location: cart.php");
exit();

?>