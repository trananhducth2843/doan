<?php
session_start();
include("config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_username = trim($_POST["username"]);
    $new_email = trim($_POST["email"]);

    if (!empty($new_username) && !empty($new_email)) {
        $sql = "UPDATE users SET username = ?, email = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $new_username, $new_email, $user_id);

        if ($stmt->execute()) {
            $msg = "Cập nhật thành công!";
        } else {
            $msg = "Lỗi: " . $conn->error;
        }
    } else {
        $msg = "Vui lòng nhập đầy đủ thông tin!";
    }
}

$sql = "SELECT username, email, created_at FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thông tin tài khoản</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f4f4;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 50%;
        margin: 30px auto;
        padding: 20px;
        background: white;
        border-radius: 10px;
    }

    h2 {
        color: #ff4081;
    }

    p,
    label {
        font-size: 16px;
    }

    .btn {
        display: inline-block;
        background: #ff4081;
        color: white;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
        margin-top: 10px;
    }

    .btn:hover {
        background: #e73370;
    }

    input[type="text"],
    input[type="email"] {
        width: 95%;
        padding: 8px;
        margin: 5px 0 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    .msg {
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 5px;
    }

    .success {
        background: #d4edda;
        color: #155724;
    }

    .error {
        background: #f8d7da;
        color: #721c24;
    }
    </style>
</head>

<body>
    <div class="container">
        <h2>Thông tin tài khoản</h2>

        <?php if (!empty($msg)) : ?>
        <div class="msg <?php echo (strpos($msg, 'thành công') !== false) ? 'success' : 'error'; ?>">
            <?php echo $msg; ?>
        </div>
        <?php endif; ?>

        <p><strong>Ngày tạo tài khoản:</strong> <?php echo $user["created_at"]; ?></p>

        <form method="POST">
            <label for="username">Tên người dùng:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user["username"]); ?>">

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user["email"]); ?>">

            <button type="submit" class="btn">💾 Cập nhật</button>
        </form>

        <a href="index.php" class="btn">⬅ Về trang chủ</a>
    </div>
</body>

</html>