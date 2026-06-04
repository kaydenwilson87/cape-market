<?php

include 'includes/session.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$subtotal = 0;
$delivery = 50;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cart - Cape Market</title>

    <link rel="stylesheet" href="assets/css/main.css">

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<section class="cart-page">

    <h1>Shopping Cart</h1>

    <?php if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) { ?>

        <div class="cart-summary-box">

            <h2>Your cart is empty</h2>

            <p style="margin-bottom:20px;">
                Browse products and add items to your cart.
            </p>

            <a href="products.php" class="btn">
                Continue Shopping
            </a>

        </div>

    <?php } else { ?>

        <div class="cart-layout">

            <div class="cart-items">

                <?php foreach($_SESSION['cart'] as $item) { ?>

                    <?php

                    $item_total = $item['price'] * $item['quantity'];

                    $subtotal += $item_total;

                    ?>

                    <div class="cart-item-card">

                        <img src="uploads/<?= $item['image']; ?>" alt="<?= $item['name']; ?>">

                        <div class="cart-product-info">

                            <h3><?= $item['name']; ?></h3>

                            <p>R<?= number_format($item['price'], 2); ?></p>

                        </div>

                        <div class="cart-quantity">

                            <a href="update-cart.php?id=<?= $item['id']; ?>&action=decrease" class="quantity-btn">
                                -
                            </a>

                            <span><?= $item['quantity']; ?></span>

                            <a href="update-cart.php?id=<?= $item['id']; ?>&action=increase" class="quantity-btn">
                                +
                            </a>

                        </div>

                        <div class="cart-total">

                            <strong>R<?= number_format($item_total, 2); ?></strong>

                        </div>

                        <a
                        href="update-cart.php?id=<?= $item['id']; ?>&action=remove"
                        class="remove-btn"
                        onclick="return confirm('Remove this item from your cart?');">

                        Remove

                        </a>

                    </div>

                <?php } ?>

            </div>

            <div class="cart-summary-box">

                <h2>Order Summary</h2>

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

                    <strong>R<?= number_format($subtotal + $delivery, 2); ?></strong>

                </div>

                <a href="checkout.php" class="btn checkout-full">
                    Proceed To Checkout
                </a>

                <a href="products.php" class="continue-shopping">
                    Continue Shopping
                </a>

            </div>

        </div>

    <?php } ?>

</section>

<?php include 'includes/footer.php'; ?>

</body>

</html>