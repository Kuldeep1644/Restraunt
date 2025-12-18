<?php
require 'check_auth.php';
include '../db.php';
include 'navbar.php';

/*
 Show ONLY non-deleted enquiries
*/
$res = $con->query("
    SELECT * FROM function_enquiries 
    WHERE deleted_at IS NULL
    ORDER BY created_at DESC
");
?>
<!doctype html>
<html>
<head>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/admin.css">
</head>

<body class="bg-light">
<div class="container mt-4">

<div class="search-wrapper mb-3">
    <input class="form-control" placeholder="Search by name / email / phone" onkeyup="filter(this.value)">
</div>

<table class="table table-hover bg-white shadow">
<thead class="table-dark">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th width="180">Action</th>
</tr>
</thead>

<tbody id="tbl">
<?php while($m = $res->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($m['name']) ?></td>
    <td><?= htmlspecialchars($m['email']) ?></td>
    <td><?= htmlspecialchars($m['phone']) ?></td>
    <td>
        <a class="btn btn-sm btn-success"
           href="mailto:<?= htmlspecialchars($m['email']) ?>?subject=Re: Function Enquiry">
           Reply
        </a>

        <a class="btn btn-sm btn-danger"
           href="delete-function-enquiries.php?id=<?= (int)$m['id'] ?>"
           onclick="return confirm('Are you sure you want to delete this enquiry?')">
           Delete
        </a>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>

<script>
function filter(value){
    value = value.toLowerCase();
    document.querySelectorAll('#tbl tr').forEach(row=>{
        row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
    });
}
</script>

</body>
</html>
