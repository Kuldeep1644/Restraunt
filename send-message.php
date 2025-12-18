<?php
include 'db.php';
require 'sendMail.php';

if (isset($_POST['submit'])) {

    $email   = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Save to DB
    $stmt = $con->prepare("INSERT INTO messages (email, subject, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $subject, $message);
    $stmt->execute();

    // USER MAIL
    sendMail(
        $email,
        "We received your message – Taj Indian",
        "<p>Thank you for contacting <b>Taj Indian Restaurant</b>.</p>
         <p>We will reply shortly.</p>"
    );

    // ADMIN MAIL
    sendMail(
        $GLOBALS['config']['admin_email'],
        "New Contact Message",
        "<p><b>Email:</b> $email</p>
         <p><b>Subject:</b> $subject</p>
         <p><b>Message:</b> $message</p>"
    );

    header("Location: index.php?msg=sent");
    exit;
}
