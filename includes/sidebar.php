<div class="col-lg-4 col-md-5">

    <!-- Blog Search -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h5 class="card-title fw-bold">Blog Search</h5>
            <form action="search.php" method="POST">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search...">
                    <button class="btn btn-primary" type="submit" name="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if(isset($_SESSION['username'])): ?>
    <!-- Logged In User -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h5 class="card-title fw-bold">Welcome Back!</h5>
            <p class="mb-2">User: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
            <?php if(isset($_SESSION['user_role'])): ?>
                <p class="mb-3">Role: <span class="badge bg-primary"><?php echo htmlspecialchars($_SESSION['user_role']); ?></span></p>
            <?php endif; ?>
            <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'Admin'): ?>
                <a href="admin/index.php" class="btn btn-primary w-100 mb-2">
                    <i class="bi bi-speedometer2 me-1"></i>Admin Panel
                </a>
            <?php endif; ?>
            <a href="includes/logout.php" class="btn btn-danger w-100">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
            </a>
        </div>
    </div>
    <?php else: ?>
    <!-- Login Form -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h5 class="card-title fw-bold">Login</h5>
            
            <?php
            // Display error messages
            if (isset($_GET['error'])) {
                if ($_GET['error'] == 'wrong_password') {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>Wrong password!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                          </div>';
                } elseif ($_GET['error'] == 'user_not_found') {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>User not found!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                          </div>';
                } elseif ($_GET['error'] == 'no_data') {
                    echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>Please enter your credentials!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                          </div>';
                }
            }
            
            // Display success message
            if (isset($_GET['login']) && $_GET['login'] == 'success') {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>Login successful!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                      </div>';
            }
            ?>
            
            <form action="/sia_draft/Content-Management-System-PHP-MySQL/includes/login.php" method="POST">
                <div class="mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Enter Username" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
                </div>
                <button class="btn btn-primary w-100 fw-bold" type="submit" name="login">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Login
                </button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Blog Categories -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h5 class="card-title fw-bold">Blog Categories</h5>
            <div class="row">
                <div class="col-lg-12">
                    <ul class="list-unstyled mb-0">
                        <?php
                        $query = "SELECT * FROM categories LIMIT 7";
                        $fetch_data = mysqli_query($connection, $query);
                        while ($Row = mysqli_fetch_assoc($fetch_data)) {
                            $cat_title = $Row['cat_title'];
                            $cat_id = $Row['cat_id'];
                            echo "<li class='mb-2'>
                                    <a href='category.php?category=$cat_id' class='text-decoration-none text-dark d-flex align-items-center'>
                                        <i class='bi bi-tag-fill me-2 text-primary'></i>
                                        <span>$cat_title</span>
                                    </a>
                                  </li>";
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <?php include "widget.php"; ?>

</div>