<?php
@session_start();

$user_id = $_SESSION['user_id'];
$total = $_SESSION['total'];

$fullname = $_POST['fullname'];
$address = $_POST['address'];
$city = $_POST['city'];
$zipcode = $_POST['zipcode'];
$email = $_POST['email'];
$phone = $_POST['phone'];

$cardholder = $_POST['name'];
$cardnumber = $_POST['cardnumber'];
$expdate = $_POST['exp'];
$cvv = $_POST['cvv'];

include('database.php');

$stmt = $conn->prepare("SELECT * FROM cart_tb, product_tb WHERE cart_tb.product_id = product_tb.product_id AND cart_tb.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$product_id = array();
$cal_qty = array();

while ($cart = $result->fetch_assoc()) {
    if ($cart['cart_qty'] > $cart['product_qty']) {
        $_SESSION['notenough'] = "";

        header('location: ../cart.php');
        exit;
    }

    $product_id[] = $cart['product_id'];
    $cal_qty[] = $cart['product_qty'] - $cart['cart_qty'];
}

$update_qty = array_combine($product_id, $cal_qty);

foreach ($update_qty as $id => $qty) {
    $stmt = $conn->prepare("UPDATE product_tb SET product_qty = ? WHERE product_id = ?");
    $stmt->bind_param("ii", $qty, $id);
    $stmt->execute();
}

$sql_insert_card = "SELECT * FROM card_record WHERE card_no = '$cardnumber'";
$query_insert_card = $conn->query($sql_insert_card);

if ($query_insert_card->num_rows > 0) {
} else {
    $stmt_insert_card = $conn->prepare("INSERT INTO `card_record` (`user_id`, `card_holder`, `card_no`, `exp_date`, `cvv`) VALUES (?, ?, ?, ?, ?)");
    $stmt_insert_card->bind_param("isssi", $user_id, $cardholder, $cardnumber, $expdate, $cvv);
    $stmt_insert_card->execute();
}

$stmt_insert_order = $conn->prepare("INSERT INTO order_tb (order_id, user_id, order_price, status_id) VALUES (NULL, ?, ?, 1)");
$stmt_insert_order->bind_param("id", $user_id, $total);
$stmt_insert_order->execute();

$sql_order = "SELECT * FROM order_tb ORDER BY order_id DESC LIMIT 1";
$query_order = $conn->query($sql_order);
$order = $query_order->fetch_assoc();

$order_id = $order['order_id'];

$sql_product = "SELECT * FROM cart_tb WHERE user_id = '$user_id'";
$query_product = $conn->query($sql_product);

while ($product = $query_product->fetch_assoc()) {
    $product_ids = $product['product_id'];
    $order_qty = $product['cart_qty'];
    $total_qty += $product['cart_qty'];

    $stmt_insert_des = $conn->prepare("INSERT INTO `order_des_tb` (`order_des_id`, `product_id`, `order_qty`, `order_id`) VALUES (NULL, ?, ?, ?)");
    $stmt_insert_des->bind_param("iii", $product_ids, $order_qty, $order_id);
    $stmt_insert_des->execute();
}

$stmt_insert_ship = $conn->prepare("INSERT INTO `shipping_des` (`shipping_id`, `fullname`, `address`, `city`, `zipcode`, `email`, `phone`, `order_id`, `qty`) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?);");
$stmt_insert_ship->bind_param("sssissii", $fullname, $address, $city, $zipcode, $email, $phone, $order_id, $total_qty);
$stmt_insert_ship->execute();

$stmt_insert_nofi = $conn->prepare("INSERT INTO `nofi_tb` (`nofi_id`, `nofi_type`, `status_id`) VALUES (?, 2, 3)");
$stmt_insert_nofi->bind_param("i", $order_id);
$stmt_insert_nofi->execute();

$sql_delete = "DELETE FROM cart_tb WHERE user_id = '$user_id'";
$conn->query($sql_delete);

$_SESSION['payment'] = "";

unset($_SESSION['total']);
header('location: ../completed.php');
exit;
?>