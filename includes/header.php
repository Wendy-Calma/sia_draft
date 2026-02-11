<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="AUF CMS E-Commerce Extension">
    <meta name="author" content="Wendy Calma">

    <title>AUF Shop</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* Remove default body padding and margin */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #FFF6F4;
            font-family: 'Segoe UI', sans-serif;
            padding-top: 0 !important; /* Remove top padding */
        }

        /* Navbar styling */
        .navbar {
            background-color: #EE4D2D;
            padding: 1rem 0; /* Increased padding for taller navbar */
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .navbar-nav .nav-link {
            font-size: 1rem;
            padding: 0.5rem 1rem;
            transition: background-color 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            border-radius: 5px;
        }

        /* Hero section */
        .hero {
            background: linear-gradient(135deg, #EE4D2D, #FF7A59);
            color: white;
            padding: 70px 0;
            border-radius: 12px;
        }

        .hero h1 {
            font-weight: 700;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-5px);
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

        /* Footer */
        footer {
            background-color: #212529;
            color: #ffffff;
            padding: 30px 0;
            margin-top: 60px;
        }

        footer a {
            color: #EE4D2D;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        /* Cart badge */
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -10px;
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.75rem;
            font-weight: bold;
        }
    </style>
</head>
<body>