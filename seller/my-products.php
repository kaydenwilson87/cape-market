<?php

include '../includes/session.php';
include '../includes/db.php';

if($_SESSION['role'] != 'user')
{
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

$sql = "SELECT products.*, categories.category_name
        FROM products
        LEFT JOIN categories
        ON products.category_id = categories.id
        WHERE products.seller_id='$seller_id'
        ORDER BY products.id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Products - Cape Market</title>

    <link rel="stylesheet" href="../assets/css/main.css">

</head>

<body>

<section class="management-page">

    <div class="management-header">

        <div>

            <h1>My Products</h1>

            <p>View, edit, and delete your marketplace listings.</p>

        </div>

        <div style="display:flex; gap:12px; flex-wrap:wrap;">

            <a href="dashboard.php" class="btn">
                Back to Dashboard
            </a>

            <a href="add-product.php" class="btn">
                Add Product
            </a>

        </div>

    </div>

    <?php if(mysqli_num_rows($result) == 0) { ?>

        <div class="empty-state">

            <h2>No listings yet</h2>

            <p>
                You have not added any products to the marketplace yet. Use the Add Product button above to create your first listing.
            </p>

        </div>

    <?php } else { ?>

        <div class="product-grid">

            <?php while($product = mysqli_fetch_assoc($result)) { ?>

                <div class="product-card">

                    <img
                        src="../uploads/<?= $product['image']; ?>"
                        alt="<?= $product['product_name']; ?>">

                    <div class="product-card-content">

                        <h3><?= $product['product_name']; ?></h3>

                        <p>R<?= number_format($product['price'], 2); ?></p>

                        <span class="category-label">
                            <?= $product['category_name'] ? $product['category_name'] : 'Uncategorized'; ?>
                        </span>

                        <div class="card-actions">

                            <a
                                href="edit-product.php?id=<?= $product['id']; ?>"
                                class="small-btn">

                                Edit

                            </a>

                            <a
                                href="delete-product.php?id=<?= $product['id']; ?>"
                                class="small-btn danger-btn"
                                onclick="return confirm('Are you sure you want to delete this product?');">

                                Delete

                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

        </div>

    <?php } ?>

</section>

</body>

</html>