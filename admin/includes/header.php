<?php
ob_start();
include "../includes/db.php";
session_start();

// Check if user is admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="AUF Shop Admin Panel">
    <meta name="author" content="Wendy Calma">
    <title>AUF Shop - Admin Dashboard</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #FFF6F4;
            font-family: 'Segoe UI', sans-serif;
            overflow-x: hidden;
        }

        /* Admin Navbar */
        .admin-navbar {
            background-color: #EE4D2D;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
        }

        .admin-navbar .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: white !important;
        }

        .admin-navbar .nav-link {
            color: white !important;
            padding: 0.5rem 1rem;
            transition: background-color 0.3s ease;
        }

        .admin-navbar .nav-link:hover {
            background-color: rgba(255,255,255,0.15);
            border-radius: 5px;
        }

        .admin-navbar .dropdown-menu {
            background-color: #D73211;
            border: none;
        }

        .admin-navbar .dropdown-item {
            color: white;
            padding: 0.5rem 1rem;
        }

        .admin-navbar .dropdown-item:hover {
            background-color: rgba(255,255,255,0.2);
        }

        /* Sidebar */
        .admin-sidebar {
            background-color: #ffffff;
            min-height: calc(100vh - 70px);
            padding: 1.5rem 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            position: fixed;
            top: 70px;
            left: 0;
            width: 250px;
            overflow-y: auto;
        }

        .admin-sidebar .nav-link {
            color: #333;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            display: flex;
            align-items: center;
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background-color: #FFF6F4;
            border-left-color: #EE4D2D;
            color: #EE4D2D;
        }

        .admin-sidebar .nav-link i {
            margin-right: 0.75rem;
            width: 20px;
            text-align: center;
        }

        .admin-sidebar .collapse .nav-link {
            padding-left: 3rem;
            font-size: 0.9rem;
        }

        /* Chevron rotation */
        .admin-sidebar .nav-link .bi-chevron-down {
            transition: transform 0.3s ease;
            margin-left: auto;
            margin-right: 0;
        }

        .admin-sidebar .nav-link[aria-expanded="true"] .bi-chevron-down {
            transform: rotate(180deg);
        }

        .admin-sidebar .collapse .nav-link {
            padding-left: 3rem;
            font-size: 0.9rem;
        }

        /* Main Content Area */
        .admin-content {
            margin-left: 250px;
            margin-top: 70px;
            padding: 2rem;
            min-height: calc(100vh - 70px);
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
        }

        .card-header {
            background-color: #EE4D2D;
            color: white;
            font-weight: 600;
            border-radius: 12px 12px 0 0 !important;
            padding: 1rem 1.5rem;
        }

        /* Buttons */
        .btn-primary {
            background-color: #EE4D2D;
            border-color: #EE4D2D;
        }

        .btn-primary:hover {
            background-color: #D73211;
            border-color: #D73211;
        }

        .btn-outline-primary {
            color: #EE4D2D;
            border-color: #EE4D2D;
        }

        .btn-outline-primary:hover {
            background-color: #EE4D2D;
            border-color: #EE4D2D;
            color: white;
        }

        /* Tables */
        .table thead {
            background-color: #EE4D2D;
            color: white;
        }

        .table-hover tbody tr:hover {
            background-color: #FFF6F4;
        }

        /* Stats Cards */
        .stats-card {
            background: linear-gradient(135deg, #EE4D2D, #FF7A59);
            color: white;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }

        .stats-card h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stats-card p {
            margin: 0;
            opacity: 0.9;
            font-size: 1rem;
        }

        .stats-card i {
            font-size: 3rem;
            opacity: 0.3;
        }

        /* Forms */
        .form-control:focus,
        .form-select:focus {
            border-color: #EE4D2D;
            box-shadow: 0 0 0 0.2rem rgba(238, 77, 45, 0.25);
        }

        /* Page Header */
        .page-header {
            background-color: white;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .page-header h1 {
            color: #EE4D2D;
            font-weight: 700;
            margin: 0;
            font-size: 1.75rem;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .admin-sidebar {
                position: relative;
                width: 100%;
                top: 0;
                margin-top: 70px;
            }

            .admin-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>