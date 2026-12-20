<?php
@session_start();
$username = $_POST['username'];
$password = $_POST['password'];
$address = $_POST['address'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$dob = $_POST['dob'];
$password_hash = password_hash($password, PASSWORD_DEFAULT);

include('database.php');
require_once('config.php');

// check user && email
$stmt_check = $conn->prepare(
    "SELECT * FROM user_tb WHERE user_name = ? OR user_email = ? OR user_phone = ?"
);
$stmt_check->bind_param("sss", $username, $email, $phone);
$stmt_check->execute();

$result_check = $stmt_check->get_result();
if ($result_check->num_rows > 0) {

    $_SESSION['used'] = "";

    header('location:' . $_SERVER['HTTP_REFERER']);
    exit;
} else {
    $stmt = $conn->prepare(
        "INSERT INTO `user_tb` (`user_id`
            , `user_name`
            , `user_password`
            , `user_firstname`
            , `user_lastname`
            , `user_address`
            , `user_email`
            , `user_phone`
            , `user_dob`
            ) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?)
            ;"
    );
    $stmt->bind_param("ssssssss", $username, $password_hash, $firstname, $lastname, $address, $email, $phone, $dob);
    if ($stmt->execute()) {
        $_SESSION['register'] = "";

        $sql = "SELECT * FROM user_tb ORDER BY user_id DESC LIMIT 1";
        $query = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($query);

        $user_id = $row['user_id'];

        $stmt_insert_nofi = $conn->prepare("INSERT INTO `nofi_tb` (`nofi_id`, `nofi_type`, `status_id`) VALUES (?, 1, 3)");
        $stmt_insert_nofi->bind_param("i", $user_id);
        $stmt_insert_nofi->execute();

        header('location: ../login.php');
        exit;
    } else {
        $_SESSION['failed'] = "";

        header('location:' . $_SERVER['HTTP_REFERER']);
        exit;
    }
}
?>