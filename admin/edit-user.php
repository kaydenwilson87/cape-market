<?php

include '../includes/session.php';
include '../includes/db.php';

if($_SESSION['role'] != 'admin')
{
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

$result =
mysqli_query(
$conn,
"SELECT * FROM users WHERE id='$id'"
);

$user =
mysqli_fetch_assoc($result);

if(isset($_POST['update_user']))
{

    $role = $_POST['role'];

    mysqli_query(
    $conn,
    "UPDATE users
     SET role='$role'
     WHERE id='$id'"
    );

    header("Location: users.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>

<title>Edit User</title>

<link rel="stylesheet"
href="../assets/css/main.css">

</head>
<body>

<h1>Edit User Role</h1>

<form method="POST">

<p>
<?= $user['full_name']; ?>
</p>

<select name="role">

    <option value="user" <?php if($user['role'] == 'user') echo 'selected'; ?>>
        User
    </option>

    <option value="admin" <?php if($user['role'] == 'admin') echo 'selected'; ?>>
        Admin
    </option>

</select>

<button
type="submit"
name="update_user">

Update Role

</button>

</form>

</body>
</html>