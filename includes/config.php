
<?php


session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
 * Full Name: [MUHAMMAD FARIS SYAHMI BIN ADAM MALIK]
 * Student Reg. Number: 18DIT25F1181]
 * Class: [SW4_G1]
 * Track & Group: [SOFTWARE - SW4_G1]
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

// Load court data
$courts = require __DIR__ . '/../data/courts.php';

// Load FeeCalculator class
require_once __DIR__ . '/../src/Booking/FeeCalculator.php';

// Create calculator object
$feeCalculator = new \App\Booking\FeeCalculator($courts);
