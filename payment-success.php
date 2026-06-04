<?php

include 'includes/session.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment Successful - Cape Market</title>

    <link rel="stylesheet" href="assets/css/main.css">

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<section class="payment-success-page">

    <div class="success-card">

        <div class="success-icon">
            ✓
        </div>

        <h1>Payment Successful</h1>

        <p>
            Thank you for your purchase. Your order has been placed successfully.
        </p>

        <div class="success-actions">

            <a href="products.php" class="btn">
                Continue Shopping
            </a>

            <a href="index.php" class="secondary-link">
                Return Home
            </a>

        </div>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

</body>

</html>