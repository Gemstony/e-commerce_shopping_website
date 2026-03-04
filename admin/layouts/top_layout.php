<?php
include_once '../config/config.php';
if(empty($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    die;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Product Registration</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

<div class="admin-layout">

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <h2 class="logo">AdminPanel</h2>
        <nav>
            <a href="admin_dashboard.php" class="active">
                <span class="nav-icon">📊</span>
                <span class="nav-text">Dashboard</span>
            </a>
            <a href="manage_products.php">
                <span class="nav-icon">📦</span>
                <span class="nav-text">Manage Products</span>
            </a>
            <a href="post_product.php">
                <span class="nav-icon">➕</span>
                <span class="nav-text">Post Products</span>
            </a>
            <a href="orders.php">
                <span class="nav-icon">🛒</span>
                <span class="nav-text">Orders</span>
            </a>
            <a href="users.php">
                <span class="nav-icon">👥</span>
                <span class="nav-text">Users</span>
            </a>

            <a href="../auth/logout.php" class="logout">
                <span class="nav-icon">🚪</span>
                <span class="nav-text">Logout</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Top Bar -->
        <header class="topbar">
            <div class="admin-user">Admin</div>
            <button class="menu-btn" onclick="toggleSidebar()">☰</button>
        </header>