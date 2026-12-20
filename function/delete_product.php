<?php
@session_start();
$id  = $_REQUEST['id'];

include('database.php');
require_once('config.php');

try {
    $sql = "DELETE FROM order_des_tb WHERE product_id = '$id'";
    mysqli_query($conn, $sql);

    $stmt = $conn->prepare("DELETE FROM product_tb WHERE product_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['delete'] = "";
        header("location: ../admin/inventory.php");
        exit;
    }
} catch (mysqli_sql_exception) {
    $_SESSION['faildelete'] = "";
    header("location: ../admin/inventory.php");
    exit;
}
?>