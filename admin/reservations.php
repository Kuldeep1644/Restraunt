<?php
require 'check_auth.php';
include '../db.php';
include 'navbar.php';

$res = $con->query("SELECT * FROM reservations ORDER BY date DESC");
?>
<!doctype html>
<html>
<head>
<title>Reservations</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/admin.css">
</head>
<body class="bg-light">

<div class="container">

<div class="search-wrapper mb-3">
  <i class="bi bi-search"></i>
  <input type="text" class="form-control search-input" placeholder="Search reservations..." onkeyup="filterTable(this.value)">
</div>

<table class="table table-hover bg-white shadow">
<thead class="table-dark">
<tr>
<th>Name</th><th>Date</th><th>Time</th><th>Guests</th><th>Phone</th><th>Email</th>
</tr>
</thead>
<tbody id="dataTable">
<?php while($r=$res->fetch_assoc()): ?>
<tr>
<td><?= $r['first_name'].' '.$r['last_name'] ?></td>
<td><?= $r['date'] ?></td>
<td><?= $r['time_slot'] ?></td>
<td><?= $r['guests'] ?></td>
<td><?= $r['phone'] ?></td>
<td><?= $r['email'] ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>

<script>
function filterTable(val){
 val=val.toLowerCase();
 document.querySelectorAll("#dataTable tr").forEach(tr=>{
   tr.style.display = tr.innerText.toLowerCase().includes(val) ? "" : "none";
 });
}
</script>
</body>
</html>
