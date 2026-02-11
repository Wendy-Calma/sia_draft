<?php
session_start();
session_unset();
session_destroy();
header("Location: ../index.php"); // Adjust this path to your login/home page
exit();
?>