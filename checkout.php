<?php

include 'includes/session.php';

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

$subtotal = 0;
$delivery = 50;

foreach($_SESSION['cart'] as $item)
{
    $subtotal += $item['price'] * $item['quantity'];
}

$total = $subtotal + $delivery;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout - Cape Market</title>

    <link rel="stylesheet" href="assets/css/main.css">

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<section class="checkout-page">

    <div class="checkout-form-box">

        <h1>Checkout</h1>

        <p class="checkout-subtitle">
            Enter your delivery details to complete your order.
        </p>

        <form action="place-order.php" method="POST" onsubmit="return validateCheckoutForm();">

            <label>Full Name</label>
            <input
                type="text"
                id="checkout_name"
                name="full_name"
                placeholder="Enter your full name">

            <label>Email Address</label>
            <input
                type="email"
                id="checkout_email"
                name="email"
                placeholder="Enter your email address">

            <label>Phone Number</label>
            <input
                type="text"
                id="checkout_phone"
                name="phone"
                placeholder="Enter your phone number">

            <label>Delivery Address</label>
            <input
                type="text"
                id="checkout_address"
                name="address"
                placeholder="Enter your delivery address">

            <label>City</label>
            <input
                type="text"
                id="checkout_city"
                name="city"
                placeholder="Enter your city">

            <label>Payment Method</label>
            <select name="payment_method">
                <option>Cash on Delivery</option>
                <option>Card Payment</option>
                <option>EFT</option>
            </select>

            <button type="submit" class="btn checkout-full">
                Complete Purchase
            </button>

        </form>

    </div>

    <div class="checkout-summary-box">

        <h2>Order Summary</h2>

        <?php foreach($_SESSION['cart'] as $item) { ?>

            <?php
                $item_total = $item['price'] * $item['quantity'];
            ?>

            <div class="checkout-product-row">

                <div class="checkout-product-info">

                    <img
                        src="uploads/<?= $item['image']; ?>"
                        alt="<?= $item['name']; ?>">

                    <div>

                        <strong>
                            <?= $item['name']; ?>
                        </strong>

                        <p>
                            Qty: <?= $item['quantity']; ?>
                        </p>

                    </div>

                </div>

                <strong>
                    R<?= number_format($item_total, 2); ?>
                </strong>

            </div>

        <?php } ?>

        <div class="summary-row">

            <span>Subtotal</span>

            <strong>R<?= number_format($subtotal, 2); ?></strong>

        </div>

        <div class="summary-row">

            <span>Delivery</span>

            <strong>R<?= number_format($delivery, 2); ?></strong>

        </div>

        <div class="summary-row total-row">

            <span>Total</span>

            <strong>R<?= number_format($total, 2); ?></strong>

        </div>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

<script src="assets/js/validation.js"></script>

</body>

</html>