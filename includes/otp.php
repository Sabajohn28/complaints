<?php
// auth/otp.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/mail.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =========================================
   CHECK EMAIL SESSION
========================================= */

if (!isset($_SESSION['verify_email'])) {

    header("Location: register.php");
    exit();

}

$email = $_SESSION['verify_email'];

$error = '';
$success = '';

/* =========================================
   GET USER
========================================= */

$stmt = $pdo->prepare("
    SELECT *
    FROM users
    WHERE email = ?
    LIMIT 1
");

$stmt->execute([$email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

/* =========================================
   INVALID USER
========================================= */

if (!$user) {

    session_destroy();

    header("Location: register.php");
    exit();

}

/* =========================================
   ALREADY VERIFIED
========================================= */

if ($user['email_verified'] == 1) {

    unset($_SESSION['verify_email']);

    header("Location: login.php");
    exit();

}

/* =========================================
   VERIFY OTP
========================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $otp = trim($_POST['otp']);

    /* =========================================
       VALIDATION
    ========================================= */

    if (empty($otp)) {

        $error = "Please enter OTP code.";

    }

    elseif ($otp != $user['verification_code']) {

        $error = "Invalid OTP code.";

    }

    elseif (
        empty($user['otp_expiry']) ||
        strtotime($user['otp_expiry']) < time()
    ) {

        $error = "
            OTP expired.
            Please resend another OTP.
        ";

    }

    else {

        /* =========================================
           VERIFY ACCOUNT
        ========================================= */

        $stmt = $pdo->prepare("
            UPDATE users
            SET
                email_verified = 1,
                is_verified = 1,
                verification_code = NULL,
                otp_expires_at = NULL
            WHERE id = ?
        ");

        $verified = $stmt->execute([
            $user['id']
        ]);

        if ($verified) {

            $success = "
                Email verified successfully.
                You can now login.
            ";

            unset($_SESSION['verify_email']);

        } else {

            $error = "
                Verification failed.
            ";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>OTP Verification</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>

body{
    background:#f4f6fb;
    font-family:'Segoe UI', sans-serif;
}

.card{
    border:none;
    border-radius:18px;
    overflow:hidden;
}

.card-header{
    background:#0d1b4c;
}

.logo{
    width:90px;
}

.otp-box{
    text-align:center;
    font-size:28px;
    letter-spacing:5px;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

    <div class="row justify-content-center align-items-center min-vh-100">

        <div class="col-lg-5 col-md-7">

            <div class="card shadow-lg">

                <!-- HEADER -->
                <div class="card-header text-center text-white py-4">

                    <img
                        src="../assets/images/must-logo.png"
                        class="logo mb-3"
                        alt="MUST Logo"
                    >

                    <h3>
                        OTP Verification
                    </h3>

                    <small>
                        MUST Complaint System
                    </small>

                </div>

                <!-- BODY -->
                <div class="card-body p-4">

                    <div class="text-center mb-4">

                        <i
                            class="fas fa-envelope-open-text fa-3x text-primary mb-3"
                        ></i>

                        <p>

                            Enter the OTP sent to:

                            <br>

                            <strong>
                                <?php echo htmlspecialchars($email); ?>
                            </strong>

                        </p>

                    </div>

                    <!-- ERROR -->
                    <?php if($error): ?>

                        <div class="alert alert-danger">
                            <?php echo nl2br($error); ?>
                        </div>

                    <?php endif; ?>

                    <!-- SUCCESS -->
                    <?php if($success): ?>

                        <div class="alert alert-success">
                            <?php echo nl2br($success); ?>
                        </div>

                        <div class="text-center mt-4">

                            <a
                                href="login.php"
                                class="btn btn-primary"
                            >

                                Go to Login

                            </a>

                        </div>

                    <?php else: ?>

                    <!-- FORM -->
                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                OTP Code
                            </label>

                            <input
                                type="text"
                                name="otp"
                                maxlength="6"
                                class="form-control otp-box"
                                placeholder="000000"
                                required
                            >

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                        >

                            <i class="fas fa-check-circle"></i>
                            Verify OTP

                        </button>

                    </form>

                    <!-- RESEND -->
                    <div class="text-center mt-4">

                        <small class="text-muted">
                            Didn't receive OTP?
                        </small>

                        <br>

                        <a href="resend_otp.php">
                            Resend OTP
                        </a>

                    </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>