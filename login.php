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

$users = require __DIR__ . '/data/users.php';

$errorMessage = '';
$remainingTime = 0;
if (isset($_GET['status']) && $_GET['status'] === 'timeout') {
    $errorMessage = 'Your session has expired due to inactivity. Please login again.';
}

// Check whether the account is locked
if (isset($_SESSION['lockout_until'])) {
    $remainingTime = $_SESSION['lockout_until'] - time();

    if ($remainingTime <= 0) {
        unset($_SESSION['lockout_until']);
        $_SESSION['login_attempts'] = 0;
        $remainingTime = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($remainingTime > 0) {
        $errorMessage = 'Too many failed attempts. Please wait ' . $remainingTime . ' seconds.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $validLogin = false;

        if (isset($users[$username])) {
            $validLogin = password_verify(
                $password,
                $users[$username]['password']
            );
        }

        if ($validLogin) {
            $_SESSION['login_attempts'] = 0;
            unset($_SESSION['lockout_until']);

            session_regenerate_id(true);

            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $username;

            header('Location: index.php');
            exit;
        } else {
            $_SESSION['login_attempts'] =
                ($_SESSION['login_attempts'] ?? 0) + 1;

            if ($_SESSION['login_attempts'] >= 3) {
                $_SESSION['lockout_until'] = time() + 300;
                $remainingTime = 300;

                $errorMessage = 'Too many failed attempts. Please wait 300 seconds.';
            } else {
                $errorMessage = 'Invalid username or password.';
            }
        }
    }
}

$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">
    <h2>Login</h2>

    <?php if ($errorMessage !== ''): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($errorMessage) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password"
                   class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">
            Login
        </button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
