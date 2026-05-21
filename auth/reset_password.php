<?php
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$email = $_SESSION['reset_email'] ?? null;

if (!$email) {
    header("Location: forgot_password.php");
    exit();
}

$error = "";
$success = "";

/* =====================================================
   HANDLE RESET
===================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $otp = trim($_POST['otp']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    /* =====================================================
       VALIDATION
    ===================================================== */

    if (empty($otp) || empty($password) || empty($confirm)) {
        $error = "All fields are required";

    } elseif ($password !== $confirm) {
        $error = "Passwords do not match";

    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters";

    } else {

        /* =====================================================
           VERIFY OTP
        ===================================================== */

        $stmt = $pdo->prepare("
            SELECT * FROM users
            WHERE email = ?
            AND otp_code = ?
            AND otp_expiry >= NOW()
            LIMIT 1
        ");

        $stmt->execute([$email, $otp]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $error = "Invalid or expired OTP";

        } else {

            /* =====================================================
               UPDATE PASSWORD
            ===================================================== */

            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $update = $pdo->prepare("
                UPDATE users
                SET password = ?,
                    otp_code = NULL,
                    otp_expiry = NULL
                WHERE email = ?
            ");

            if ($update->execute([$hashed, $email])) {

                unset($_SESSION['reset_email']);

                $success = "Password reset successfully! Redirecting to login...";

                header("Refresh:2; url=login.php");

            } else {
                $error = "Failed to reset password";
            }
        }
    }
}
?>

<!-- =====================================================
     UI
===================================================== -->
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
    font-family: Arial;
}

.card {
    max-width: 420px;
    margin: 80px auto;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}
</style>

</head>

<body>

<div class="card text-center">

    <h4>Reset Password</h4>

    <p class="text-muted">
        Enter OTP sent to:
        <br>
        <strong><?= htmlspecialchars($email) ?></strong>
    </p>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input type="text"
               name="otp"
               class="form-control mb-2 text-center"
               placeholder="Enter OTP"
               required>

        <input type="password"
               name="password"
               class="form-control mb-2"
               placeholder="New Password"
               required>

        <input type="password"
               name="confirm_password"
               class="form-control mb-3"
               placeholder="Confirm Password"
               required>

        <button class="btn btn-primary w-100">
            Reset Password
        </button>

    </form>

    <hr>

    <a href="login.php">Back to Login</a>

</div>

</body>
</html>