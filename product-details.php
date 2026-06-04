<?php

include 'includes/session.php';
include 'includes/db.php';

$id = $_GET['id'];

$sql = "SELECT products.*, users.full_name
        FROM products
        LEFT JOIN users
        ON products.seller_id = users.id
        WHERE products.id='$id'";

$result = mysqli_query($conn, $sql);

$product = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $product['product_name']; ?> - Cape Market</title>

    <link rel="stylesheet" href="assets/css/main.css">

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<section class="product-details-page">

    <div class="product-details-image">

        <img src="uploads/<?= $product['image']; ?>" alt="<?= $product['product_name']; ?>">

    </div>

    <div class="product-details-info">

        <span class="product-status">Available</span>

        <h1><?= $product['product_name']; ?></h1>

        <h2>R<?= $product['price']; ?></h2>

        <p class="seller-name">
        Listed by:
        <?= $product['full_name'] ? $product['full_name'] : 'Unknown Seller'; ?>
        </p>

        <div class="product-description-box">

            <h3>Description</h3>

            <p><?= $product['description']; ?></p>

        </div>

        <div class="quantity-selector">

            <button type="button">-</button>

            <span>1</span>

            <button type="button">+</button>

        </div>

        <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $product['seller_id']) { ?>

    <button class="btn disabled-btn" disabled>
        You cannot buy your own product
    </button>

<?php } else { ?>

    <a href="add-to-cart.php?id=<?= $product['id']; ?>" class="btn">
        Add To Cart
    </a>

<?php } ?>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

</body>

</html>