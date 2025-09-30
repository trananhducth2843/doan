<?php
session_start();
include("config/db.php");

if (!isset($_SESSION["cart"]) || count($_SESSION["cart"]) == 0) {
    echo "<h2>Giỏ hàng trống! Vui lòng quay lại mua sắm.</h2>";
    echo '<a href="index.php">⬅ Quay lại</a>';
    exit;
}

$total_price = 0;
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thanh toán</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f4f4;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 70%;
        margin: 30px auto;
        padding: 20px;
        background: white;
        border-radius: 10px;
    }

    h2 {
        color: #ff4081;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }

    table,
    th,
    td {
        border: 1px solid #ccc;
    }

    th,
    td {
        padding: 10px;
        text-align: center;
    }

    .btn {
        background: #ff4081;
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .btn:hover {
        background: #e73370;
    }
    </style>
</head>

<body>
    <div class="container">
        <h2>Thanh toán</h2>
        <p><strong>Xin chào:</strong> <?php echo $_SESSION["username"] ?? "Khách"; ?></p>

        <table>
            <tr>
                <th>Ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Size</th>
                <th>Số lượng</th>
                <th>Giá</th>
                <th>Thành tiền</th>
            </tr>
            <?php foreach ($_SESSION["cart"] as $item): 
            $subtotal = $item["price"] * $item["quantity"];
            $total_price += $subtotal;
        ?>
            <tr>
                <td><img src="<?php echo htmlspecialchars($item["image"]); ?>" width="80">
                </td>
                <td><?php echo htmlspecialchars($item["name"]); ?></td>
                <td><?php echo htmlspecialchars($item["size"]); ?></td>
                <td><?php echo (int)$item["quantity"]; ?></td>
                <td><?php echo number_format($item["price"], 0, ',', '.'); ?> VNĐ</td>
                <td><?php echo number_format($subtotal, 0, ',', '.'); ?> VNĐ</td>
            </tr>
            <?php endforeach; ?>
        </table>

        <h3>Tổng cộng: <?php echo number_format($total_price, 0, ',', '.'); ?> VNĐ</h3>

        <form method="POST" action="order_success.php">
            <input type="hidden" name="total_price" value="<?php echo $total_price; ?>">
            <button type="submit" class="btn">Xác nhận mua</button>
        </form>

        <br>
        <a href="index.php"><button class="btn">⬅ Tiếp tục mua sắm</button></a>
    </div>
</body>

</html>