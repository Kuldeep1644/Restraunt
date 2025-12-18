<?php
session_start();
include '../db.php';

if (isset($_SESSION['admin_logged_in'])) return;

if (!empty($_COOKIE['admin_remember'])) {
    $stmt = $con->prepare("
      SELECT a.id,a.name,a.role
      FROM admin_remember_tokens t
      JOIN admins a ON a.id=t.admin_id
      WHERE t.token=? AND t.expires_at>NOW()
      LIMIT 1
    ");
    $stmt->bind_param("s", $_COOKIE['admin_remember']);
    $stmt->execute();
    if ($a = $stmt->get_result()->fetch_assoc()) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $a['id'];
        $_SESSION['admin_name'] = $a['name'];
        $_SESSION['admin_role'] = $a['role'];
        return;
    }
}
header("Location: login.php");
exit;
