<?php
session_start();
include '../db.php';

if (!empty($_COOKIE['admin_remember'])) {
    $token = $_COOKIE['admin_remember'];
    $stmt = $con->prepare("DELETE FROM admin_remember_tokens WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();

    setcookie('admin_remember', '', time() - 3600, '/');
}

session_destroy();
header("Location: login.php");
exit;
