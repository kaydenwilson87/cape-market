<?php

include '../includes/session.php';
include '../includes/db.php';

if($_SESSION['role'] != 'admin')
{
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT products.*, users.full_name, categories.category_name
        FROM products
        LEFT JOIN users
        ON products.seller_id = users.id
        LEFT JOIN categories
        ON products.category_id = categories.id
        ORDER BY products.id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Products - Cape Market</title>

    <link rel="stylesheet" href="../assets/css/main.css">

</head>

<body>

<section class="management-page">

    <div class="management-header">

        <div>

            <h1>Manage Products</h1>

            <p>Review, monitor, and remove marketplace listings.</p>

        </div>

        <a href="dashboard.php" class="btn">
            Back to Dashboard
        </a>

    </div>

    <?php if(mysqli_num_rows($result) == 0) { ?>

        <div class="empty-state">

            <h2>No products found</h2>

            <p>
                There are currently no marketplace products to manage.
            </p>

        </div>

    <?php } else { ?>

        <div class="table-card">

            <table class="admin-product-table">

                <thead>

                    <tr>

                        <th>Product</th>

                        <th>Seller</th>

                        <th>Category</th>

                        <th>Price</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    <?php while($product = mysqli_fetch_assoc($result)) { ?>

                        <tr>

                            <td>

                                <div class="table-product-info">

                                    <img
                                        src="../uploads/<?= $product['image']; ?>"
                                        alt="<?= $product['product_name']; ?>">

                                    <span>
                                        <?= $product['product_name']; ?>
                                    </span>

                                </div>

                            </td>

                            <td>
                                <?= $product['full_name'] ? $product['full_name'] : 'Unknown Seller'; ?>
                            </td>

                            <td>

                                <span class="role-badge">
                                    <?= $product['category_name'] ? $product['category_name'] : 'Uncategorized'; ?>
                                </span>

                            </td>

                            <td>
                                R<?= number_format($product['price'], 2); ?>
                            </td>

                            <td>

                                <a
                                    href="delete-product.php?id=<?= $product['id']; ?>"
                                    class="small-btn danger-btn"
                                    onclick="return confirm('Are you sure you want to delete this product from the marketplace?');">

                                    Delete

                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    <?php } ?>

</section>

</body>

</html>