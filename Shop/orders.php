<?php
session_start();
include("config/db.php");

// Kiểm tra người dùng đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    echo "<h2>Bạn cần đăng nhập để xem đơn hàng!</h2>";
    echo '<a href="auth/login.php">Đăng nhập</a>';
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy danh sách đơn hàng của user
$sql = "SELECT id, order_date, total FROM orders WHERE user_id = ? ORDER BY order_date DESC";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Lỗi SQL: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<link rel="stylesheet" href="style.css">

<h2>📦 Đơn hàng của bạn</h2>
<?php if ($result->num_rows > 0): ?>
<table border="1" cellpadding="10">
    <tr>
        <th>Mã đơn</th>
        <th>Ngày đặt</th>
        <th>Tổng tiền</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td>#<?php echo $row['id']; ?></td>
        <td><?php echo $row['order_date']; ?></td>
        <td><?php echo number_format($row['total'], 0, ',', '.'); ?> VNĐ</td>
    </tr>
    <?php endwhile; ?>
</table>
<?php else: ?>
<p>Bạn chưa có đơn hàng nào!</p>
<?php endif; ?>
<a href="index.php">⬅ Quay lại mua sắm</a>