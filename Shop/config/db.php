<?php
$host = "localhost";      // Máy chủ MySQL
$user = "root";           // User mặc định của PHPMyAdmin
$pass = "";               // Mặc định XAMPP để trống
$db   = "csdl_shop";        // Tên CSDL bạn đã tạo

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>