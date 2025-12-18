<?php
require 'sendMail.php';

$result = sendMail(
    'kuldeeprana8174@gmail.com',
    'Test Email – Taj Indian',
    '<h2>SMTP Working ✅</h2><p>Your email system is working perfectly.</p>'
);

echo $result ? 'MAIL SENT SUCCESSFULLY' : 'MAIL FAILED – check error log';
