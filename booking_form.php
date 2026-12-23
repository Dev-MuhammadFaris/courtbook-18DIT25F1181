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


$pageTitle = 'Booking Form';

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

$errors = [];
$old = [];
$preferredCourt = $_COOKIE['preferred_court'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courtId = filter_input(INPUT_POST, 'courtId', FILTER_SANITIZE_SPECIAL_CHARS);
    $bookingDate = filter_input(INPUT_POST, 'bookingDate', FILTER_SANITIZE_SPECIAL_CHARS);
    $startTime = filter_input(INPUT_POST, 'startTime', FILTER_SANITIZE_SPECIAL_CHARS);
    $hours = filter_input(INPUT_POST, 'hours', FILTER_VALIDATE_INT);

    $old = [
        'courtId' => $courtId ?? '',
        'bookingDate' => $bookingDate ?? '',
        'startTime' => $startTime ?? '',
        'hours' => $_POST['hours'] ?? ''
    ];

    // Validate court
    if (!isset($courts[$courtId])) {
        $errors[] = 'Please select a valid court.';
    }

    // Validate date
    $dateObject = DateTime::createFromFormat('Y-m-d', $bookingDate ?? '');

    if (!$dateObject || $dateObject->format('Y-m-d') !== $bookingDate) {
        $errors[] = 'Please enter a valid date.';
    } elseif ($bookingDate < date('Y-m-d')) {
        $errors[] = 'Booking date cannot be in the past.';
    }

    // Validate start time
    if (!preg_match('/^(08|09|1[0-9]|2[01]):[0-5][0-9]$/', $startTime ?? '')) {
        $errors[] = 'Start time must be between 08:00 and 21:59.';
    }

    // Validate hours
    if ($hours === false || $hours < 1 || $hours > 4) {
        $errors[] = 'Booking must be between 1 and 4 hours.';
    }

    // Validate ending time
    if (empty($errors)) {
        $startMinutes = ((int) substr($startTime, 0, 2) * 60)
                      + (int) substr($startTime, 3, 2);

        if ($startMinutes + ($hours * 60) > 22 * 60) {
            $errors[] = 'Booking must end by 22:00.';
        }
    }

    // Save valid booking into session cart
    if (empty($errors)) {

        try {
            $fee = $feeCalculator->calculateBookingFee(
                $courtId,
                $startTime,
                $hours
            );

            $_SESSION['cart'][] = [
                'courtId' => $courtId,
                'courtName' => $courts[$courtId]['name'],
                'bookingDate' => $bookingDate,
                'startTime' => $startTime,
                'hours' => $hours,
                'fee' => $fee
            ];

            // Save preferred court cookie for 30 days
            setcookie('preferred_court', $courtId, [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            header('Location: cart.php');
            exit;

        } catch (\InvalidArgumentException $e) {
            $errors[] = 'Unable to process this booking.';
            error_log(
                date('[Y-m-d H:i:s] ') . $e->getMessage() . PHP_EOL,
                3,
                __DIR__ . '/logs/app.log'
            );
        }
    }

}

$pageTitle = 'Booking Form';
require_once __DIR__ . '/includes/header.php';

?>



<h2 class="mb-4">Court Booking Form</h2>


<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <h5>Please correct the following errors:</h5>

        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>


<form method="POST" action="booking_form.php">

    <div class="mb-3">
        <label class="form-label">Court</label>
        <select name="courtId" class="form-control" required>
            <option value="">Select Court</option>

            <?php foreach ($courts as $id => $court): ?>
                <option value="<?= htmlspecialchars($id) ?>"
    <?= (($old['courtId'] ?? $preferredCourt) === $id) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($court['name']) ?>
                </option>
            <?php endforeach; ?>

        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Booking Date</label>
        <input type="date" name="bookingDate"
               class="form-control" 
               value="<?= htmlspecialchars($old['bookingDate'] ?? '') ?>"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Start Time</label>
        <input type="time" name="startTime"
               class="form-control" 
               value="<?= htmlspecialchars($old['startTime'] ?? '') ?>"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Hours</label>
        <select name="hours" class="form-control" required>
            <option value="">Select Hours</option>
            <option value="1" <?= (($old['hours'] ?? '') == '1') ? 'selected' : '' ?>>1 Hour</option>
            <option value="2" <?= (($old['hours'] ?? '') == '2') ? 'selected' : '' ?>>2 Hours</option>
            <option value="3" <?= (($old['hours'] ?? '') == '3') ? 'selected' : '' ?>>3 Hours</option>
            <option value="4" <?= (($old['hours'] ?? '') == '4') ? 'selected' : '' ?>>4 Hours</option>
        </select>
    </div>

    <button type="submit" name="submit"
            class="btn btn-primary">
        Submit Booking
    </button>

</form>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
