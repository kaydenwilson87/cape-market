<?php

include 'includes/session.php';
include 'includes/db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0)
{
    header("Location: cart.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$subtotal = 0;
$delivery = 50;

foreach($_SESSION['cart'] as $item)
{
    $subtotal += $item['price'] * $item['quantity'];
}

$total = $subtotal + $delivery;

$order_sql = "INSERT INTO orders
              (user_id, total, status)
              VALUES
              ('$user_id', '$total', 'Pending')";

mysqli_query($conn, $order_sql);

$order_id = mysqli_insert_id($conn);

foreach($_SESSION['cart'] as $item)
{
    $product_id = $item['id'];
    $quantity = $item['quantity'];
    $price = $item['price'];

    $item_sql = "INSERT INTO order_items
                 (order_id, product_id, quantity, price)
                 VALUES
                 ('$order_id', '$product_id', '$quantity', '$price')";

    mysqli_query($conn, $item_sql);
}

unset($_SESSION['cart']);

header("Location: payment-success.php?order_id=".$order_id);
exit();

?>