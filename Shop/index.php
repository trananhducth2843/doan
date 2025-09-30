<?php
session_start();
include("config/db.php");
if (!isset($_SESSION["user_id"])) {
    header("Location: auth/login.php");
    exit;
}


$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Trang chủ - Cửa hàng</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f4f4;
        margin: 0;
        padding: 0;
    }

    header {
        background: #ff4081;
        color: white;
        padding: 15px;
        text-align: center;
    }

    .container {
        width: 90%;
        margin: auto;
        padding: 20px;
    }

    .products {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }

    .product {
        background: white;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .product img {
        max-width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 10px;
    }

    .product h3 {
        margin: 10px 0;
    }

    .product p {
        color: #666;
    }

    .product button {
        background: #ff4081;
        color: white;
        border: none;
        padding: 10px 15px;
        cursor: pointer;
        border-radius: 5px;
        margin-top: 10px;
    }

    .product button:hover {
        background: #e73370;
    }


    .navbar {
        background: #ff4081;
        padding: 12px 0;
        text-align: center;
    }

    .navbar ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .navbar ul li {
        display: inline-block;
        margin: 0 15px;
    }

    .navbar ul li a {
        color: #fff;
        text-decoration: none;
        font-size: 16px;
        font-weight: bold;
        transition: 0.3s;
    }

    .navbar ul li a:hover {
        color: #ffe0ef;
        text-decoration: underline;
    }

    .banner {
        position: relative;
        width: 100%;
        height: 350px;
        overflow: hidden;
        margin-bottom: 30px;
    }

    .banner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(70%);
        border-radius: 10px;
    }

    .banner-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: white;
    }

    .banner-text h2 {
        font-size: 36px;
        margin-bottom: 10px;
    }

    .banner-text p {
        font-size: 18px;
        margin-bottom: 20px;
    }

    .banner-text .btn {
        background: #ff4081;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 5px;
        transition: background 0.3s ease;
    }

    .banner-text .btn:hover {
        background: #e73370;
    }


    .category-nav {
        background-color: #ff4d94;

        padding: 10px 0;
        margin-bottom: 20px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .category-nav ul {
        list-style: none;
        display: flex;
        justify-content: center;
        margin: 0;
        padding: 0;
    }

    .category-nav ul li {
        margin: 0 15px;
    }

    .category-nav ul li a {
        text-decoration: none;
        color: white;
        font-weight: bold;
        font-size: 16px;
        padding: 8px 15px;
        border-radius: 20px;
        transition: background 0.3s, color 0.3s;
    }

    .category-nav ul li a:hover {
        background-color: white;
        color: #ff4d94;
    }

    .footer {
        background-color: #f8bbd0;

        padding: 30px 20px;
        margin-top: 40px;
        font-family: Arial, sans-serif;
        color: #333;
    }

    .footer-container {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        max-width: 1200px;
        margin: auto;
    }

    .footer-container div {
        flex: 1;
        min-width: 250px;
        margin: 10px;
    }

    .footer h3 {
        color: #e91e63;
        margin-bottom: 10px;
    }

    .footer a {
        color: #e91e63;
        text-decoration: none;
        transition: 0.3s;
    }

    .footer a:hover {
        text-decoration: underline;
    }

    .footer-bottom {
        text-align: center;
        padding-top: 15px;
        border-top: 1px solid #ddd;
        margin-top: 20px;
        font-size: 14px;
        color: #555;
    }
    </style>
</head>

<body>

    <header>
        <h1>Xin chào, <?php echo $_SESSION["username"]; ?> 👋</h1>
        <link rel="stylesheet" href="style2.css">

    </header>
    <!-- Thanh menu -->
    <nav class="navbar">
        <ul>
            <li><a href="index.php">🏠 Trang chủ</a></li>
            <li><a href="cart/view_cart.php">🛒 Giỏ hàng</a></li>
            <li><a href="orders.php">📦 Đơn hàng</a></li>
            <li><a href="profile.php">👤 Tài khoản</a></li>
            <li><a href="auth/login.php">🚪 Đăng xuất</a></li>
            <li><a href="admin/login.php">Admin</a></li>
        </ul>
    </nav>
    <!-- Banner -->
    <div class="banner">
        <img src="uploads/banner.jpg" alt="Banner khuyến mãi">
        <div class="banner-text">
            <h2>Chào mừng đến với Fashion Shop!</h2>
            <p>Mua sắm thỏa thích với nhiều ưu đãi hấp dẫn 🎉</p>
            <a href="shop.php" class="btn">Mua ngay</a>
        </div>
    </div>
    <!-- Thanh menu danh mục -->
    <nav class="category-nav">
        <ul>
            <li><a href="shop.php">Tất cả</a></li>
            <li><a href="shop.php?category=men">Quần áo Nam</a></li>
            <li><a href="shop.php?category=women">Quần áo Nữ</a></li>
            <li><a href="shop.php?category=kids">Quần áo Trẻ em</a></li>
            <li><a href="shop.php?category=new">Mới nhất</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2>Sản phẩm mới nhất</h2>
        <div class="products">
            <?php while($row = $result->fetch_assoc()): ?>
            <div class="product">
                <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                <h3><?php echo $row['name']; ?></h3>
                <p>Giá: <?php echo number_format($row['price'], 0, ',', '.'); ?> VNĐ</p>

                <!-- Nút xem chi tiết -->
                <a href="product_detail.php?id=<?php echo $row['id']; ?>">
                    <button>Xem chi tiết</button>
                </a>

                <!-- Nút thêm giỏ hàng -->
                <form method="POST" action="cart/add_to_cart.php">
                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                    <button type="submit">🛒 Thêm vào giỏ</button>
                </form>
            </div>
            <?php endwhile; ?>
        </div>

    </div>
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-about">
                <h3>Fashion Shop</h3>
                <p>Shop thời trang nữ với phong cách hiện đại, trẻ trung và cá tính.</p>
            </div>

            <div class="footer-contact">
                <h3>Liên hệ</h3>
                <p>📍 Địa chỉ: 123 Đường ABC, Quận XYZ, Hà Nội</p>
                <p>📞 Điện thoại: 0123 456 789</p>
                <p>✉️ Email: fashionshop@gmail.com</p>
            </div>

            <div class="footer-social">
                <h3>Kết nối</h3>
                <a href="#">Facebook</a> |
                <a href="#">Instagram</a> |
                <a href="#">TikTok</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Fashion Shop. All rights reserved.</p>
        </div>
    </footer>

    <script>
    const currentLocation = window.location.href;
    const menuItems = document.querySelectorAll(".menu a");

    menuItems.forEach(item => {
        if (item.href === currentLocation) {
            item.classList.add("active");
        }
    });
    </script>

</body>

</html>