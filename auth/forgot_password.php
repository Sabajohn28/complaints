<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/mail.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";
$success = "";

/* =====================================================
   HANDLE REQUEST
===================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);

    if (empty($email)) {
        $error = "Please enter your email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } else {

        /* =====================================================
           CHECK USER EXISTS
        ===================================================== */

        $stmt = $pdo->prepare("
            SELECT id, email FROM users 
            WHERE email = ? 
            LIMIT 1
        ");

        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $error = "No account found with this email";

        } else {

            /* =====================================================
               GENERATE RESET OTP
            ===================================================== */

            $otp = rand(100000, 999999);
            $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

            $update = $pdo->prepare("
                UPDATE users 
                SET otp_code = ?, otp_expiry = ?
                WHERE email = ?
            ");

            if ($update->execute([$otp, $expiry, $email])) {

                /* =====================================================
                   SEND EMAIL
                ===================================================== */

                $subject = "Password Reset OTP";
                $body = "
                    <div style='font-family:Arial;padding:20px'>
                        <h2>Password Reset Request</h2>
                        <p>Your OTP code is:</p>
                        <h1 style='color:#0d6efd'>$otp</h1>
                        <p>This code expires in <b>10 minutes</b>.</p>
                    </div>
                ";

                sendMail($email, $subject, $body);

                $_SESSION['reset_email'] = $email;

                header("Location: reset_password.php");
                exit();

            } else {
                $error = "Failed to process request";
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
<title>Forgot Password</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
    font-family: Arial;
}

.card {
    max-width: 420px;
    margin: 100px auto;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}
</style>

</head>

<body>

<div class="card text-center">

    <h4>Forgot Password</h4>

    <p class="text-muted">
        Enter your registered email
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

        <input type="email"
               name="email"
               class="form-control mb-3"
               placeholder="Enter email"
               required>

        <button class="btn btn-primary w-100">
            Send Reset Code
        </button>

    </form>

    <hr>

    <a href="login.php">Back to Login</a>

</div>

</body>
</html>