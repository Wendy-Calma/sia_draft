<!-- Top Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark admin-navbar">
    <div class="container-fluid px-4">
        
        <!-- Brand -->
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-speedometer2 me-2"></i>AUF Shop Admin
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminTopNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminTopNav">
            <!-- Right Side -->
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-2">
                    <a class="nav-link" href="../index.php">
                        <i class="bi bi-house-door me-1"></i>View Site
                    </a>
                </li>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i>
                        <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Admin'; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="profile.php">
                                <i class="bi bi-person me-2"></i>Profile
                            </a>
                        </li>
                        <li><hr class="dropdown-divider" style="border-color: rgba(255,255,255,0.2);"></li>
                        <li>
                            <a class="dropdown-item" href="../includes/logout.php">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Sidebar Navigation -->
<div class="admin-sidebar">
    <nav class="nav flex-column">
        <a class="nav-link active" href="index.php">
            <i class="bi bi-speedometer2"></i>Dashboard
        </a>

        <!-- Posts Dropdown -->
        <a class="nav-link" data-bs-toggle="collapse" data-bs-target="#postsCollapse" role="button" aria-expanded="false">
            <i class="bi bi-file-text"></i>Posts
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <div class="collapse" id="postsCollapse">
            <a class="nav-link" href="posts.php?source=add_post">
                <i class="bi bi-plus-circle"></i>Add Post
            </a>
            <a class="nav-link" href="posts.php">
                <i class="bi bi-list-ul"></i>View Posts
            </a>
        </div>

        <a class="nav-link" href="categories.php">
            <i class="bi bi-folder"></i>Categories
        </a>

        <a class="nav-link" href="comments.php">
            <i class="bi bi-chat-left-text"></i>Comments
        </a>

        <!-- Users Dropdown -->
        <a class="nav-link" data-bs-toggle="collapse" data-bs-target="#usersCollapse" role="button" aria-expanded="false">
            <i class="bi bi-people"></i>Users
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <div class="collapse" id="usersCollapse">
            <a class="nav-link" href="users.php?source=add_user">
                <i class="bi bi-person-plus"></i>Add User
            </a>
            <a class="nav-link" href="users.php">
                <i class="bi bi-list-ul"></i>View Users
            </a>
        </div>

        <!-- Products Dropdown -->
        <a class="nav-link" data-bs-toggle="collapse" data-bs-target="#productsCollapse" role="button" aria-expanded="false">
            <i class="bi bi-box-seam"></i>Products
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <div class="collapse" id="productsCollapse">
            <a class="nav-link" href="products.php?source=add_product">
                <i class="bi bi-plus-circle"></i>Add Product
            </a>
            <a class="nav-link" href="products.php">
                <i class="bi bi-list-ul"></i>View Products
            </a>
        </div>

        <a class="nav-link" href="orders.php">
            <i class="bi bi-cart-check"></i>Orders
        </a>
        
    </nav>
</div>

<!-- Main Content Wrapper -->
<div id="page-wrapper" class="admin-content">