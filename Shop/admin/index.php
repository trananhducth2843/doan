<?php
include("../config/db.php");

// Lấy danh sách sản phẩm
$result = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản trị sản phẩm</title>
    <link rel="stylesheet" href="../style2.css">
</head>

<body>
    <style>
    .admin-container {
        display: flex;
        min-height: 100vh;
    }


    .sidebar {
        width: 220px;
        background: #343a40;
        color: white;
        padding: 20px;
        flex-shrink: 0;
    }

    .sidebar h2 {
        text-align: center;
        margin-bottom: 20px;
        font-size: 20px;
    }

    .sidebar ul {
        list-style: none;
        padding: 0;
    }

    .sidebar ul li {
        margin: 15px 0;
    }

    .sidebar ul li a {
        color: white;
        text-decoration: none;
        padding: 10px 15px;
        display: block;
        border-radius: 5px;
        transition: 0.3s;
    }

    .sidebar ul li a:hover,
    .sidebar ul li a.active {
        background: #007bff;
    }


    .main-content {
        flex: 1;
        padding: 20px;
        background: #f8f9fa;
    }
    </style>
    <div class="admin-container">

        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="dashboard.php">🏠 Dashboard</a></li>
                <li><a href="list_products.php" class="active">📦 Quản lý sản phẩm</a></li>
                <li><a href="../orders.php">🧾 Đơn hàng</a></li>
                <li><a href="users.php">👤 Người dùng</a></li>
                <li><a href="../index.php">⬅️ Quay lại shop</a></li>
                <li><a href="../auth/logout.php">🚪 Đăng xuất</a></li>
            </ul>
        </div>


        <div class="main-content">
            <h1>Trang quản trị sản phẩm</h1>
            <a href="add_product.php" class="add-btn">➕ Thêm sản phẩm mới</a>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Ảnh</th>
                    <th>Mô tả</th>
                    <th>Hành động</th>
                </tr>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= number_format($row['price'], 0, ',', '.') ?> VND</td>
                    <td><img src="../<?= $row['image'] ?>" width="80"></td>
                    <td><?= $row['description'] ?></td>
                    <td>
                        <a href="edit_product.php?id=<?= $row['id'] ?>" class="action-btn edit">✏️ Sửa</a>
                        <a href="delete_product.php?id=<?= $row['id'] ?>" class="action-btn delete"
                            onclick="return confirm('Bạn có chắc muốn xóa?')">🗑️ Xóa</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>

</html>