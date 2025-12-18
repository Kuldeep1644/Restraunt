<?php
session_start();
include '../db.php';

$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$remember = isset($_POST['remember']);

$stmt = $con->prepare("
    SELECT id, name, password, role, status 
    FROM admins 
    WHERE email = ? LIMIT 1
");
$stmt->bind_param("s", $email);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();

if (!$admin || $admin['status'] !== 'active') {
    header("Location: login.php?error=invalid");
    exit;
}

if (!password_verify($password, $admin['password'])) {
    header("Location: login.php?error=invalid");
    exit;
}

/* login success */
$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_id']   = $admin['id'];
$_SESSION['admin_name'] = $admin['name'];
$_SESSION['admin_role'] = $admin['role'];

/* update last login */
$con->query("UPDATE admins SET last_login = NOW() WHERE id={$admin['id']}");

/* remember me logic */
if ($remember) {

    $token = bin2hex(random_bytes(32)); // secure token
    $expiry = date('Y-m-d H:i:s', strtotime('+30 days'));

    $stmt = $con->prepare("
        INSERT INTO admin_remember_tokens (admin_id, token, expires_at)
        VALUES (?, ?, ?)
    ");
    $stmt->bind_param("iss", $admin['id'], $token, $expiry);
    $stmt->execute();

    setcookie(
        'admin_remember',
        $token,
        time() + (86400 * 30),
        '/',
        '',
        true,
        true
    );
}

header("Location: dashboard.php");
exit;
