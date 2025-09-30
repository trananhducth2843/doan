<?php
include('../config/db.php'); 

// Lấy id sản phẩm cần sửa
if (isset($_GET['id'])) {
    $id = $_GET['id'];

   
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $product = mysqli_fetch_assoc($result);
}


if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    
    if (!empty($_FILES['image']['name'])) {
        $image = time() . '_' . $_FILES['image']['name'];
        $target = "../uploads/" . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    } else {
        $image = $product['image']; 
    }


    $sql = "UPDATE products SET 
                name='$name', 
                price='$price', 
                description='$description', 
                image='$image' 
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: list_products.php?msg=updated");
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Sửa sản phẩm</title>
    <link rel="stylesheet" href="../style2.css">
</head>

<body>
    <h2>Sửa sản phẩm</h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Tên sản phẩm:</label>
        <input type="text" name="name" value="<?php echo $product['name']; ?>" required><br>

        <label>Giá:</label>
        <input type="number" name="price" value="<?php echo $product['price']; ?>" required><br>

        <label>Mô tả:</label>
        <textarea name="description"><?php echo $product['description']; ?></textarea><br>

        <label>Ảnh hiện tại:</label><br>
        <img src="../uploads/<?php echo $product['image']; ?>" width="100"><br>

        <label>Đổi ảnh mới (nếu có):</label>
        <input type="file" name="image"><br>

        <button type="submit" name="update">Cập nhật</button>
    </form>
</body>

</html>