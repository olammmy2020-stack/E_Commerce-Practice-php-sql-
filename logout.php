<?php
session_start();

$_SESSION['logout'] = "";

header('Location: login.php');
exit;
