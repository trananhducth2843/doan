<?php
include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $token = bin2hex(random_bytes(16));
    $expire = date("Y-m-d H:i:s", strtotime("+1 hour"));

    $sql = "UPDATE users SET reset_token=?, reset_expire=? WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $token, $expire, $email);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $success = "✅ Link đặt lại mật khẩu của bạn:<br>
        <a href='reset_password.php?token=$token'>Nhấn vào đây để đặt lại mật khẩu</a>";
    } else {
        $error = "❌ Email không tồn tại trong hệ thống!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quên mật khẩu</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f0f2f5;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .forgot-container {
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
    <div class="forgot-container">
        <h2>Quên mật khẩu</h2>
        <?php 
            if (!empty($error)) echo "<p class='error'>$error</p>"; 
            if (!empty($success)) echo "<p class='success'>$success</p>"; 
        ?>
        <form method="POST">
            <div class="form-group">
                <label for="email">Nhập email đã đăng ký</label>
                <input type="email" name="email" id="email" required>
            </div>
            <button type="submit" class="btn">Gửi link đặt lại mật khẩu</button>
        </form>
        <div class="links">
            <p><a href="login.php">Quay lại đăng nhập</a></p>
        </div>
    </div>
</body>

</html>