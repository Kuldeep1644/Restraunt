<?php
include 'db.php';
require 'sendMail.php';

if (isset($_POST['submit'])) {

    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $stmt = $con->prepare("INSERT INTO function_enquiries (name, email, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $phone);
    $stmt->execute();

    // USER CONFIRMATION
    sendMail(
        $email,
        "Function Enquiry Received – Taj Indian",
        "<p>Hello <b>$name</b>,</p>
         <p>We have received your function enquiry.</p>
         <p>Our team will contact you shortly.</p>"
    );

    // ADMIN NOTIFICATION
    sendMail(
        $GLOBALS['config']['admin_email'],
        "New Function Enquiry",
        "<p><b>Name:</b> $name</p>
         <p><b>Email:</b> $email</p>
         <p><b>Phone:</b> $phone</p>"
    );

    header("Location: index.php?enquiry=success");
    exit;
}
