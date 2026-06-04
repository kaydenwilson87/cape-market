<?php

include '../includes/session.php';
include '../includes/db.php';

if($_SESSION['role'] != 'admin')
{
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT * FROM users";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Users - Cape Market</title>

    <link rel="stylesheet" href="../assets/css/main.css">

</head>

<body>

<section class="management-page">

    <div class="management-header">

        <div>

            <h1>Manage Users</h1>

            <p>View users and manage their roles.</p>

        </div>

        <a href="dashboard.php" class="btn">
            Back to Dashboard
        </a>

    </div>

    <?php if(mysqli_num_rows($result) == 0) { ?>

    <div class="empty-state">

        <h2>No users found</h2>

        <p>
            There are currently no registered users in the system.
        </p>

    </div>

<?php } else { ?>

    <div class="table-card">

        <table>

            <thead>

                <tr>

                    <th>Name</th>

                    <th>Email</th>

                    <th>Role</th>

                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

                <?php while($user = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td><?= $user['full_name']; ?></td>

                        <td><?= $user['email']; ?></td>

                        <td>
                            <span class="role-badge">
                                <?= $user['role']; ?>
                            </span>
                        </td>

                        <td>

                            <a href="edit-user.php?id=<?= $user['id']; ?>" class="small-btn">
                                Edit
                            </a>

                            <a
                            href="delete-user.php?id=<?= $user['id']; ?>"
                            class="small-btn danger-btn"
                            onclick="return confirm('Are you sure you want to delete this user? This may also remove their listings.');">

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