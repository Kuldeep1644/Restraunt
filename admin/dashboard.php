<?php
require 'check_auth.php';
include '../db.php';
include 'navbar.php';

$total = $con->query("SELECT COUNT(*) c FROM reservations")->fetch_assoc()['c'];
$today = $con->query("SELECT COUNT(*) c FROM reservations WHERE date=CURDATE()")->fetch_assoc()['c'];
$msgs  = $con->query("SELECT COUNT(*) c FROM messages WHERE deleted_at IS NULL")->fetch_assoc()['c'];
$func  = $con->query("SELECT COUNT(*) c FROM function_enquiries WHERE deleted_at IS NULL")->fetch_assoc()['c'];

$msgData = $con->query("SELECT MONTH(created_at)m,COUNT(*)c FROM messages GROUP BY m")->fetch_all(MYSQLI_ASSOC);
$funcData = $con->query("SELECT MONTH(created_at)m,COUNT(*)c FROM function_enquiries GROUP BY m")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/admin.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<div class="container">
<div class="row g-4">
<?php foreach([
['Total Reservations',$total],
['Today',$today],
['Messages',$msgs],
['Functions',$func]
] as $c): ?>
<div class="col-md-3">
<div class="card admin-card shadow text-center p-4">
<h6><?= $c[0] ?></h6><h2><?= $c[1] ?></h2>
</div>
</div>
<?php endforeach; ?>
</div>

<div class="card shadow mt-4 p-4">
<canvas id="chart"></canvas>
</div>
</div>

<script>
new Chart(document.getElementById('chart'),{
type:'line',
data:{
labels:['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
datasets:[
{label:'Messages',data:<?= json_encode(array_column($msgData,'c')) ?>,borderColor:'#f8b400'},
{label:'Functions',data:<?= json_encode(array_column($funcData,'c')) ?>,borderColor:'#e63946'}
]
}
});
</script>
</body>
</html>
