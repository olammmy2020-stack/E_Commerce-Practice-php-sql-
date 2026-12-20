<?php
@session_start();

$name = $_POST['name'];
$product_img = $_FILES['product_img'];
$qty = $_POST['qty'];
$price = $_POST['price'];
$des = $_POST['des'];
$cate = $_POST['cate'];
$color = $_POST['color'];
$date = $_POST['date'];

include('database.php');

$type = mime_content_type($product_img['tmp_name']);
$ext = [
    'image/png' => 'png',
    'image/jpeg' => 'jpg',
    'image/webp' => 'webp'
];

if (isset($ext[$type]) && $product_img['size'] <= 10 * 1024 * 1024) {
    $img = bin2hex(random_bytes(8)) . "." . $ext[$type];
    if (move_uploaded_file($product_img['tmp_name'], 'upload/' . $img)) {
        $stmt = $conn->prepare("INSERT INTO `product_tb` (`product_id`
                        , `product_name`
                        , `product_price`
                        , `product_qty`
                        , `product_img`
                        , `cate_id`
                        , `product_des`
                        , `color`
                        , `schedule_at`) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("sdisisss", $name, $price, $qty, $img, $cate, $des, $color, $date);
        $stmt->execute();

        $_SESSION['success'] = "Product inserted!";

        header("Location: ../admin/inventory.php");
        exit;
    }
}
$_SESSION['error'] = "ไม่สามารถเพิ่มสินค้าได้ กรุณาตรวจสอบไฟล์รูปภาพ";
header("Location: ../product.php#product");
exit;
?>