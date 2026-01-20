<?php
require_once '../includes/auth.php';
requireAdminLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Admin Panel'; ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-nav">
        <div class="container">
            <div>
                <a href="dashboard.php"><?php echo SITE_NAME; ?> Admin</a>
            </div>
            <div>
                <a href="dashboard.php">Dashboard</a>
                <a href="products.php">Products</a>
                <a href="orders.php">Orders</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>
    <main>