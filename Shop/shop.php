<?php
include("config/db.php");
session_start();

$category = isset($_GET['category']) ? $_GET['category'] : '';

if ($category) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = ?");
    $stmt->bind_param("s", $category);
} else {
    $stmt = $conn->prepare("SELECT * FROM products");
}

$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Shop</title>
    <link rel="stylesheet" href="style.css">
    <style>
    .products-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        padding: 20px;
    }

    .product-card {
        border: 1px solid #ddd;
        border-radius: 12px;
        background: #fff;
        padding: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        text-align: center;
        transition: 0.3s;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    }

    .product-card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        border-radius: 8px;
    }

    .product-card h3 {
        margin: 12px 0 8px;
        font-size: 18px;
        color: #333;
    }

    .product-card p {
        font-size: 16px;
        color: #e91e63;
        font-weight: bold;
    }

    .product-card a,
    .product-card button {
        display: inline-block;
        margin-top: 10px;
        padding: 8px 15px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
    }

    .product-card a {
        background: #03a9f4;
        color: white;
    }

    .product-card button {
        background: #ff4081;
        color: white;
    }

    .product-card a:hover {
        background: #0288d1;
    }

    .product-card button:hover {
        background: #e91e63;
    }

    .menu {
        list-style: none;
        margin: 0;
        padding: 0;
        background-color: #ff69b4;
        display: flex;
        justify-content: center;
    }

    .menu li {
        margin: 0;
    }

    .menu li a {
        display: block;
        padding: 14px 20px;
        text-decoration: none;
        color: white;
        font-weight: bold;
        transition: 0.3s;
    }

    .menu li a:hover {
        background-color: #ff1493;
        border-radius: 5px;
    }
    </style>
</head>

<body>
    <header>
        <h1>Fashion Shop</h1>
        <ul class="menu">
            <li><a href="index.php">🏠 Trang chủ</a></li>
            <li><a href="cart/view_cart.php">🛒 Giỏ hàng</a></li>
            <li><a href="orders.php">📦 Đơn hàng</a></li>
            <li><a href="profile.php">👤 Tài khoản</a></li>
            <li><a href="auth/login.php">🚪 Đăng xuất</a></li>
            <li><a href="admin/login.php">Admin</a></li>
        </ul>

    </header>

    <!-- Danh sách sản phẩm -->
    <section class="products-container">
        <?php while($row = $result->fetch_assoc()): ?>
        <div class="product-card">
            <img src="uploads/<?php echo basename($row['image']); ?>" alt="<?php echo $row['name']; ?>">
            <h3><?php echo $row['name']; ?></h3>
            <p><?php echo number_format($row['price']); ?> VND</p>
            <a href="product_detail.php?id=<?php echo $row['id']; ?>">👀 Xem chi tiết</a>
            <form method="POST" action="cart/add_to_cart.php">
                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                <button type="submit">🛒 Thêm vào giỏ</button>
            </form>
        </div>
        <?php endwhile; ?>
    </section>
    <footer>
        <p>&copy; 2025 Fashion Shop. All rights reserved.</p>
    </footer>
</body>

</html>