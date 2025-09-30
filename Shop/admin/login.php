<?php
session_start();
include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin'] = $row['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Sai mật khẩu!";
        }
    } else {
        $error = "Tài khoản không tồn tại!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đăng nhập Admin</title>
</head>

<body>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Segoe UI", Arial, sans-serif;
    }


    body {
        background: linear-gradient(135deg, #ffb6c1, #ff69b4);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }


    form {
        background: #fff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
        width: 350px;
        text-align: center;
    }


    h2 {
        margin-bottom: 20px;
        color: #ff1493;
    }


    label {
        display: block;
        text-align: left;
        margin-bottom: 5px;
        font-weight: bold;
        color: #333;
    }


    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 8px;
        border: 1px solid #ccc;
        outline: none;
        transition: 0.3s;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
        border-color: #ff1493;
        box-shadow: 0 0 5px rgba(255, 20, 147, 0.6);
    }


    button {
        width: 100%;
        padding: 12px;
        background: #ff1493;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #ff69b4;
    }


    p {
        margin-top: 15px;
        font-size: 14px;
    }

    a {
        color: #ff1493;
        text-decoration: none;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
    }


    h2 {
        margin-bottom: 20px;
        color: #ff1493;
        text-align: center;

    }


    p {
        margin-top: 15px;
        font-size: 14px;
        text-align: center;

    }
    </style>
    <h2>Đăng nhập Admin</h2>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
        <label>Tên đăng nhập:</label><br>
        <input type="text" name="username" required><br><br>
        <label>Mật khẩu:</label><br>
        <input type="password" name="password" required><br><br>
        <button type="submit">Đăng nhập</button>
    </form>
    <p><a href="register.php">Chưa có tài khoản? Đăng ký</a></p>
</body>

</html>