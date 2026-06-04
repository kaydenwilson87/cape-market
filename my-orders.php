<?php

include 'includes/session.php';
include 'includes/db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM orders
        WHERE user_id='$user_id'
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders - Cape Market</title>

    <link rel="stylesheet" href="assets/css/main.css">

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<section class="management-page">

    <div class="management-header">

        <div>

            <h1>My Orders</h1>

            <p>View your recent purchases and order history.</p>

        </div>

        <a href="products.php" class="btn">
            Continue Shopping
        </a>

    </div>

    <?php if(mysqli_num_rows($result) == 0) { ?>

        <div class="empty-state">

            <h2>No orders yet</h2>

            <p>You have not placed any orders yet.</p>

            <a href="products.php" class="btn">
                Browse Products
            </a>

        </div>

    <?php } else { ?>

        <div class="table-card">

            <table>

                <thead>

                    <tr>

                        <th>Order ID</th>

                        <th>Total</th>

                        <th>Status</th>

                        <th>Date</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    <?php while($order = mysqli_fetch_assoc($result)) { ?>

                        <tr>

                            <td>#<?= $order['id']; ?></td>

                            <td>R<?= number_format($order['total'], 2); ?></td>

                            <td>
                                <span class="role-badge">
                                    <?= $order['status']; ?>
                                </span>
                            </td>

                            <td><?= $order['created_at']; ?></td>

                            <td>
                                <a href="order-details.php?id=<?= $order['id']; ?>" class="small-btn">
                                    View
                                </a>
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    <?php } ?>

</section>

<?php include 'includes/footer.php'; ?>

</body>

</html>