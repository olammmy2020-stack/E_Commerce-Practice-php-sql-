<?php
@session_start();
$username = htmlspecialchars($_POST['username']);
$password = $_POST['password'];

include('database.php');
require_once('config.php');

$stmt_check = $conn->prepare(
    "SELECT * FROM user_tb WHERE BINARY user_name = BINARY ? OR BINARY user_email = BINARY ?"
);
$stmt_check->bind_param("ss", $username, $username);
$stmt_check->execute();

$result_check = $stmt_check->get_result();
if ($result_check->num_rows > 0) {
    $row = $result_check->fetch_assoc();
    if (isset($row['status_id']) && $row['status_id'] == 8) {
        $_SESSION['ban'] = "";
        header("location: ../login.php");
        exit;
    } else {
        if (password_verify($password, $row['user_password'])) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['role_id'] = $row['role_id'];
            $_SESSION['user_name'] = $row['user_name'];

            $_SESSION['success'] = "";

            header("location: " . base . "index.php");
            exit;
        } else {
            $_SESSION['fail'] = "";
            header("location: " . base . "login.php");
            exit;
        }
    }
} else {
    $_SESSION['notfound'] = "";
    header("location: " . base . "login.php");
    exit;
}
?>