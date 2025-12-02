<?php
// send-message.php
include 'db.php';
?>
<?php
if (isset($_REQUEST['submit'])){
    $guests = $_REQUEST['guests'];
    $date = $_REQUEST['date'];
    

    $insert = "INSERT INTO reservations (guests, date) VALUES ('$guests', '$date')";
    $run = mysqli_query($con, $insert);

}

?>