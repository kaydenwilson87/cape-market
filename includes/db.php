<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "cape_market";

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

if(!$conn)
{
    die("Database Connection Failed");
}
?>