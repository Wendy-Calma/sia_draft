
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm" style="background-color: #EE4D2D;">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand fw-bold text-white" href="index.php">
            AUF Shop
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarMainContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMainContent">

            <!-- Left Side -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <?php
                $query = "SELECT * FROM categories";
                $fetch_data = mysqli_query($connection, $query);

                while ($row = mysqli_fetch_assoc($fetch_data)) {
                    $cat_title = $row['cat_title'];
                    $cat_id = $row['cat_id'];

                    echo "<li class='nav-item'>
                            <a class='nav-link text-white' href='category.php?category=$cat_id'>
                                $cat_title
                            </a>
                          </li>";
                }
                ?>

                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold" href="products.php">
                        <i class="bi bi-bag-check me-1"></i>Shop Products
                    </a>
            </ul>

            <!-- Right Side -->
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link position-relative me-lg-3" href="cart.php">
                        <i class="bi bi-cart3 fs-5"></i>
                        <span class="d-lg-none">Cart</span>
                        <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?php echo array_sum($_SESSION['cart']); ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>

                <li class="nav-item"><a class="nav-link text-white" href='admin'>Admin</a></li>
                <li class="nav-item"><a class="nav-link text-white" href='registration.php'>Register</a></li>

                <?php
                if (isset($_SESSION['user_role'])) {
                    if (isset($_GET['p_id'])) {
                        $the_post_id = $_GET['p_id'];
                        echo "<li class='nav-item ms-lg-2'><a class='btn btn-outline-warning btn-sm' href='admin/posts.php?source=edit_post&p_id=$the_post_id'>Edit Post</a></li>";
                    }
                }
                ?>
            </ul>
        </div>
    </div>
</nav>
