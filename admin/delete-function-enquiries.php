<?php
require 'check_auth.php';
include '../db.php';

if (!isset($_GET['id'])) {
    header("Location: function-enquiries.php");
    exit;
}

$id = (int) $_GET['id'];

/*
 Soft delete: mark deleted_at timestamp
*/
$stmt = $con->prepare(
    "UPDATE function_enquiries 
     SET deleted_at = NOW() 
     WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: function-enquiries.php");
exit;
