<nav class="navbar">

    <a href="/cape-market/index.php" class="logo">
        Cape Market
    </a>

    <div class="nav-right">

        <ul class="nav-links">

            <li>
                <a href="/cape-market/products.php">
                    Categories
                </a>
            </li>

            <li>
                <a href="/cape-market/products.php">
                    Deals
                </a>
            </li>

            <li>
                <a href="/cape-market/seller/dashboard.php">
                    Your Sales
                </a>
            </li>

        </ul>

        <div class="auth-links">

            <?php if(isset($_SESSION['user_id'])) { ?>

                <div class="profile-menu">

                    <button class="profile-icon" onclick="toggleProfileMenu()">
                        👤
                    </button>

                    <div class="profile-dropdown" id="profileDropdown">

                        <h3>
                            <?= $_SESSION['full_name']; ?>
                        </h3>

                        <p>
                            Role: <?= $_SESSION['role']; ?>
                        </p>

                        <hr>

                        <a href="/cape-market/profile.php">
                            My Profile
                        </a>

                        <?php if($_SESSION['role'] == 'admin') { ?>

                            <a href="/cape-market/admin/dashboard.php">
                                Admin Dashboard
                            </a>

                        <?php } else { ?>

                            <a href="/cape-market/seller/dashboard.php">
                                User Dashboard
                            </a>

                            <a href="/cape-market/seller/my-products.php">
                                My Listings
                            </a>

                            <a href="/cape-market/seller/add-product.php">
                                Add Product
                            </a>

                        <?php } ?>

                        <a href="/cape-market/cart.php">
                            My Cart
                        </a>

                        <a href="/cape-market/my-orders.php">
                            My Orders
                        </a>

                        <a href="/cape-market/logout.php" class="logout-dropdown">
                            Logout
                        </a>

                    </div>

                </div>

            <?php } else { ?>

                <a href="/cape-market/login.php">
                    Login
                </a>

                <a href="/cape-market/register.php">
                    Register
                </a>

            <?php } ?>

        </div>

    </div>

</nav>

<script>
function toggleProfileMenu()
{
    const dropdown = document.getElementById("profileDropdown");

    if(dropdown)
    {
        dropdown.classList.toggle("active");
    }
}

document.addEventListener("click", function(event)
{
    const profileMenu = document.querySelector(".profile-menu");

    if(profileMenu && !profileMenu.contains(event.target))
    {
        const dropdown = document.getElementById("profileDropdown");

        if(dropdown)
        {
            dropdown.classList.remove("active");
        }
    }
});
</script>