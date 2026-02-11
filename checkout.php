<?php
ob_start();
session_start();
include "includes/db.php";

// THE GATEKEEPER: Check if user session exists
if (!isset($_SESSION['username'])) {
    // If not logged in, send to index or login page with a message
    header("Location: index.php?error=login_required");
    exit();
}

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to checkout.");
}

if (!empty($_SESSION['cart'])) {
    $user_id = $_SESSION['user_id'];
    $total_amount = 0;
    
    $order_query = "INSERT INTO orders (user_id, total_amount, order_date, status) VALUES ($user_id, 0, now(), 'Pending')";
    mysqli_query($connection, $order_query);
    $order_id = mysqli_insert_id($connection);

    foreach ($_SESSION['cart'] as $p_id => $qty) {
        $p_query = "SELECT price FROM products WHERE product_id = $p_id";
        $p_result = mysqli_query($connection, $p_query);
        $p_row = mysqli_fetch_assoc($p_result);
        $price = $p_row['price'];
        $subtotal = $price * $qty;
        $total_amount += $subtotal;

        $item_query = "INSERT INTO order_items (order_id, product_id, quantity, price) ";
        $item_query .= "VALUES ($order_id, $p_id, $qty, $price)";
        mysqli_query($connection, $item_query);
    }

    $update_order = "UPDATE orders SET total_amount = $total_amount WHERE order_id = $order_id";
    mysqli_query($connection, $update_order);

    $_SESSION['cart'] = array();

    header("Location: confirmation.php?order_id=$order_id");
}
?>