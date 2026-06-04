<?php

include '../includes/session.php';
include '../includes/db.php';

if($_SESSION['role'] != 'user')
{
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* Count user's product listings */
$listings_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total_listings
     FROM products
     WHERE seller_id='$user_id'"
);

$listings_data = mysqli_fetch_assoc($listings_query);

$total_listings = $listings_data['total_listings'];


/* Count user's orders */
$orders_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total_orders
     FROM orders
     WHERE user_id='$user_id'"
);

$orders_data = mysqli_fetch_assoc($orders_query);

$total_orders = $orders_data['total_orders'];


/* Calculate earnings from products this user sold */
$earnings_query = mysqli_query(
    $conn,
    "SELECT SUM(order_items.price * order_items.quantity) AS total_earnings
     FROM order_items
     INNER JOIN products
     ON order_items.product_id = products.id
     WHERE products.seller_id='$user_id'"
);

$earnings_data = mysqli_fetch_assoc($earnings_query);

$total_earnings = $earnings_data['total_earnings'];

if($total_earnings == NULL)
{
    $total_earnings = 0;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Dashboard - Cape Market</title>

    <link rel="stylesheet" href="../assets/css/main.css">

</head>

<body>

<section class="seller-dashboard-page">

    <div class="dashboard-header">

        <div>

            <h1>User Dashboard</h1>

            <p>
                Welcome, <?= $_SESSION['full_name']; ?>
            </p>

        </div>

        <div style="display:flex; gap:12px; flex-wrap:wrap;">

            <a href="../index.php" class="btn">
                Back to Home
            </a>

            <a href="../logout.php" class="dashboard-logout">
                Logout
            </a>

        </div>

    </div>

    <div class="dashboard-stats">

        <div class="dashboard-stat-card">

            <h3>My Listings</h3>

            <p><?= $total_listings; ?></p>

            <span>Your active marketplace listings</span>

        </div>

        <div class="dashboard-stat-card">

            <h3>My Orders</h3>

            <p><?= $total_orders; ?></p>

            <span>Your completed purchases</span>

        </div>

        <div class="dashboard-stat-card">

            <h3>Wallet</h3>

            <p>R<?= number_format($total_earnings, 2); ?></p>

            <span>Total earned from sold products</span>

        </div>

    </div>

    <div class="dashboard-actions-box">

        <h2>Quick Actions</h2>

        <div class="dashboard-actions">

            <a href="add-product.php" class="btn">
                Add Product
            </a>

            <a href="my-products.php" class="btn">
                Manage My Listings
            </a>

            <a href="../products.php" class="btn">
                Browse Products
            </a>

            <a href="../cart.php" class="btn">
                View Cart
            </a>

            <a href="../my-orders.php" class="btn">
                My Orders
            </a>

        </div>

    </div>

</section>

</body>

</html>