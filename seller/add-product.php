<?php

include '../includes/session.php';
include '../includes/db.php';

if($_SESSION['role'] != 'user')
{
    header("Location: ../login.php");
    exit();
}

$categories = mysqli_query($conn, "SELECT * FROM categories");

if(isset($_POST['add_product']))
{
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $seller_id = $_SESSION['user_id'];

    $image_name = $_FILES['image']['name'];
    $temp_name = $_FILES['image']['tmp_name'];

    move_uploaded_file($temp_name, "../uploads/".$image_name);

    $sql = "INSERT INTO products
            (seller_id, category_id, product_name, description, price, image)
            VALUES
            ('$seller_id', '$category_id', '$product_name', '$description', '$price', '$image_name')";

    mysqli_query($conn, $sql);

    header("Location: my-products.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Product - Cape Market</title>

    <link rel="stylesheet" href="../assets/css/main.css">

</head>

<body>

<section class="management-page">

    <div class="management-header">

        <div>

            <h1>Add Product</h1>

            <p>Create a new marketplace listing.</p>

        </div>

        <a href="dashboard.php" class="btn">
            Back to Dashboard
        </a>

    </div>

    <div class="form-card">

        <form method="POST" enctype="multipart/form-data">

            <label>Product Name</label>

            <input
                type="text"
                name="product_name"
                placeholder="Enter product name"
                required>

            <label>Description</label>

            <textarea
                name="description"
                placeholder="Describe the product"
                required></textarea>

            <label>Category</label>

            <select name="category_id" required>

                <option value="">Select Category</option>

                <?php while($category = mysqli_fetch_assoc($categories)) { ?>

                    <option value="<?= $category['id']; ?>">
                        <?= $category['category_name']; ?>
                    </option>

                <?php } ?>

            </select>

            <label>Price</label>

            <input
                type="number"
                step="0.01"
                name="price"
                placeholder="Enter price"
                required>

            <label>Product Image</label>

            <input
                type="file"
                name="image"
                required>

            <button type="submit" name="add_product">
                Add Product
            </button>

        </form>

    </div>

</section>

</body>

</html>