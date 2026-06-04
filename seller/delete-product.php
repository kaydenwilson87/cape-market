<?php

include '../includes/session.php';
include '../includes/db.php';

if($_SESSION['role'] != 'user')
{
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

$seller_id = $_SESSION['user_id'];


$delete_order_items = "DELETE FROM order_items
                       WHERE product_id='$id'";

mysqli_query($conn, $delete_order_items);


$delete_product = "DELETE FROM products
                   WHERE id='$id'
                   AND seller_id='$seller_id'";

mysqli_query($conn, $delete_product);

header("Location: my-products.php");
exit();

?>