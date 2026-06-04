<?php

include '../includes/session.php';
include '../includes/db.php';

if($_SESSION['role'] != 'admin')
{
    header("Location: ../login.php");
    exit();
}

$total_users = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users")
);

$normal_users = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users WHERE role='user'")
);

$admins = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users WHERE role='admin'")
);

$total_products = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM products")
);

$category_stats = mysqli_query(
    $conn,
    "SELECT categories.category_name, COUNT(products.id) AS total
     FROM categories
     LEFT JOIN products
     ON products.category_id = categories.id
     GROUP BY categories.id"
);

$recent_products = mysqli_query(
    $conn,
    "SELECT products.*, users.full_name, categories.category_name
     FROM products
     LEFT JOIN users
     ON products.seller_id = users.id
     LEFT JOIN categories
     ON products.category_id = categories.id
     ORDER BY products.id DESC
     LIMIT 5"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Statistics - Cape Market</title>

    <link rel="stylesheet" href="../assets/css/main.css">

</head>

<body>

<section class="statistics-page">

    <div class="management-header">

        <div>

            <h1>Marketplace Statistics</h1>

            <p>View user activity, product totals and marketplace performance.</p>

        </div>

        <a href="dashboard.php" class="btn">
            Back to Dashboard
        </a>

    </div>

    <div class="stats-card-grid">

        <div class="stats-card">

            <h3>Total Users</h3>

            <p><?= $total_users; ?></p>

            <span>Registered accounts</span>

        </div>

        <div class="stats-card">

            <h3>Normal Users</h3>

            <p><?= $normal_users; ?></p>

            <span>Can buy and sell</span>

        </div>

        <div class="stats-card">

            <h3>Admins</h3>

            <p><?= $admins; ?></p>

            <span>Platform managers</span>

        </div>

        <div class="stats-card">

            <h3>Total Products</h3>

            <p><?= $total_products; ?></p>

            <span>Marketplace listings</span>

        </div>

    </div>

    <div class="statistics-layout">

        <div class="chart-card">

            <h2>Products by Category</h2>

            <?php while($category = mysqli_fetch_assoc($category_stats)) { ?>

                <?php

                $bar_width = 0;

                if($total_products > 0)
                {
                    $bar_width = ($category['total'] / $total_products) * 100;
                }

                ?>

                <div class="chart-row">

                    <div class="chart-label">

                        <span><?= $category['category_name']; ?></span>

                        <strong><?= $category['total']; ?></strong>

                    </div>

                    <div class="bar-track">

                        <div
                            class="bar-fill"
                            style="width: <?= $bar_width; ?>%;">
                        </div>

                    </div>

                </div>

            <?php } ?>

        </div>

        <div class="chart-card">

            <h2>User Role Breakdown</h2>

            <div class="role-summary">

                <div class="role-box">

                    <span>User</span>

                    <strong><?= $normal_users; ?></strong>

                </div>

                <div class="role-box">

                    <span>Admin</span>

                    <strong><?= $admins; ?></strong>

                </div>

            </div>

            <div class="trend-note">

                <h3>Marketplace Trend</h3>

                <p>
                    The platform currently has <?= $total_users; ?> registered users and
                    <?= $total_products; ?> active product listings. This shows the current
                    growth level of the Cape Market C2C marketplace.
                </p>

            </div>

        </div>

    </div>

    <div class="table-card statistics-table">

        <h2>Recent Product Listings</h2>

        <table>

            <thead>

                <tr>

                    <th>Product</th>

                    <th>Category</th>

                    <th>Seller</th>

                    <th>Price</th>

                </tr>

            </thead>

            <tbody>

                <?php while($product = mysqli_fetch_assoc($recent_products)) { ?>

                    <tr>

                        <td><?= $product['product_name']; ?></td>

                        <td><?= $product['category_name']; ?></td>

                        <td><?= $product['full_name']; ?></td>

                        <td>R<?= number_format($product['price'], 2); ?></td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</section>

</body>

</html>