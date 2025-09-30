<?php
include("../config/db.php");
$result = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý người dùng</title>
    <link rel="stylesheet" href="style_admin.css">
</head>

<body>
    <style>
    /* Reset */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    /* Bố cục chung */
    body {
        display: flex;
        background: #f4f6f9;
        color: #333;
    }

    /* Sidebar */
    .sidebar {
        width: 220px;
        height: 100vh;
        background: #2c3e50;
        color: #fff;
        padding-top: 20px;
        position: fixed;
        top: 0;
        left: 0;
    }

    .sidebar h2 {
        text-align: center;
        margin-bottom: 20px;
        font-size: 20px;
        color: #ecf0f1;
    }

    .sidebar ul {
        list-style: none;
        padding: 0;
    }

    .sidebar ul li {
        margin: 15px 0;
    }

    .sidebar ul li a {
        color: #bdc3c7;
        text-decoration: none;
        display: block;
        padding: 10px 15px;
        transition: 0.3s;
        border-left: 4px solid transparent;
    }

    .sidebar ul li a:hover,
    .sidebar ul li a.active {
        background: #34495e;
        color: #fff;
        border-left: 4px solid #1abc9c;
    }

    /* Nội dung chính */
    .main-content {
        margin-left: 220px;
        padding: 20px;
        width: 100%;
    }

    h1,
    h2 {
        margin-bottom: 20px;
        color: #2c3e50;
    }

    /* Bảng */
    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    table th,
    table td {
        padding: 12px 15px;
        text-align: center;
    }

    table th {
        background: #3498db;
        color: #fff;
    }

    table tr:nth-child(even) {
        background: #f9f9f9;
    }

    table tr:hover {
        background: #f1f1f1;
    }
    </style>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="dashboard.php">🏠 Dashboard</a></li>
            <li><a href="index.php">📦 Quản lý sản phẩm</a></li>
            <li><a href="../orders.php">🧾 Đơn hàng</a></li>
            <li><a href="users.php" class="active">👤 Người dùng</a></li>
            <li><a href="../index.php">⬅️ Quay lại shop</a></li>
            <li><a href="logout.php">🚪 Đăng xuất</a></li>
        </ul>
    </div>

    <!-- Nội dung chính -->
    <div class="main-content">
        <h1>Danh sách người dùng</h1>
        <table>
            <tr>
                <th>ID</th>
                <th>Tên đăng nhập</th>
                <th>Email</th>
                <th>Vai trò</th>
                <th>Ngày tạo</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['username'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= isset($row['role']) ? $row['role'] : 'user' ?></td>
                <td><?= $row['created_at'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>

</html>