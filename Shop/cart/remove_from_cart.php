<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $product_id = $_POST["product_id"];
    $size = $_POST["size"];

    if (isset($_SESSION["cart"])) {
        foreach ($_SESSION["cart"] as $index => $item) {
            if ($item["id"] == $product_id && $item["size"] == $size) {
                unset($_SESSION["cart"][$index]); // xóa sản phẩm
                break;
            }
        }
        // Sắp xếp lại mảng sau khi xóa
        $_SESSION["cart"] = array_values($_SESSION["cart"]);
    }
}

header("Location: view_cart.php");
exit();