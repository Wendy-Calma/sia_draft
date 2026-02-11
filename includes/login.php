<?php
include "db.php";
session_start();

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($connection, $_POST['username']);
    $password = mysqli_real_escape_string($connection, $_POST['password']);

    if (empty($username) || empty($password)) {
        header("Location: ../index.php");
        exit();
    }

    $query = "SELECT * FROM users WHERE user_name='$username'";
    $select_user_query = mysqli_query($connection, $query);
    
    if (!$select_user_query) {
        die("Query Failed: " . mysqli_error($connection));
    }

    if (mysqli_num_rows($select_user_query) > 0) {
        $row = mysqli_fetch_assoc($select_user_query);
        
        // Simple password check (since your DB stores plain text passwords)
        if ($password === $row['user_password']) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['username'] = $row['user_name'];
            $_SESSION['firstname'] = $row['user_firstname'];
            $_SESSION['lastname'] = $row['user_lastname'];
            $_SESSION['role'] = $row['user_role']; // This will be 'Admin'
            
            header("Location: ../admin/index.php");
            exit();
        }
    }
    
    header("Location: ../index.php");
    exit();
}
?>