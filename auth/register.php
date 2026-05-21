<?php

date_default_timezone_set('Africa/Dar_es_Salaam');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/mail.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";
$success = "";

/* =====================================================
   HANDLE REGISTRATION
===================================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $reg_no    = trim($_POST['registration_number'] ?? '');
    $phone     = trim($_POST['phone_number'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    if (
        empty($full_name) ||
        empty($email) ||
        empty($reg_no) ||
        empty($password)
    ) {
        $error = "Please fill all required fields";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Invalid email format";

    } elseif ($password !== $confirm) {

        $error = "Passwords do not match";

    } elseif (strlen($password) < 6) {

        $error = "Password must be at least 6 characters";

    } else {

        $stmt = $pdo->prepare("
            SELECT id FROM users
            WHERE email = ? OR registration_number = ?
            LIMIT 1
        ");
        $stmt->execute([$email, $reg_no]);

        if ($stmt->fetch()) {

            $error = "Email or Registration Number already exists";

        } else {

            $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
            $otp_expiry = date('Y-m-d H:i:s', time() + 300);

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO users (
                    full_name, email, registration_number,
                    phone_number, password, role,
                    is_active, email_verified,
                    otp_code, otp_expiry
                )
                VALUES (?, ?, ?, ?, ?, 'student', 1, 0, ?, ?)
            ");

            $saved = $stmt->execute([
                $full_name,
                $email,
                $reg_no,
                $phone,
                $hashed_password,
                $otp,
                $otp_expiry
            ]);

            if ($saved) {

                sendOTPEmail($email, $otp);

                $_SESSION['verify_email'] = $email;

                header("Location: verify_email.php");
                exit();

            } else {
                $error = "Registration failed. Try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>MUST Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>

/* ===========================
   MUST BRAND BACKGROUND
=========================== */
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #0d1b4c;
    min-height: 100vh;
}

/* ===========================
   CENTER CARD
=========================== */
.register-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

/* ===========================
   REGISTER CARD
=========================== */
.register-card {
    width: 100%;
    max-width: 520px;
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    border-top: 5px solid #0d1b4c;
}

/* ===========================
   HEADER STYLE
=========================== */
.register-header {
    text-align: center;
    margin-bottom: 20px;
}

.register-header img {
    width: 80px;
    margin-bottom: 10px;
}

.register-header h3 {
    margin: 0;
    color: #0d1b4c;
}

.register-header small {
    color: #666;
}

/* ===========================
   BUTTON
=========================== */
.btn-must {
    background: #0d6efd;
    color: white;
    padding: 10px;
    font-weight: bold;
    border-radius: 8px;
}

.btn-must:hover {
    background:#0d6efd;
    color: white;
}

/* ===========================
   INPUT FOCUS
=========================== */
.form-control:focus {
    border-color: #0d1b4c;
    box-shadow: 0 0 5px rgba(13,27,76,0.3);
}

/* ===========================
   FOOTER LINK
=========================== */
.bottom-link {
    text-align: center;
    margin-top: 15px;
}

.bottom-link a {
    color:#0d6efd;
    font-weight: bold;
    text-decoration: none;
}

.bottom-link a:hover {
    text-decoration: underline;
}

</style>

</head>

<body>

<div class="register-wrapper">

    <div class="register-card">

        <!-- HEADER -->
        <div class="register-header">

            <img src="../assets/images/must-logo.png" alt="MUST Logo">

            <h3>MUST Student Registration</h3>

            <small>Mbeya University of Science and Technology</small>

        </div>

        <!-- ERROR -->
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- FORM -->
        <form method="POST">

            <div class="mb-3">
                <label>Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Registration Number</label>
                <input type="text" name="registration_number" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Phone Number</label>
                <input type="text" name="phone_number" class="form-control">
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>

            <button class="btn btn-must w-100">
                Create Account
            </button>

        </form>

        <div class="bottom-link">
            Already have an account?
            <a href="login.php">Login</a>
        </div>

    </div>

</div>

</body>
</html>