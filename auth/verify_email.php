<?php
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$email = $_SESSION['verify_email'] ?? null;

if (!$email) {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

/* ================================
   VERIFY OTP
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $otp = trim($_POST['otp'] ?? '');

    if ($otp === '') {
        $error = "Enter OTP code";
    } else {

        $stmt = $pdo->prepare("
            SELECT id, otp_code, otp_expiry
            FROM users
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $error = "User not found";

        } elseif ((string)$user['otp_code'] !== (string)$otp) {
            $error = "Invalid OTP";

        } elseif (strtotime($user['otp_expiry']) < time()) {
            $error = "OTP expired. Please resend.";

        } else {

            // verify account
            $update = $pdo->prepare("
                UPDATE users
                SET email_verified = 1,
                    otp_code = NULL,
                    otp_expiry = NULL
                WHERE email = ?
            ");

            $update->execute([$email]);

            unset($_SESSION['verify_email']);

            $success = "Email verified successfully! Redirecting...";

            header("refresh:2;url=login.php");
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify Email</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 mt-5">

            <div class="card p-4">

                <h4 class="text-center">Verify Email</h4>

                <p class="text-muted text-center">
                    OTP sent to <b><?= htmlspecialchars($email) ?></b>
                </p>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>

                <form method="POST">

                    <input type="text"
                           name="otp"
                           class="form-control text-center mb-3"
                           placeholder="Enter OTP"
                           maxlength="6"
                           required>

                    <button class="btn btn-primary w-100">
                        Verify
                    </button>

                </form>

                <div class="text-center mt-3">
                    <a href="resend_otp.php">Resend OTP</a>
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>