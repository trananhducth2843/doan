<?php
session_start();
include("config/db.php");

if (!isset($_GET["id"])) {
    echo "Không tìm thấy sản phẩm!";
    exit;
}

$product_id = intval($_GET["id"]);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    echo "Sản phẩm không tồn tại!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title><?php echo $product["name"]; ?></title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f4f4;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 80%;
        margin: 30px auto;
        padding: 20px;
        background: white;
        border-radius: 10px;
        display: flex;
        gap: 40px;
    }

    .image-box {
        flex: 1;
    }

    .image-box img {
        max-width: 100%;
        border-radius: 10px;
    }

    .details {
        flex: 2;
    }

    h2 {
        color: #ff4081;
    }

    .price {
        font-size: 20px;
        font-weight: bold;
        margin: 10px 0;
    }

    label {
        font-weight: bold;
    }

    select,
    input[type=number] {
        padding: 5px;
        margin: 5px 0;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    button {
        background: #ff4081;
        color: white;
        border: none;
        padding: 10px 15px;
        cursor: pointer;
        border-radius: 5px;
        margin: 5px;
    }

    button:hover {
        background: #e73370;
    }
    </style>
</head>

<body>

    <div class="container">
        <div class="image-box">
            <img src="<?php echo $product["image"]; ?>" alt="<?php echo $product["name"]; ?>">
        </div>

        <!-- Thông tin chi tiết -->
        <div class="details">
            <h2><?php echo $product["name"]; ?></h2>
            <p class="price">Giá: <span id="price"><?php echo number_format($product["price"], 0, ',', '.'); ?></span>
                VNĐ</p>
            <p><strong>Mô tả:</strong> <?php echo $product["description"] ?? "Chưa có mô tả."; ?></p>

            <!-- Form thêm vào giỏ -->
            <form method="POST" action="cart/add_to_cart.php">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                <!-- Chọn size -->
                <label for="size">Chọn size:</label>
                <select name="size" id="size" required>
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                </select><br><br>

                <!-- Chọn số lượng -->
                <label for="quantity">Số lượng:</label>
                <input type="number" id="quantity" name="quantity" value="1" min="1"><br><br>

                <!-- Giá tổng -->
                <p><strong>Tổng tiền:</strong>
                    <span id="total_price"><?php echo number_format($product["price"], 0, ',', '.'); ?></span> VNĐ
                </p>

                <button type="submit">🛒 Thêm vào giỏ</button>
            </form>

            <!-- Form mua ngay -->
            <form method="POST" action="checkout.php">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <input type="hidden" name="size" value="M">
                <input type="hidden" name="quantity" value="1">
                <button type="submit">💳 Mua ngay</button>
            </form>

            <br>
            <a href="index.php"><button type="button">⬅ Quay lại trang chủ</button></a>

        </div>
    </div>

    <script>
    // Cập nhật tổng tiền khi thay đổi số lượng
    let price = <?php echo $product["price"]; ?>;
    let quantityInput = document.getElementById("quantity");
    let totalPrice = document.getElementById("total_price");

    quantityInput.addEventListener("input", function() {
        let qty = parseInt(quantityInput.value);
        if (isNaN(qty) || qty < 1) qty = 1;
        totalPrice.innerText = (price * qty).toLocaleString('vi-VN');
    });

    let sizeSelect = document.getElementById("size");
    let buyNowSize = document.getElementById("buy_now_size");
    let buyNowQty = document.getElementById("buy_now_quantity");

    sizeSelect.addEventListener("change", function() {
        buyNowSize.value = sizeSelect.value;
    });

    quantityInput.addEventListener("input", function() {
        let qty = parseInt(quantityInput.value);
        if (isNaN(qty) || qty < 1) qty = 1;
        totalPrice.innerText = (price * qty).toLocaleString('vi-VN');
        buyNowQty.value = qty;
    });
    </script>

</body>

</html>