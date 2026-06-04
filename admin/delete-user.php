<?php

include '../includes/session.php';
include '../includes/db.php';

if($_SESSION['role'] != 'admin')
{
    header("Location: ../login.php");
    exit();
}

if(!isset($_GET['id']))
{
    header("Location: users.php");
    exit();
}

$id = $_GET['id'];

if($id == $_SESSION['user_id'])
{
    echo "<script>
            alert('You cannot delete your own admin account.');
            window.location.href='users.php';
          </script>";
    exit();
}

$delete_user_order_items = "
    DELETE order_items
    FROM order_items
    INNER JOIN orders
    ON order_items.order_id = orders.id
    WHERE orders.user_id = '$id'
";

mysqli_query($conn, $delete_user_order_items);

$delete_user_orders = "
    DELETE FROM orders
    WHERE user_id = '$id'
";

mysqli_query($conn, $delete_user_orders);

$delete_product_order_items = "
    DELETE order_items
    FROM order_items
    INNER JOIN products
    ON order_items.product_id = products.id
    WHERE products.seller_id = '$id'
";

mysqli_query($conn, $delete_product_order_items);

$delete_products = "
    DELETE FROM products
    WHERE seller_id = '$id'
";

mysqli_query($conn, $delete_products);

$delete_user = "
    DELETE FROM users
    WHERE id = '$id'
";

mysqli_query($conn, $delete_user);

header("Location: users.php");
exit();

?>