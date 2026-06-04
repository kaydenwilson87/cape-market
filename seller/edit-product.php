<?php

include '../includes/session.php';
include '../includes/db.php';

if($_SESSION['role'] != 'user')
{
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

$seller_id = $_SESSION['user_id'];

$sql = "SELECT *
        FROM products
        WHERE id='$id'
        AND seller_id='$seller_id'";

$result = mysqli_query($conn, $sql);

$product = mysqli_fetch_assoc($result);

if(isset($_POST['update_product']))
{
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    $update = "UPDATE products
               SET
               product_name='$product_name',
               description='$description',
               price='$price'
               WHERE id='$id'
               AND seller_id='$seller_id'";

    mysqli_query($conn, $update);

    header("Location: my-products.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Product</title>

<link rel="stylesheet"
href="../assets/css/main.css">

</head>

<body>

<h1>Edit Product</h1>

<form method="POST">

<input
type="text"
name="product_name"
value="<?= $product['product_name']; ?>">

<textarea
name="description"><?= $product['description']; ?></textarea>

<input
type="number"
step="0.01"
name="price"
value="<?= $product['price']; ?>">

<button
type="submit"
name="update_product">

Update Product

</button>

</form>

</body>

</html>