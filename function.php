<?php
// send-message.php
include 'db.php';
?>
<?php
if (isset($_REQUEST['submit'])){
    $name = $_REQUEST['name'];
    $email = $_REQUEST['email'];
    $phone = $_REQUEST['phone'];
    

    $insert = "INSERT INTO function_enquiries (name, email, phone) VALUES ('$name', '$email', '$phone')";
    $run = mysqli_query($con, $insert);

}

?>