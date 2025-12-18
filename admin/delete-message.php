<?php
require 'check_auth.php';
include '../db.php';
$id=intval($_GET['id']);
$con->query("UPDATE messages SET deleted_at=NOW() WHERE id=$id");
header("Location: messages.php");
