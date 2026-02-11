<?php
session_start();
include "includes/db.php";

// Initialize cart if not exists
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Handle AJAX requests
if(isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    header('Content-Type: application/json');
    
    if (isset($_POST['action']) && isset($_POST['product_id'])) {
        $product_id = mysqli_real_escape_string($connection, $_POST['product_id']);
        $action = $_POST['action'];
        
        switch($action) {
            case 'add':
                if (isset($_SESSION['cart'][$product_id])) {
                    $_SESSION['cart'][$product_id]++;
                } else {
                    $_SESSION['cart'][$product_id] = 1;
                }
                break;
                
            case 'remove':
                if (isset($_SESSION['cart'][$product_id])) {
                    $_SESSION['cart'][$product_id]--;
                    if ($_SESSION['cart'][$product_id] < 1 ) {
                        unset($_SESSION['cart'][$product_id]);
                    }
                }
                break;
                
            case 'delete':
                unset($_SESSION['cart'][$product_id]);
                break;
        }
        
        // Return updated cart data
        $total = 0;
        $cart_html = '';
        
        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $id => $quantity) {
                $id = mysqli_real_escape_string($connection, $id);
                $query = "SELECT * FROM products WHERE product_id = '{$id}'";
                $result = mysqli_query($connection, $query);
                
                if ($result && mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
                    $name = htmlspecialchars($row['name']);
                    $price = floatval($row['price']);
                    $subtotal = $price * $quantity;
                    $total += $subtotal;
                    
                    $cart_html .= "<tr>";
                    $cart_html .= "<td>{$name}</td>";
                    $cart_html .= "<td>PHP " . number_format($price, 2) . "</td>";
                    $cart_html .= "<td>{$quantity}</td>";
                    $cart_html .= "<td>PHP " . number_format($subtotal, 2) . "</td>";
                    $cart_html .= "<td>
                            <button class='btn btn-success btn-xs cart-action' data-action='add' data-id='{$id}'>+</button>
                            <button class='btn btn-warning btn-xs cart-action' data-action='remove' data-id='{$id}'>-</button>
                            <button class='btn btn-danger btn-xs cart-action' data-action='delete' data-id='{$id}'>Delete</button>
                          </td>";
                    $cart_html .= "</tr>";
                }
            }
        } else {
            $cart_html = "<tr><td colspan='5' class='text-center'>Your cart is empty</td></tr>";
        }
        
        echo json_encode([
            'success' => true,
            'cart_html' => $cart_html,
            'total' => number_format($total, 2),
            'cart_empty' => empty($_SESSION['cart'])
        ]);
        exit();
    }
}

include "includes/header.php";
include "includes/navigation.php";
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2>Your Shopping Cart</h2>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="cart-items">
                    <?php
                    $total_amount = 0;
                    if (!empty($_SESSION['cart'])) {
                        foreach ($_SESSION['cart'] as $id => $quantity) {
                            $id = mysqli_real_escape_string($connection, $id);
                            $query = "SELECT * FROM products WHERE product_id = '{$id}'";
                            $result = mysqli_query($connection, $query);
                            
                            if ($result && mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result);
                                $name = htmlspecialchars($row['name']);
                                $price = floatval($row['price']);
                                $subtotal = $price * $quantity;
                                $total_amount += $subtotal;

                                echo "<tr>";
                                echo "<td>{$name}</td>";
                                echo "<td>PHP " . number_format($price, 2) . "</td>";
                                echo "<td>{$quantity}</td>";
                                echo "<td>PHP " . number_format($subtotal, 2) . "</td>";
                                echo "<td>
                                        <button class='btn btn-success btn-xs cart-action' data-action='add' data-id='{$id}'>+</button>
                                        <button class='btn btn-warning btn-xs cart-action' data-action='remove' data-id='{$id}'>-</button>
                                        <button class='btn btn-danger btn-xs cart-action' data-action='delete' data-id='{$id}'>Delete</button>
                                      </td>";
                                echo "</tr>";
                            }
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center'>Your cart is empty</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            
            <div class="pull-right">
                <h4>Total: PHP <span id="cart-total"><?php echo number_format($total_amount, 2); ?></span></h4>
                <div id="checkout-buttons">
                    <?php if ($total_amount > 0): ?>
                        <a href="checkout.php" class="btn btn-primary btn-lg">Proceed to Checkout</a>
                        <a href="products.php" class="btn btn-default">Continue Shopping</a>
                    <?php else: ?>
                        <a href="products.php" class="btn btn-primary">Start Shopping</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Handle all cart actions
    $(document).on('click', '.cart-action', function(e) {
        e.preventDefault();
        
        var action = $(this).data('action');
        var product_id = $(this).data('id');
        
        // Show confirmation for delete
        if (action === 'delete') {
            if (!confirm('Remove this item from cart?')) {
                return;
            }
        }
        
        // Send AJAX request
        $.ajax({
            url: 'cart.php',
            type: 'POST',
            data: {
                action: action,
                product_id: product_id
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Update cart items
                    $('#cart-items').html(response.cart_html);
                    
                    // Update total
                    $('#cart-total').text(response.total);
                    
                    // Update checkout buttons
                    if (response.cart_empty) {
                        $('#checkout-buttons').html('<a href="index.php" class="btn btn-primary">Start Shopping</a>');
                    } else {
                        $('#checkout-buttons').html('<a href="checkout.php" class="btn btn-primary btn-lg">Proceed to Checkout</a> <a href="index.php" class="btn btn-default">Continue Shopping</a>');
                    }
                }
            },
            error: function() {
                alert('An error occurred. Please try again.');
            }
        });
    });
});
</script>

<?php include "includes/footer.php"; ?>