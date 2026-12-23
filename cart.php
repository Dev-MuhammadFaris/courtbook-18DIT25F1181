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

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

// Remove booking
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['remove'])) {

    $index = filter_input(INPUT_POST, 'remove', FILTER_VALIDATE_INT);

    if ($index !== false && $index !== null
        && isset($_SESSION['cart'][$index])) {

        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }

    header('Location: cart.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$totalFee = 0;

foreach ($cart as $booking) {
    $totalFee += $booking['fee'];
}

$pageTitle = 'Shopping Cart';

require_once __DIR__ . '/includes/header.php';
?>

<h2 class="mb-4">My Booking Cart</h2>

<?php if (empty($cart)): ?>

    <div class="alert alert-info">
        Your cart is empty.
    </div>

<?php else: ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Court</th>
                <th>Date</th>
                <th>Start Time</th>
                <th>Hours</th>
                <th>Fee</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($cart as $index => $booking): ?>
                <tr>
                    <td><?= htmlspecialchars($booking['courtName']) ?></td>
                    <td><?= htmlspecialchars($booking['bookingDate']) ?></td>
                    <td><?= htmlspecialchars($booking['startTime']) ?></td>
                    <td><?= htmlspecialchars((string) $booking['hours']) ?></td>
                    <td>RM<?= number_format($booking['fee'], 2) ?></td>
                    <td>
                        <form method="POST" action="cart.php">
                            <button type="submit"
                                    name="remove"
                                    value="<?= $index ?>"
                                    class="btn btn-danger btn-sm">
                                Remove
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h4>Total Fee: RM<?= number_format($totalFee, 2) ?></h4>

<?php endif; ?>

<a href="booking_form.php" class="btn btn-primary">
    Add Another Booking
</a>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
