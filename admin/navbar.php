<?php
$msgCount = $con->query("SELECT COUNT(*) c FROM messages WHERE is_read=0 AND deleted_at IS NULL")->fetch_assoc()['c'];
$funcCount = $con->query("SELECT COUNT(*) c FROM function_enquiries WHERE is_read=0 AND deleted_at IS NULL")->fetch_assoc()['c'];
?>
<nav class="navbar navbar-dark bg-dark px-4 mb-4">
<span class="navbar-brand fw-bold">Taj Indian – Admin</span>

<div class="d-flex gap-2">
<a href="dashboard.php" class="btn btn-sm btn-outline-light">Dashboard</a>
<a href="reservations.php" class="btn btn-sm btn-outline-light">Reservations</a>

<a href="messages.php" class="btn btn-sm btn-outline-light position-relative">
Messages
<?php if($msgCount): ?><span class="badge bg-danger position-absolute top-0 start-100 translate-middle"><?= $msgCount ?></span><?php endif; ?>
</a>

<a href="function-enquiries.php" class="btn btn-sm btn-outline-light position-relative">
Functions
<?php if($funcCount): ?><span class="badge bg-danger position-absolute top-0 start-100 translate-middle"><?= $funcCount ?></span><?php endif; ?>
</a>

<a href="logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
</div>
</nav>
