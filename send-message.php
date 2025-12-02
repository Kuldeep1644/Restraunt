<?php
// send-message.php
include 'db.php';
?>
<?php
if (isset($_REQUEST['submit'])){
    $email = $_REQUEST['email'];
    $subject = $_REQUEST['subject'];
    $message = $_REQUEST['message'];

    $insert = "INSERT INTO messages (email, subject, message) VALUES ('$email', '$subject', '$message')";
    $run = mysqli_query($con, $insert);

}

?>