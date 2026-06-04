<?php

include 'includes/session.php';
include 'includes/db.php';

if(isset($_POST['register']))
{
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = 'user';

    if(strlen($password) < 6)
    {
        $error = "Password must be at least 6 characters long.";
    }
    elseif($password != $confirm_password)
    {
        $error = "Passwords do not match.";
    }
    else
    {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users
                (full_name, email, password, role)
                VALUES
                ('$name', '$email', '$hashed_password', '$role')";

        if(mysqli_query($conn, $sql))
        {
            $new_user_id = mysqli_insert_id($conn);

            $_SESSION['user_id'] = $new_user_id;
            $_SESSION['full_name'] = $name;
            $_SESSION['role'] = $role;

            header("Location: index.php");
            exit();
        }
        else
        {
            $error = "Registration failed. Email may already exist.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Cape Market</title>

    <link rel="stylesheet" href="assets/css/main.css">

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<section class="auth-container">

    <div class="auth-box">

        <h1>Create Account</h1>

        <?php if(isset($error)) { ?>

            <p style="color:red; margin-bottom:15px; text-align:center;">
                <?= $error; ?>
            </p>

        <?php } ?>

        <form method="POST" onsubmit="return validateRegisterForm();">

            <label for="full_name">Full Name</label>

            <input
                type="text"
                id="full_name"
                name="full_name"
                placeholder="Enter your full name"
                required>

            <label for="email">Email</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                required>

            <label for="password">Password</label>

            <div class="password-box">

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required>

                <span class="toggle-password" onclick="togglePassword('password', this)">
                    <svg class="eye-icon" viewBox="0 0 24 24">
                        <path d="M12 5C7 5 2.7 8.1 1 12c1.7 3.9 6 7 11 7s9.3-3.1 11-7c-1.7-3.9-6-7-11-7zm0 11.5A4.5 4.5 0 1 1 12 7a4.5 4.5 0 0 1 0 9.5zm0-2A2.5 2.5 0 1 0 12 9a2.5 2.5 0 0 0 0 5.5z"/>
                    </svg>
                </span>

            </div>

            <label for="confirm_password">Confirm Password</label>

            <div class="password-box">

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Confirm your password"
                    required>

                <span class="toggle-password" onclick="togglePassword('confirm_password', this)">
                    <svg class="eye-icon" viewBox="0 0 24 24">
                        <path d="M12 5C7 5 2.7 8.1 1 12c1.7 3.9 6 7 11 7s9.3-3.1 11-7c-1.7-3.9-6-7-11-7zm0 11.5A4.5 4.5 0 1 1 12 7a4.5 4.5 0 0 1 0 9.5zm0-2A2.5 2.5 0 1 0 12 9a2.5 2.5 0 0 0 0 5.5z"/>
                    </svg>
                </span>

            </div>

            <button type="submit" name="register">
                Register
            </button>

        </form>

        <p style="text-align:center; margin-top:20px;">
            Already have an account?
            <a href="login.php" style="color:#159947; font-weight:700;">
                Login here
            </a>
        </p>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

<script src="assets/js/validation.js"></script>

</body>

</html>