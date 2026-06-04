<?php

include 'includes/session.php';
include 'includes/db.php';

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1)
    {
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password']))
        {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == 'admin')
            {
                header("Location: admin/dashboard.php");
                exit();
            }
            else
            {
                header("Location: index.php");
                exit();
            }
        }
        else
        {
            echo "<script>alert('Incorrect password. Please try again.');</script>";
        }
    }
    else
    {
        echo "<script>alert('No account found with that email.');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Cape Market</title>

    <link rel="stylesheet" href="assets/css/main.css">

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<section class="auth-container">

    <div class="auth-box">

        <h1>Login</h1>

        <form method="POST">

            <label for="email">Email</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                required>

            <label for="login_password">Password</label>

            <div class="password-box">

                <input
                    type="password"
                    id="login_password"
                    name="password"
                    placeholder="Enter your password"
                    required>

                <span class="toggle-password" onclick="togglePassword('login_password', this)">
                    <svg class="eye-icon" viewBox="0 0 24 24">
                        <path d="M12 5C7 5 2.7 8.1 1 12c1.7 3.9 6 7 11 7s9.3-3.1 11-7c-1.7-3.9-6-7-11-7zm0 11.5A4.5 4.5 0 1 1 12 7a4.5 4.5 0 0 1 0 9.5zm0-2A2.5 2.5 0 1 0 12 9a2.5 2.5 0 0 0 0 5.5z"/>
                    </svg>
                </span>

            </div>

            <button type="submit" name="login">
                Login
            </button>

        </form>

        <p style="text-align:center; margin-top:20px;">
            Do not have an account?
            <a href="register.php" style="color:#159947; font-weight:700;">
                Register here
            </a>
        </p>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

<script src="assets/js/validation.js"></script>

</body>

</html>