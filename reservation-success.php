<?php
// reservation-success.php
$status = $_GET['status'] ?? 'unknown';
$id = $_GET['id'] ?? '';
?><!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Reservation Status</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style> body { padding-top:70px; font-family: Poppins, sans-serif; } .box{ max-width:680px; margin:60px auto; padding:28px; border-radius:10px; background:#fff; box-shadow:0 10px 30px rgba(0,0,0,0.06);} </style>
</head>
<body>
<?php include 'nav.php'; ?>

<div class="container">
  <div class="box text-center">
    <?php if ($status === 'success'): ?>
      <h2 class="text-success">Reservation confirmed ✅</h2>
      <p class="lead">Thank you! Your reservation reference: <strong><?php echo htmlspecialchars($id); ?></strong></p>
      <a href="index.php" class="btn btn-primary">Back to home</a>
    <?php else: ?>
      <h2 class="text-warning">Reservation submitted</h2>
      <p class="muted">We couldn't confirm the booking automatically. Reference: <strong><?php echo htmlspecialchars($id); ?></strong></p>
      <p>Our staff will contact you shortly to confirm. Sorry for the inconvenience.</p>
      <a href="index.php" class="btn btn-outline-secondary">Back to home</a>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
