<?php
// db.php
// Put this file outside webroot if possible for security and include it
// Adjust DB config as needed.

$con = mysqli_connect('localhost', 'root', '', 'tajindian') or die("Error: " . mysqli_error($con));


?>
