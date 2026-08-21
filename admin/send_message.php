<?php

require_once __DIR__ . '/../includes/admin_auth.php';
requireAdmin();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/config.php';

/* =====================================================
   LOAD COMPOSER
===================================================== */

require_once __DIR__ . '/../vendor/autoload.php';

use AfricasTalking\SDK\AfricasTalking;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* =====================================================
   AFRICASTALKING CONFIG
===================================================== */

$username = "sandbox";

/*
|--------------------------------------------------------------------------
| PUT YOUR REAL AFRICASTALKING API KEY
|--------------------------------------------------------------------------
*/

$apiKey = "YOUR_AFRICASTALKING_API_KEY";

/* =====================================================
   GMAIL SMTP CONFIG
===================================================== */

/*
|--------------------------------------------------------------------------
| USE YOUR GMAIL + APP PASSWORD
|--------------------------------------------------------------------------
*/

$mailHost = "smtp.gmail.com";

$mailUsername = "samwelsindano08@gmail.com";

$mailPassword = "ubxuoemisanveuof";

$mailPort = 587;

/* =====================================================
   GET COMPLAINT + STUDENT
===================================================== */

$complaintId = $_GET['complaint_id'] ?? 0;

$stmt = $pdo->prepare("
    SELECT
        c.id,
        c.title,
        c.tracking_id,
        c.status,

        u.id AS student_id,
        u.full_name,
        u.email,
        u.phone_number

    FROM complaints c

    JOIN users u
        ON c.user_id = u.id

    WHERE c.id = ?

    LIMIT 1
");

$stmt->execute([$complaintId]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

/* =====================================================
   INVALID COMPLAINT
===================================================== */

if (!$student) {

    die("Complaint not found.");
}

/* =====================================================
   ALERTS
===================================================== */

$success = "";
$error   = "";

/* =====================================================
   SEND MESSAGE
===================================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $receiverId = $student['student_id'];

    $subject = trim($_POST['subject'] ?? '');

    $message = trim($_POST['message'] ?? '');

    $type = $_POST['type'] ?? '';

    if (
        empty($subject) ||
        empty($message) ||
        empty($type)
    ) {

        $error = "Please fill all fields.";

    } else {

        /* =====================================================
           SAVE TO DATABASE
        ===================================================== */

        $save = $pdo->prepare("
            INSERT INTO messages
            (
                sender_id,
                receiver_id,
                subject,
                message,
                type,
                created_at
            )
            VALUES
            (?, ?, ?, ?, ?, NOW())
        ");

        $save->execute([

            $_SESSION['user_id'],
            $receiverId,
            $subject,
            $message,
            $type
        ]);

        /* =====================================================
           SEND EMAIL
        ===================================================== */

        if ($type === 'email' || $type === 'both') {

            try {

                $mail = new PHPMailer(true);

                $mail->isSMTP();

                $mail->Host = $mailHost;

                $mail->SMTPAuth = true;

                $mail->Username = $mailUsername;

                $mail->Password = $mailPassword;

                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

                $mail->Port = $mailPort;

                $mail->setFrom(
                    $mailUsername,
                    'MUST Complaint System'
                );

                $mail->addAddress(
                    $student['email'],
                    $student['full_name']
                );

                $mail->isHTML(true);

                $mail->Subject = $subject;

                $mail->Body = "

                    <div style='font-family:Segoe UI,sans-serif;'>

                        <h2 style='color:#0d6efd;'>
                            MUST Complaint System
                        </h2>

                        <p>
                            {$message}
                        </p>

                        <hr>

                        <p>
                            <strong>Complaint Tracking ID:</strong>
                            {$student['tracking_id']}
                        </p>

                        <p>
                            <strong>Status:</strong>
                            {$student['status']}
                        </p>

                        <br>

                        <small>
                            Sent by Administrator
                        </small>

                    </div>
                ";

                $mail->send();

            } catch (Exception $e) {

                $error = "Email failed: " . $mail->ErrorInfo;
            }
        }

        /* =====================================================
           SEND SMS
        ===================================================== */

        if ($type === 'sms' || $type === 'both') {

            try {

                $AT = new AfricasTalking(
                    $username,
                    $apiKey
                );

                $sms = $AT->sms();

                $phone = trim($student['phone_number']);

                $sms->send([
                    'to'      => $phone,
                    'message' => $message
                ]);

            } catch (Exception $e) {

                $error .= "<br>SMS failed: " . $e->getMessage();
            }
        }

        /* =====================================================
           SUCCESS
        ===================================================== */

        if (empty($error)) {

            $success = "Message sent successfully.";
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

<title>Send Message</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<link rel="stylesheet"
href="<?= BASE_URL ?>/assets/css/style.css">

<style>

/* =====================================================
   BODY
===================================================== */

body{

    background:#f4f6f9;

    font-family:'Segoe UI',sans-serif;
}

/* =====================================================
   MAIN CONTENT
===================================================== */

.main-content{

    margin-left:30px;
    margin-right: 30px;
    margin-top: -100px;

    padding:140px 25px 30px;
}

/* =====================================================
   MOBILE
===================================================== */

@media(max-width:768px){

    .main-content{

        margin-left:0;

        padding:140px 15px 20px;
    }
}

/* =====================================================
   PAGE TITLE
===================================================== */

.page-title{

    font-size:28px;

    font-weight:700;

    color:#0d1b4c;
}

/* =====================================================
   CARD
===================================================== */

.message-card{

    border:none;

    border-radius:15px;

    box-shadow:0 4px 15px rgba(0,0,0,0.06);

    overflow:hidden;
}

.message-card .card-header{

    background:white;

    padding:20px;

    border-bottom:1px solid #eee;
}

/* =====================================================
   FORM
===================================================== */

.form-control,
.form-select{

    border-radius:10px;

    padding:12px;
}

textarea{

    resize:none;
}

/* =====================================================
   BUTTON
===================================================== */

.btn-send{

    background:#0d6efd;

    color:white;

    border:none;

    border-radius:10px;

    padding:12px 25px;

    font-weight:600;
}

.btn-send:hover{

    background:#0b5ed7;

    color:white;
}

</style>

</head>

<body>

<!-- HEADER -->
<?php include __DIR__ . '/../includes/admin_header.php'; ?>

<!-- SIDEBAR -->
<?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>

<!-- MAIN CONTENT -->
<div class="main-content">

    <!-- PAGE TITLE -->

    <div class="mb-4">

        <h2 class="page-title">

            <i class="fas fa-paper-plane"></i>

            Send Message

        </h2>

        <small class="text-muted">

            Complaint Communication Center

        </small>

    </div>

    <!-- ALERTS -->

    <?php if($success): ?>

        <div class="alert alert-success">

            <?= $success ?>

        </div>

    <?php endif; ?>

    <?php if($error): ?>

        <div class="alert alert-danger">

            <?= $error ?>

        </div>

    <?php endif; ?>

    <!-- STUDENT INFO -->

    <div class="alert alert-info">

        <strong>Student:</strong>

        <?= htmlspecialchars($student['full_name']) ?>

        <br>

        <strong>Email:</strong>

        <?= htmlspecialchars($student['email']) ?>

        <br>

        <strong>Phone:</strong>

        <?= htmlspecialchars($student['phone_number']) ?>

        <br>

        <strong>Tracking ID:</strong>

        <?= htmlspecialchars($student['tracking_id']) ?>

    </div>

    <!-- MESSAGE FORM -->

    <div class="card message-card">

        <div class="card-header">

            <h5 class="mb-0">

                <i class="fas fa-envelope"></i>

                Message Form

            </h5>

        </div>

        <div class="card-body">

            <form method="POST">

                <!-- SUBJECT -->

                <div class="mb-3">

                    <label class="form-label">

                        Subject

                    </label>

                    <input
                        type="text"
                        name="subject"
                        class="form-control"
                        value="Regarding Complaint: <?= htmlspecialchars($student['tracking_id']) ?>"
                        required
                    >

                </div>

                <!-- MESSAGE -->

                <div class="mb-3">

                    <label class="form-label">

                        Message

                    </label>

                    <textarea
                        name="message"
                        rows="6"
                        class="form-control"
                        placeholder="Write your message here..."
                        required
                    ></textarea>

                </div>

                <!-- TYPE -->

                <div class="mb-4">

                    <label class="form-label">

                        Send Via

                    </label>

                    <select
                        name="type"
                        class="form-select"
                        required
                    >

                        <option value="email">

                            Email Only

                        </option>

                        <option value="sms">

                            SMS Only

                        </option>

                        <option value="both">

                            Both Email & SMS

                        </option>

                    </select>

                </div>

                <!-- BUTTONS -->

                <button
                    type="submit"
                    class="btn btn-send"
                >

                    <i class="fas fa-paper-plane"></i>

                    Send Message

                </button>

                <a href="view_complaint.php?id=<?= $complaintId ?>"
                   class="btn btn-secondary">

                    Back

                </a>

            </form>

        </div>

    </div>

</div>

<!-- JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="<?= BASE_URL ?>/assets/js/script.js"></script>

</body>
</html>