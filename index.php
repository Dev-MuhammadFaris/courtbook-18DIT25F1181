<?php

/*
 * Full Name: [MUHAMMAD FARIS SYAHMI BIN ADAM MALIK]
 * Student Reg. Number: [18DIT25F1181]
 * Class: [DIT4B]
 * Track & Group: [SOFTWARE - SW4_G1]
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

$pageTitle = 'Court List';

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';


$testFee = 0;
$feeError = '';

try {
    $testFee = $feeCalculator->calculateBookingFee('C01', '16:00', 3);

} catch (\InvalidArgumentException $e) {

    $feeError = 'Maaf, tempahan tidak sah. Sila semak pilihan gelanggang dan tempoh tempahan.';

    error_log(
        date('[Y-m-d H:i:s] ') . $e->getMessage() . PHP_EOL,
        3,
        __DIR__ . '/logs/app.log'
    );
}

?>

<div class="row">
    <?php foreach ($courts as $court): ?>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <?= htmlspecialchars($court['name']) ?>
                    </h5>

                    <p>Type: <?= htmlspecialchars($court['type']) ?></p>

                    <p>Normal Rate: RM<?= number_format($court['normalRate'], 2) ?></p>

                    <p>Peak Rate: RM<?= number_format($court['peakRate'], 2) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if ($feeError !== ''): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($feeError) ?>
    </div>
<?php endif; ?>

<div class="alert alert-success">
    <h5>Booking Fee Test</h5>
    <p>Start Time: 16:00</p>
    <p>Duration: 3 hours</p>
    <p>Total Fee: RM<?= number_format($testFee, 2) ?></p>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
