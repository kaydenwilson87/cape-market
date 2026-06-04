<?php

include 'includes/session.php';
include 'includes/db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM users WHERE id='$user_id'";

$result = mysqli_query($conn, $sql);

$user = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile - Cape Market</title>

    <link rel="stylesheet" href="assets/css/main.css">

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<section class="profile-page">

    <div class="management-header">

        <div>

            <h1>My Profile</h1>

            <p>View your Cape Market account details.</p>

        </div>

        <a href="index.php" class="btn">
            Back to Home
        </a>

    </div>

    <div class="profile-card">

        <div class="profile-avatar">
            👤
        </div>

        <h2><?= $user['full_name']; ?></h2>

        <p class="profile-role">
            <?= $user['role']; ?>
        </p>

        <div class="profile-details">

            <div class="profile-row">

                <span>Full Name</span>

                <strong><?= $user['full_name']; ?></strong>

            </div>

            <div class="profile-row">

                <span>Email</span>

                <strong><?= $user['email']; ?></strong>

            </div>

            <div class="profile-row">

                <span>Account Type</span>

                <strong><?= $user['role']; ?></strong>

            </div>

            <div class="profile-row">

                <span>Member Since</span>

                <strong><?= $user['created_at']; ?></strong>

            </div>

        </div>

        <div class="profile-actions">

            <?php if($user['role'] == 'admin') { ?>

                <a href="admin/dashboard.php" class="btn">
                    Admin Dashboard
                </a>

            <?php } else { ?>

                <a href="seller/dashboard.php" class="btn">
                    User Dashboard
                </a>

            <?php } ?>

            <a href="logout.php" class="small-btn danger-btn">
                Logout
            </a>

        </div>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

</body>

</html>