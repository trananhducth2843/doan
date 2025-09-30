<?php
session_start();
include("../config/db.php"); // file kết nối CSDL

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = intval($_POST["product_id"]);
    $size = $_POST["size"];
    $quantity = intval($_POST["quantity"]);

    // Lấy thông tin sản phẩm từ CSDL
    $sql = "SELECT * FROM products WHERE id = $product_id";
    $result = mysqli_query($conn, $sql);
    $product = mysqli_fetch_assoc($result);

    if ($product) {
        // Tạo item sản phẩm
        $item = [
            "id" => $product["id"],
            "name" => $product["name"],
            "price" => $product["price"],
            "image" => $product["image"],
            "size" => $size,
            "quantity" => $quantity
        ];

        // Nếu giỏ hàng chưa có thì khởi tạo
        if (!isset($_SESSION["cart"])) {
            $_SESSION["cart"] = [];
        }

        $found = false;
        // Kiểm tra xem sản phẩm + size đã có trong giỏ chưa
        foreach ($_SESSION["cart"] as &$cart_item) {
            if ($cart_item["id"] == $item["id"] && $cart_item["size"] == $item["size"]) {
                $cart_item["quantity"] += $item["quantity"]; // tăng số lượng
                $found = true;
                break;
            }
        }
        if (!$found) {
            $_SESSION["cart"][] = $item; // thêm sản phẩm mới
        }

        header("Location: ../cart/view_cart.php"); // chuyển đến trang giỏ hàng
        exit();
    } else {
        echo "Sản phẩm không tồn tại!";
    }
}
?>