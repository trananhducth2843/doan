<?php
session_start();
include("../config/db.php");

// Đếm số sản phẩm
$result_products = $conn->query("SELECT COUNT(*) AS total_products FROM products");
$total_products = $result_products->fetch_assoc()["total_products"];

// Đếm số đơn hàng
$result_orders = $conn->query("SELECT COUNT(*) AS total_orders FROM orders");
$total_orders = $result_orders->fetch_assoc()["total_orders"];

// Đếm số người dùng
$result_users = $conn->query("SELECT COUNT(*) AS total_users FROM users");
$total_users = $result_users->fetch_assoc()["total_users"];
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style_admin.css">
</head>

<body>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background: #f4f6f9;
        color: #333;
    }


    .topbar {
        background: #2c3e50;
        color: #fff;
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .topbar h1 {
        font-size: 22px;
        margin: 0;
    }

    .navbar {
        background: #34495e;
        display: flex;
        padding: 0;
        list-style: none;
    }

    .navbar li {
        flex: 1;
    }

    .navbar li a {
        display: block;
        padding: 14px 20px;
        color: #ecf0f1;
        text-decoration: none;
        text-align: center;
        transition: 0.3s;
    }

    .navbar li a:hover {
        background: #1abc9c;
        color: #fff;
    }

    .navbar li a.active {
        background: #16a085;
        color: #fff;
    }


    .main-content {
        padding: 20px;
    }
    </style>

    <div class="topbar">
        <h1>Fashion Shop - Admin Panel</h1>
        <div>Xin chào, <b><?= $_SESSION["username"] ?? "Admin" ?></b> 👋</div>
    </div>


    <ul class="navbar">
        <li><a href="dashboard.php" class="active">🏠 Dashboard</a></li>
        <li><a href="index.php">📦 Quản lý sản phẩm</a></li>
        <li><a href="../orders.php">🧾 Đơn hàng</a></li>
        <li><a href="users.php">👤 Người dùng</a></li>
        <li><a href="../index.php">⬅️ Quay lại shop</a></li>
        <li><a href="../auth/login.php">🚪 Đăng xuất</a></li>
    </ul>


    <div class="main-content">
        <h1>Dashboard</h1>
        <div class="stats-container">
            <div class="stat-box products">
                <h2><?= $total_products ?></h2>
                <p>Sản phẩm</p>
            </div>
            <div class="stat-box orders">
                <h2><?= $total_orders ?></h2>
                <p>Đơn hàng</p>
            </div>
            <div class="stat-box users">
                <h2><?= $total_users ?></h2>
                <p>Người dùng</p>
            </div>
        </div>
    </div>

</body>

</html>