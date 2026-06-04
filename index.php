<!DOCTYPE html>
<html lang="en">
    
<?php

include 'includes/session.php';
include 'includes/db.php';

$featured = mysqli_query(
    $conn,
    "SELECT * FROM products ORDER BY id DESC LIMIT 4"
);

$popular = mysqli_query(
    $conn,
    "SELECT * FROM products ORDER BY id ASC LIMIT 8"
);

?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cape Market</title>

    <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>
<?php include 'includes/navbar.php'; ?>

<section class="hero">

    <div class="hero-content">

        <h1>

            Buy & Sell
            Anything

        </h1>

        <p>

            Discover amazing products from local sellers.

        </p>

       <form class="search-box" method="GET" action="products.php">

            <input
            type="text"
            name="search"
            placeholder="Search products">

            <button type="submit">
            Search
            </button>

        </form>

    </div>

</section>

<section class="featured-products">

    <h2>Featured Products</h2>

<div class="product-grid">

<?php while($product = mysqli_fetch_assoc($featured)) { ?>

<div class="product-card">

    <img src="uploads/<?= $product['image']; ?>" alt="<?= $product['product_name']; ?>">

    <div class="product-card-content">

        <h3><?= $product['product_name']; ?></h3>

        <p>R<?= $product['price']; ?></p>

        <a href="product-details.php?id=<?= $product['id']; ?>" class="product-btn">
            View Product
        </a>

    </div>

</div>

<?php } ?>

</div>

</section>

<section class="categories">

    <h2>Browse Categories</h2>

    <div class="category-grid">

        <a href="products.php?category=1" class="category-card">
        Electronics
        </a>

        <a href="products.php?category=2" class="category-card">
        Clothing
        </a>

        <a href="products.php?category=3" class="category-card">
        Hygiene
        </a>

        <a href="products.php?category=4" class="category-card">
        Home
        </a>

        <a href="products.php?category=5" class="category-card">
        Hardware
        </a>

        <a href="products.php?category=6" class="category-card">
        Sports
        </a>

        <a href="products.php?category=7" class="category-card">
        Beauty
        </a>

        <a href="products.php?category=8" class="category-card">
        Vehicles
        </a>

    </div>

</section>

<section class="popular">

    <h2>Popular Listings</h2>

    <div class="product-grid">

        <?php while($product = mysqli_fetch_assoc($popular)) { ?>

            <div class="product-card">

                <img src="uploads/<?= $product['image']; ?>" alt="<?= $product['product_name']; ?>">

                <div class="product-card-content">

                    <h3><?= $product['product_name']; ?></h3>

                    <p>R<?= $product['price']; ?></p>

                    <a href="product-details.php?id=<?= $product['id']; ?>" class="product-btn">
                        View Product
                    </a>

                </div>

            </div>

        <?php } ?>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

</body>

</html>