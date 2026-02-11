<?php 
include "includes/db.php"; 
include "includes/header.php"; 
include "includes/navigation.php"; 
?>

<div class="container mt-4">

    <!-- Success Message -->
    <?php if(isset($_GET['status']) && $_GET['status'] == "added"): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Product added to cart successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">

        <?php
        $query = "SELECT * FROM products";
        $result = mysqli_query($connection, $query);

        while ($row = mysqli_fetch_assoc($result)) {

            $product_id = $row['product_id'];
            $product_name = $row['name'];
            $product_desc = $row['description'];
            $product_price = $row['price'];
            $product_quantity = $row['stock_quantity'];

            echo "
            <div class='col-md-4 mb-4'>
                <div class='card h-100 shadow-sm'>
                    <div class='card-body d-flex flex-column'>
                        <h5 class='card-title'>$product_name</h5>
                        <p class='card-text text-muted'>$product_desc</p>
                        <p class='fw-bold text-danger'>₱ $product_price</p>
                        <p class='text-muted'>Stock: $product_quantity</p>

                        <div class='mt-auto'>
                            <a class='btn btn-primary w-100' href='add_to_cart.php?p_id=$product_id'>
                                Add to Cart
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            ";
        }
        ?>

    </div>
</div>

<?php include "includes/footer.php"; ?>
