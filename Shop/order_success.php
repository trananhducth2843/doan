<?php
session_start();
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đặt hàng thành công</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f8f8f8;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 50%;
        margin: 100px auto;
        background: #fff;
        padding: 40px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    h2 {
        color: #28a745;
        font-size: 28px;
        margin-bottom: 15px;
    }

    p {
        font-size: 18px;
        color: #555;
        margin-bottom: 30px;
    }

    a {
        display: inline-block;
        text-decoration: none;
        background: #ff4081;
        color: #fff;
        padding: 12px 25px;
        border-radius: 8px;
        font-size: 16px;
        transition: 0.3s;
    }

    a:hover {
        background: #e73370;
    }

    .icon {
        font-size: 60px;
        color: #28a745;
        margin-bottom: 20px;
    }
    </style>
</head>

<body>

    <div class="container">
        <div class="icon">✔️</div>
        <h2>Cảm ơn bạn đã mua hàng!</h2>
        <p>Đơn hàng của bạn đã được ghi nhận. Chúng tôi sẽ liên hệ sớm để xác nhận giao hàng.</p>
        <a href="index.php">⬅ Quay lại trang chủ</a>
    </div>

</body>
</