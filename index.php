<?php
include "includes/db.php";
/* Page Header and navigation */
include "includes/header.php";
include "includes/navigation.php";
?>

<!-- Page Content -->
<div class="container mt-4">
    <div class="row">

        <!-- Blog Entries Column -->
        <div class="col-lg-8 col-md-7 mb-4">

            <?php
            $query = "SELECT * FROM posts WHERE post_status='Published'";
            $fetch_data = mysqli_query($connection, $query);

            if (mysqli_num_rows($fetch_data) == 0) {
                echo "<h1 class='text-center'>No content Found</h1>";
            } else {

                while ($Row = mysqli_fetch_assoc($fetch_data)) {
                    $post_id = $Row['post_id'];
                    $post_title = $Row['post_title'];
                    $post_author = $Row['post_author'];
                    $post_date = $Row['post_date'];
                    $post_image = $Row['post_image'];
                    $post_status = $Row['post_status'];
                    $post_content = substr($Row['post_content'], 0, 270) . "...";
                    ?>
                    
                    <!-- Blog Post Card -->
                    <div class="card mb-4 border-0 shadow-sm">
                        <a href="post.php?p_id=<?php echo $post_id ?>">
                            <img class="card-img-top" src="images/<?php echo $post_image ?>" alt="<?php echo $post_title ?>">
                        </a>
                        <div class="card-body">
                            <h2 class="card-title">
                                <a href="post.php?p_id=<?php echo $post_id ?>" class="text-decoration-none text-dark">
                                    <?php echo $post_title ?>
                                </a>
                            </h2>
                            <p class="text-muted small">
                                by <a href="index.php" class="text-decoration-none"><?php echo $post_author ?></a>
                            </p>
                            <p class="text-muted small">
                                <i class="bi bi-clock"></i> Posted on <?php echo $post_date ?>
                            </p>
                            <p class="card-text"><?php echo $post_content ?></p>
                            <a class="btn btn-primary" href="post.php?p_id=<?php echo $post_id ?>">
                                Read More <i class="bi bi-chevron-right"></i>
                            </a>
                        </div>
                    </div>

                    <?php
                }
            } ?>

        </div>

        <!-- Sidebar Column -->
        <?php include "includes/sidebar.php"; ?>

    </div>
    <!-- /.row -->

</div>
<!-- /.container -->

<?php
/* Page Footer */
include "includes/footer.php";
?>