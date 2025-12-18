<?php
// reservations.php

require 'sendMail.php';

/* =========================
   1️⃣ READ FORM DATA FIRST
========================= */
$guests     = intval($_POST['guests'] ?? 0);
$date       = trim($_POST['date'] ?? '');
$time_slot  = trim($_POST['time'] ?? ''); // FIXED (was time_slot mismatch)
$seating    = trim($_POST['seating'] ?? '');
$first_name = trim($_POST['first_name'] ?? '');
$last_name  = trim($_POST['last_name'] ?? '');
$phone_code = trim($_POST['phone_code'] ?? '');
$phone      = trim($_POST['phone'] ?? '');
$email      = trim($_POST['email'] ?? '');
$notes      = trim($_POST['notes'] ?? '');

/* =========================
   2️⃣ SERVER-SIDE VALIDATION
========================= */
if (
    !$guests ||
    !$date ||
    !$time_slot ||
    !$first_name ||
    !$last_name ||
    !$phone ||
    !$email
) {
    die('Required fields are missing.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Invalid email address.');
}



/* =========================
   3️⃣ DATABASE CONNECTION
========================= */
include 'db.php'; // must define $con (mysqli)

if (!$con) {
    error_log('Database connection failed');
}

/* =========================
   4️⃣ SAVE TO DATABASE
========================= */
$stmt = $con->prepare("
    INSERT INTO reservations 
    (guests, date, time_slot, seating, first_name, last_name, phone, email, notes) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$full_phone = trim($phone_code . ' ' . $phone);

$stmt->bind_param(
    "issssssss",
    $guests,
    $date,
    $time_slot,
    $seating,
    $first_name,
    $last_name,
    $full_phone,
    $email,
    $notes
);

$stmt->execute();
$reservation_id = $stmt->insert_id;
$stmt->close();

/* =========================
   5️⃣ SEND EMAILS (FIXED ✅)
========================= */

// USER CONFIRMATION EMAIL
sendMail(
    $email,
    "Reservation Confirmed – Taj Indian",
    "
    <h3>Reservation Details</h3>
    <p><b>Name:</b> {$first_name} {$last_name}</p>
    <p><b>Date:</b> {$date}</p>
    <p><b>Time:</b> {$time_slot}</p>
    <p><b>Guests:</b> {$guests}</p>
    <p><b>Seating:</b> {$seating}</p>
    <p><b>Reference ID:</b> {$reservation_id}</p>
    <p>We look forward to welcoming you!</p>
    "
);

// ADMIN NOTIFICATION EMAIL
sendMail(
    $GLOBALS['config']['admin_email'],
    "New Reservation Received",
    "
    <h3>New Reservation</h3>
    <p><b>Name:</b> {$first_name} {$last_name}</p>
    <p><b>Email:</b> {$email}</p>
    <p><b>Phone:</b> {$full_phone}</p>
    <p><b>Date:</b> {$date}</p>
    <p><b>Time:</b> {$time_slot}</p>
    <p><b>Guests:</b> {$guests}</p>
    <p><b>Seating:</b> {$seating}</p>
    <p><b>Notes:</b> {$notes}</p>
    <p><b>Reservation ID:</b> {$reservation_id}</p>
    "
);


/* =========================
   6️⃣ REDIRECT TO SUCCESS PAGE
========================= */
header("Location: reservation-success.php?status=success&id={$reservation_id}");
exit;
