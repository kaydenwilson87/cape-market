<?php

include '../includes/session.php';
include '../includes/db.php';

if($_SESSION['role'] != 'admin')
{
    header("Location: ../login.php");
    exit();
}

$users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$products = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products"));
$normal_users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='user'"));

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - Cape Market</title>

    <link rel="stylesheet" href="../assets/css/main.css">

</head>

<body>

<section class="admin-dashboard-page">

    <div class="dashboard-header">

        <div>

            <h1>Admin Dashboard</h1>

            <p>
                Welcome, <?= $_SESSION['full_name']; ?>
            </p>

        </div>

<div style="display:flex; gap:12px; flex-wrap:wrap;">

    <a href="../index.php" class="btn">
        Back to Home
    </a>

    <a href="../logout.php" class="dashboard-logout">
        Logout
    </a>

</div>

    </div>

    <div class="dashboard-stats">

        <div class="dashboard-stat-card">

            <h3>Total Users</h3>

            <p><?= $users; ?></p>

            <span>Registered accounts</span>

        </div>

        <div class="dashboard-stat-card">

            <h3>Total Products</h3>

            <p><?= $products; ?></p>

            <span>Marketplace listings</span>

        </div>

        <div class="dashboard-stat-card">

            <h3>Normal Users</h3>
            <p><?= $normal_users; ?></p>
            <span>Users who can buy and sell</span>

        </div>

    </div>

    <div class="admin-cards">

        <a href="users.php">

            <h2>Manage Users</h2>

            <p>Create, view, update and delete user accounts.</p>

        </a>

        <a href="products.php">

            <h2>Manage Products</h2>

            <p>Review and remove marketplace listings.</p>

        </a>

        <a href="statistics.php">

            <h2>Statistics</h2>

            <p>View marketplace totals and user role data.</p>

        </a>

    </div>

</section>

</body>

</html>