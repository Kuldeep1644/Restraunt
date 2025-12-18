<?php
session_start();
if (isset($_SESSION['admin_logged_in'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
<title>Admin Login – Taj Indian</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:linear-gradient(120deg,#e63946,#f8b400);height:100vh;}
.card{border-radius:12px;}
</style>
</head>
<body class="d-flex align-items-center justify-content-center">

<div class="card shadow p-4" style="width:380px;">
<h4 class="text-center mb-3">Admin Login</h4>

<form method="post" action="auth.php">
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>

  <div class="mb-3">
    <label>Password</label>
    <input type="password" name="password" class="form-control" required>
  </div>

  <div class="form-check mb-3">
    <input type="checkbox" name="remember" class="form-check-input" id="remember">
    <label class="form-check-label" for="remember">
        Remember me
    </label>
  </div>

  <button class="btn btn-danger w-100">Login</button>
</form>

</div>

</body>
</html>
