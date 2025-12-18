<?php
require 'check_auth.php';
include '../db.php';
include 'navbar.php';
$con->query("UPDATE messages SET is_read=1 WHERE is_read=0");
$res = $con->query("SELECT * FROM messages WHERE deleted_at IS NULL ORDER BY created_at DESC");
?>
<!doctype html>
<html>
<head>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/admin.css">
</head>
<body class="bg-light">
<div class="container">

<div class="search-wrapper mb-3">
<i class="bi bi-search"></i>
<input class="form-control search-input" placeholder="Search..." onkeyup="filter(this.value)">
</div>

<table class="table table-hover bg-white shadow">
<thead class="table-dark">
<tr><th>Email</th><th>Subject</th><th>Message</th><th>Action</th></tr>
</thead>
<tbody id="tbl">
<?php while($m=$res->fetch_assoc()): ?>
<tr>
<td><?= $m['email'] ?></td>
<td><?= $m['subject'] ?></td>
<td><?= $m['message'] ?></td>
<td>
<a class="btn btn-sm btn-success" href="mailto:<?= $m['email'] ?>?subject=Re:<?= urlencode($m['subject']) ?>">Reply</a>
<a class="btn btn-sm btn-danger" href="delete-message.php?id=<?= $m['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<script>
function filter(v){
v=v.toLowerCase();
document.querySelectorAll('#tbl tr').forEach(r=>{
r.style.display=r.innerText.toLowerCase().includes(v)?'':'none';
});
}
</script>
</body>
</html>
