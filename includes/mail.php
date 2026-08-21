<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

/* =====================================================
   SMTP CONFIG
===================================================== */

define('SMTP_EMAIL', 'samwelsindano08@gmail.com');
define('SMTP_PASSWORD', 'ubxuoemisanveuof');

/* =====================================================
   CORE MAIL FUNCTION
===================================================== */

function sendMail($to, $subject, $body)
{
    $mail = new PHPMailer(true);

    try {

        /* ================= SMTP CONFIG ================= */

        $mail->isSMTP();
        $mail->SMTPDebug = 0; // change to 2 for debugging
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_EMAIL;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        /* ================= EMAIL SETTINGS ================= */

        $mail->CharSet = 'UTF-8';

        $mail->setFrom(SMTP_EMAIL, 'MUST Complaint System');
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        /* ================= SEND EMAIL ================= */

        if ($mail->send()) {
            return true;
        }

        return false;

    } catch (Exception $e) {

        error_log("MAIL ERROR: " . $mail->ErrorInfo);

        return false;
    }
}

/* =====================================================
   OTP EMAIL
===================================================== */

function sendOTPEmail($email, $otp)
{
    $subject = "Email Verification - MUST Complaint System";

    $body = "
    <div style='font-family:Arial;padding:20px;line-height:1.6'>
        <h2 style='color:#0d6efd;'>MUST Complaint System</h2>

        <p>Your verification code is:</p>

        <div style='font-size:32px;font-weight:bold;letter-spacing:6px;color:#0d6efd;'>
            $otp
        </div>

        <p>This code expires in <strong>5 minutes</strong>.</p>

        <p style='color:red;'>Do not share this code with anyone.</p>
    </div>
    ";

    return sendMail($email, $subject, $body);
}

/* =====================================================
   PASSWORD RESET EMAIL
===================================================== */

function sendResetEmail($email, $resetLink)
{
    $subject = "Password Reset Request";

    $body = "
    <div style='font-family:Arial;padding:20px;line-height:1.6'>
        <h2>Password Reset</h2>

        <p>You requested to reset your password.</p>

        <a href='$resetLink'
           style='display:inline-block;padding:12px 20px;background:#0d6efd;color:#fff;text-decoration:none;border-radius:6px;'>
           Reset Password
        </a>

        <p style='margin-top:20px;color:red;'>
            This link expires in 15 minutes.
        </p>
    </div>
    ";

    return sendMail($email, $subject, $body);
}