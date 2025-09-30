<?php
session_start();
if (!isset($_SESSION["cart"]) || count($_SESSION["cart"]) == 0) {
    echo "<h2>Giỏ hàng của bạn đang trống!</h2>";
    echo '<a href="../index.php">⬅ Quay lại mua sắm</a>';
    exit();
}
?>
<link rel="stylesheet" href="style.css">
<h2>Giỏ hàng của bạn</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>Ảnh</th>
        <th>Tên sản phẩm</th>
        <th>Size</th>
        <th>Số lượng</th>
        <th>Đơn giá</th>
        <th>Thành tiền</th>
        <th>Xóa</th> <!-- Cột mới -->
    </tr>

    <?php 
    $total = 0;
    foreach ($_SESSION["cart"] as $item): 
        $subtotal = $item["price"] * $item["quantity"];
        $total += $subtotal;
    ?>
    <tr>
        <td>
            <img src="../<?php echo htmlspecialchars($item['image']); ?>" width="80"
                alt="<?php echo htmlspecialchars($item['name']); ?>">
        </td>

        <td><?php echo $item["name"]; ?></td>
        <td><?php echo $item["size"]; ?></td>
        <td><?php echo $item["quantity"]; ?></td>
        <td><?php echo number_format($item["price"], 0, ',', '.'); ?> VNĐ</td>
        <td><?php echo number_format($subtotal, 0, ',', '.'); ?> VNĐ</td>

        <!-- Nút xóa -->
        <td>
            <form method="POST" action="remove_from_cart.php">
                <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                <input type="hidden" name="size" value="<?php echo $item['size']; ?>">
                <button type="submit" style="color:red;">❌ Xóa</button>
            </form>
        </td>

    </tr>
    <?php endforeach; ?>
</table>

<h3>Tổng cộng: <?php echo number_format($total, 0, ',', '.'); ?> VNĐ</h3>
<a href="../index.php">⬅ Tiếp tục mua sắm</a>

<a href="../checkout.php">💳 Thanh toán</a>