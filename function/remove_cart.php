<?php
@session_start();
$user_id = $_SESSION['user_id'];
$cart_id = $_REQUEST['id'];

include('database.php');

$sql = "DELETE FROM cart_tb WHERE cart_id = '$cart_id' AND user_id = '$user_id'";
$conn->query($sql);

header('location: ' . $_SERVER['HTTP_REFERER']);
exit;
?>