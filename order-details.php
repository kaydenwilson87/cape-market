<?php

include 'includes/session.php';
include 'includes/db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['id'];

$order_sql = "SELECT * FROM orders
              WHERE id='$order_id'
              AND user_id='$user_id'";

$order_result = mysqli_query($conn, $order_sql);

$order = mysqli_fetch_assoc($order_result);

if(!$order)
{
    header("Location: my-orders.php");
    exit();
}

$items_sql = "SELECT order_items.*, products.product_name, products.image
              FROM order_items
              LEFT JOIN products
              ON order_items.product_id = products.id
              WHERE order_items.order_id='$order_id'";

$items_result = mysqli_query($conn, $items_sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Details - Cape Market</title>

    <link rel="stylesheet" href="assets/css/main.css">

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<section class="management-page">

    <div class="management-header">

        <div>

            <h1>Order #<?= $order['id']; ?></h1>

            <p>Status: <?= $order['status']; ?></p>

        </div>

        <a href="my-orders.php" class="btn">
            Back to Orders
        </a>

    </div>

    <div class="cart-items">

        <?php while($item = mysqli_fetch_assoc($items_result)) { ?>

            <div class="cart-item-card">

                <img src="uploads/<?= $item['image']; ?>" alt="<?= $item['product_name']; ?>">

                <div class="cart-product-info">

                    <h3><?= $item['product_name']; ?></h3>

                    <p>R<?= number_format($item['price'], 2); ?></p>

                </div>

                <div class="cart-total">

                    <strong>Qty: <?= $item['quantity']; ?></strong>

                </div>

                <div class="cart-total">

                    <strong>
                        R<?= number_format($item['price'] * $item['quantity'], 2); ?>
                    </strong>

                </div>

            </div>

        <?php } ?>

    </div>

    <div class="cart-summary-box" style="margin-top:30px;">

        <h2>Order Summary</h2>

        <div class="summary-row total-row">

            <span>Total</span>

            <strong>R<?= number_format($order['total'], 2); ?></strong>

        </div>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

</body>

</html>