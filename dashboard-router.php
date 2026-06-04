<?php

include 'includes/session.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if($_SESSION['role'] == 'admin')
{
    header("Location: admin/dashboard.php");
    exit();
}
else
{
    header("Location: seller/dashboard.php");
    exit();
}

?>