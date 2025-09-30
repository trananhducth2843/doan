<?php
include("../config/db.php");

if (isset($_GET["token"])) {
    $token = $_GET["token"];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $new_pass = password_hash($_POST["password"], PASSWORD_DEFAULT);

        $sql = "UPDATE users 
                SET password=?, reset_token=NULL, reset_expire=NULL 
                WHERE reset_token=? AND reset_expire > NOW()";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $new_pass, $token);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $success = "✅ Đặt lại mật khẩu thành công! <a href='login.php'>Đăng nhập ngay</a>";
        } else {
            $error = "❌ Token không hợp lệ hoặc đã hết hạn!";
        }
    }
} else {
    $error = "❌ Token không tồn tại!";
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đặt lại mật khẩu</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f0f2f5;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .reset-container {
        background: #fff;
        padding: 25px 30px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        width: 380px;
        text-align: center;
    }

    h2 {
        margin-bottom: 20px;
        color: #333;
    }

    .form-group {
        margin-bottom: 15px;
        text-align: left;
    }

    .form-group label {
        display: block;
        margin-bottom: 6px;
        color: #555;
        font-size: 14px;
    }

    .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
    }

    .btn {
        display: inline-block;
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 8px;
        background: #ff4d6d;
        color: #fff;
        font-size: 15px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn:hover {
        background: #e63e5a;
    }

    .links {
        margin-top: 15px;
        font-size: 14px;
    }

    .links a {
        color: #ff4d6d;
        text-decoration: none;
        margin: 0 5px;
    }

    .links a:hover {
        text-decoration: underline;
    }

    .error {
        color: red;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .success {
        color: green;
        margin-bottom: 10px;
        font-size: 14px;
    }
    </style>
</head>

<body>
    <div class="reset-container">
        <h2>Đặt lại mật khẩu</h2>
        <?php 
            if (!empty($error)) echo "<p class='error'>$error</p>"; 
            if (!empty($success)) echo "<p class='success'>$success</p>"; 
        ?>

        <?php if (empty($success) && empty($error) || (!empty($token) && empty($success))) : ?>
        <form method="POST">
            <div class="form-group">
                <label for="password">Mật khẩu mới</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button type="submit" class="btn">Đặt lại mật khẩu</button>
        </form>
        <?php endif; ?>

        <div class="links">
            <p><a href="login.php">Quay lại đăng nhập</a></p>
        </div>
    </div>
</body>

</html>