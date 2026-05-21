<?php

date_default_timezone_set('Africa/Dar_es_Salaam');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/mail.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$email = $_SESSION['verify_email'] ?? null;

if (!$email) {
    header("Location: login.php");
    exit();
}

$message = "";
$error = "";

/* =====================================================
   GENERATE SECURE OTP
===================================================== */

$otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

$expiry = date('Y-m-d H:i:s', time() + 300);

/* =====================================================
   UPDATE USER OTP
===================================================== */

$stmt = $pdo->prepare("
    UPDATE users
    SET otp_code = ?,
        otp_expiry = ?
    WHERE email = ?
");

$updated = $stmt->execute([$otp, $expiry, $email]);

if ($updated) {

    /* =====================================================
       SEND EMAIL
    ===================================================== */

    $sent = sendOTPEmail($email, $otp);

    if ($sent) {

        $message = "A new OTP has been sent to your email.";

    } else {

        $error = "OTP generated but email failed to send.";
    }

} else {

    $error = "Failed to update OTP.";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Resend OTP</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body {
    background: #f4f6f9;
    font-family: 'Segoe UI', sans-serif;
}

.card {
    max-width: 420px;
    margin: 100px auto;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

</style>

</head>

<body>

<div class="card text-center">

    <h4>Resend OTP</h4>

    <p class="text-muted">

        Email:

        <strong><?= htmlspecialchars($email) ?></strong>

    </p>

    <?php if ($message): ?>

        <div class="alert alert-success">

            <?= htmlspecialchars($message) ?>

        </div>

    <?php endif; ?>

    <?php if ($error): ?>

        <div class="alert alert-danger">

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>

    <a href="verify_email.php" class="btn btn-primary w-100">

        Go to Verification Page

    </a>

</div>

</body>

</html>