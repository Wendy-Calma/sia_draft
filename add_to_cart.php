<?php 
include "includes/db.php";
session_start();

if (isset($_GET['p_id'])) {

    $product_id = mysqli_real_escape_string($connection, $_GET['p_id']);

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }

    header("Location: products.php?status=added");
    exit();

} else {
    header("Location: products.php");
    exit();
}
?>
