<?php

include 'includes/session.php';
include 'includes/db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(isset($_GET['id']))
{
    $product_id = $_GET['id'];

    $sql = "SELECT * FROM products WHERE id='$product_id'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $product = mysqli_fetch_assoc($result);

        if(!isset($_SESSION['cart']))
        {
            $_SESSION['cart'] = array();
        }

        if(isset($_SESSION['cart'][$product_id]))
        {
            $_SESSION['cart'][$product_id]['quantity'] += 1;
        }
        else
        {
            $_SESSION['cart'][$product_id] = array(
                'id' => $product['id'],
                'name' => $product['product_name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => 1
            );
        }
    }
}

header("Location: cart.php");
exit();

?>