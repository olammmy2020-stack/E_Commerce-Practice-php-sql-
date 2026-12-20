<?php
@session_start();

if (!isset($_SESSION['user_id'])) {

    $_SESSION['login'] = "";

    header('location: ../login.php');
    exit;
}

$id = $_REQUEST['id'];
$user_id = $_SESSION['user_id'];

include('database.php');

$sqls = "SELECT * FROM cart_tb WHERE user_id = '$user_id' AND product_id = '$id'";
$querys = $conn->query($sqls);

if ($querys->num_rows == 0) {
    $sql = "INSERT INTO cart_tb (cart_id, user_id, product_id, cart_qty) VALUES (NULL, '$user_id', '$id', 1)";
    $conn->query($sql);
} else {
    $sql = "UPDATE cart_tb SET cart_qty = cart_qty + 1 WHERE user_id = '$user_id' AND product_id = '$id'";
    $conn->query($sql);
}

header('location: ' . $_SERVER['HTTP_REFERER'] . '#product');
exit;
?>