<?php

include 'includes/session.php';
include 'includes/db.php';

$search = "";
$category = "";
$sort = "";

$sql = "SELECT products.*, categories.category_name
        FROM products
        LEFT JOIN categories
        ON products.category_id = categories.id
        WHERE 1";

if(isset($_GET['search']) && $_GET['search'] != "")
{
    $search = $_GET['search'];

    $sql .= " AND (
        products.product_name LIKE '%$search%'
        OR products.description LIKE '%$search%'
    )";
}

if(isset($_GET['category']) && $_GET['category'] != "")
{
    $category = $_GET['category'];

    $sql .= " AND products.category_id = '$category'";
}

if(isset($_GET['sort']) && $_GET['sort'] != "")
{
    $sort = $_GET['sort'];

    if($sort == "price_low")
    {
        $sql .= " ORDER BY products.price ASC";
    }
    elseif($sort == "price_high")
    {
        $sql .= " ORDER BY products.price DESC";
    }
    elseif($sort == "newest")
    {
        $sql .= " ORDER BY products.id DESC";
    }
    elseif($sort == "oldest")
    {
        $sql .= " ORDER BY products.id ASC";
    }
}
else
{
    $sql .= " ORDER BY products.id DESC";
}

$result = mysqli_query($conn, $sql);

$categories = mysqli_query($conn, "SELECT * FROM categories");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products - Cape Market</title>

    <link rel="stylesheet" href="assets/css/main.css">

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<section class="products-header">

    <div>

        <h1>All Categories</h1>

        <p>
            Search, filter and browse marketplace products.
        </p>

    </div>

    <form method="GET" class="product-filter-form">

        <input
            type="text"
            name="search"
            placeholder="Search products..."
            value="<?= $search; ?>">

        <select name="category">

            <option value="">All Categories</option>

            <?php while($cat = mysqli_fetch_assoc($categories)) { ?>

                <option
                    value="<?= $cat['id']; ?>"
                    <?php if($category == $cat['id']) echo 'selected'; ?>>

                    <?= $cat['category_name']; ?>

                </option>

            <?php } ?>

        </select>

        <select name="sort">

            <option value="">Sort</option>

            <option value="newest" <?php if($sort == "newest") echo 'selected'; ?>>
                Newest
            </option>

            <option value="oldest" <?php if($sort == "oldest") echo 'selected'; ?>>
                Oldest
            </option>

            <option value="price_low" <?php if($sort == "price_low") echo 'selected'; ?>>
                Price Low to High
            </option>

            <option value="price_high" <?php if($sort == "price_high") echo 'selected'; ?>>
                Price High to Low
            </option>

        </select>

        <button type="submit">
            Apply
        </button>

        <a href="products.php" class="clear-filter">
            Clear
        </a>

    </form>

</section>

<section class="products-section">

    <?php if(mysqli_num_rows($result) == 0) { ?>

        <div class="empty-state">

            <h2>No products found</h2>

            <p>Try searching for another product or clearing your filters.</p>

            <a href="products.php" class="btn">
                View All Products
            </a>

        </div>

    <?php } else { ?>

        <div class="product-grid">

            <?php while($product = mysqli_fetch_assoc($result)) { ?>

                <div class="product-card">

                    <img src="uploads/<?= $product['image']; ?>" alt="<?= $product['product_name']; ?>">

                    <div class="product-card-content">

                        <h3><?= $product['product_name']; ?></h3>

                        <p>R<?= $product['price']; ?></p>

                        <span class="category-label">
                            <?= $product['category_name']; ?>
                        </span>

                        <a href="product-details.php?id=<?= $product['id']; ?>" class="product-btn">
                            View Product
                        </a>

                    </div>

                </div>

            <?php } ?>

        </div>

    <?php } ?>

</section>

<?php include 'includes/footer.php'; ?>

</body>

</html>