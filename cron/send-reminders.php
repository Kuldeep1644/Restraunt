<?php
require '../db.php';
require '../sendMail.php';

/*
 We calculate the difference in MINUTES between NOW()
 and the reservation datetime.
 Reminder should be sent when remaining time is between 1 and 2 minutes.
*/

$q = "
SELECT * FROM reservations
WHERE reminder_sent = 0
AND TIMESTAMPDIFF(
    MINUTE,
    NOW(),
    CONCAT(date, ' ', time_slot)
) BETWEEN 1 AND 2
";

$res = $con->query($q);

if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {

        // Send reminder email
        sendMail(
            $row['email'],
            "⏰ Reminder: Your Reservation is in 2 Minutes!",
            "
            <h3>Reservation Reminder</h3>
            <p><b>Name:</b> {$row['first_name']} {$row['last_name']}</p>
            <p><b>Date:</b> {$row['date']}</p>
            <p><b>Time:</b> {$row['time_slot']}</p>
            <p>We are ready to welcome you. See you shortly! 🍽️</p>
            "
        );

        // Mark reminder as sent
        $con->query(
            "UPDATE reservations 
             SET reminder_sent = 1 
             WHERE id = " . (int)$row['id']
        );
    }
}
