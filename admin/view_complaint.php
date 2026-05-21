<?php

require_once __DIR__ . '/../includes/admin_auth.php';
requireAdmin();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

/* =====================================================
   VALIDATE ID
===================================================== */

if (!isset($_GET['id'])) {

    header("Location: complaints.php");
    exit();
}

$id = (int) $_GET['id'];

/* =====================================================
   FETCH COMPLAINT
===================================================== */

$stmt = $pdo->prepare("
    SELECT
        c.*,
        u.full_name,
        u.registration_number,
        u.email,
        cat.name AS category_name
    FROM complaints c
    LEFT JOIN users u
        ON c.user_id = u.id
    LEFT JOIN categories cat
        ON c.category_id = cat.id
    WHERE c.id = ?
");

$stmt->execute([$id]);

$complaint = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$complaint) {

    die("Complaint not found.");
}

/* =====================================================
   UPDATE STATUS
===================================================== */

$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $status = $_POST['status'];
    $admin_reply = trim($_POST['admin_reply']);

    $update = $pdo->prepare("
        UPDATE complaints
        SET
            status = ?,
            admin_reply = ?
        WHERE id = ?
    ");

    $update->execute([
        $status,
        $admin_reply,
        $id
    ]);

    $success = "Complaint updated successfully.";

    /* SEND STUDENT NOTIFICATION */
    require_once __DIR__ . '/../includes/functions.php';
    sendNotification(
        $pdo,
        $complaint['user_id'],
        'Complaint Status Updated',
        "Your complaint (#{$complaint['tracking_id']}) status has been updated to '" . ucfirst(str_replace('_', ' ', $status)) . "'.",
        $id
    );
}
   

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>View Complaint</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<link
rel="stylesheet"
href="<?= BASE_URL ?>/assets/css/style.css">

<style>

body{

    background:#f4f6f9;
}

/* PAGE */

.page-container{

    padding:25px;
    margin-top:-80px;
}

/* CARD */

.custom-card{

    background:white;

    border-radius:15px;

    box-shadow:0 4px 15px rgba(0,0,0,0.08);

    overflow:hidden;
}

/* HEADER */

.card-header-custom{

    background:#0d1b4c;

    color:white;

    padding:18px 22px;
}

/* CONTENT */

.card-body-custom{

    padding:25px;
}

/* LABEL */

.info-label{

    font-weight:600;

    color:#555;
}

/* DESCRIPTION */

.description-box{

    background:#f8f9fa;

    padding:18px;

    border-radius:10px;

    border:1px solid #ddd;
}

/* BUTTON */

.btn-save{

    background:#0d6efd;

    color:white;

    border:none;
}

.btn-save:hover{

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

<!-- SPACING -->
<div style="height:120px;"></div>

<div class="container-fluid page-container">

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="custom-card">

                <!-- HEADER -->

                <div class="card-header-custom">

                    <h4 class="mb-0">

                        <i class="fas fa-folder-open"></i>

                        Complaint Details

                    </h4>

                </div>

                <!-- BODY -->

                <div class="card-body-custom">

                    <?php if($success): ?>

                        <div class="alert alert-success">

                            <?= $success ?>

                        </div>

                    <?php endif; ?>

                    <!-- INFO -->

                    <div class="row mb-4">

                        <div class="col-md-6 mb-3">

                            <div class="info-label">
                                Tracking ID
                            </div>

                            <code>
                                <?= htmlspecialchars($complaint['tracking_id']) ?>
                            </code>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div class="info-label">
                                Status
                            </div>

                            <span class="badge bg-<?= getStatusColor($complaint['status']) ?>">

                                <?= ucfirst($complaint['status']) ?>

                            </span>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div class="info-label">
                                Student
                            </div>

                            <?= htmlspecialchars($complaint['full_name']) ?>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div class="info-label">
                                Registration Number
                            </div>

                            <?= htmlspecialchars($complaint['registration_number']) ?>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div class="info-label">
                                Email
                            </div>

                            <?= htmlspecialchars($complaint['email']) ?>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div class="info-label">
                                Category
                            </div>

                            <?= htmlspecialchars($complaint['category_name']) ?>

                        </div>

                        <div class="col-md-12 mb-3">

                            <div class="info-label">
                                Complaint Title
                            </div>

                            <?= htmlspecialchars($complaint['title']) ?>

                        </div>

                    </div>

                    <!-- DESCRIPTION -->

                    <div class="mb-4">

                        <div class="info-label mb-2">

                            Complaint Description

                        </div>

                        <div class="description-box">

                            <?= nl2br(htmlspecialchars($complaint['description'])) ?>

                        </div>

                    </div>

                    <!-- UPDATE FORM -->

                    <form method="POST">

                        <!-- STATUS -->

                        <div class="mb-3">

                            <label class="form-label">

                                Update Status

                            </label>

                            <select
                                name="status"
                                class="form-select"
                                required
                            >

                                <option value="pending"
                                    <?= $complaint['status']=='pending'?'selected':'' ?>>
                                    Pending
                                </option>

                                <option value="in_review"
                                    <?= $complaint['status']=='in_review'?'selected':'' ?>>
                                    In Review
                                </option>

                                <option value="resolved"
                                    <?= $complaint['status']=='resolved'?'selected':'' ?>>
                                    Resolved
                                </option>

                            </select>

                        </div>

                        <!-- ADMIN REPLY -->

                        <div class="mb-4">

                            <label class="form-label">

                                Resolution Notes

                            </label>

                            <textarea
                                name="admin_reply"
                                class="form-control"
                                rows="5"
                            ><?= htmlspecialchars($complaint['admin_reply'] ?? '') ?></textarea>

                        </div>

                        <!-- BUTTONS -->

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-save"
                            >

                                <i class="fas fa-save"></i>

                                Update Complaint

                            </button>

                            <a
                                href="complaints.php"
                                class="btn btn-secondary"
                            >

                                Back

                            </a>
                            <a href="send_message.php?complaint_id=<?= $complaint['id'] ?>"
                              class="btn btn-primary">

                              <i class="fas fa-paper-plane"></i>

                              Send Message

                            </a>
                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="<?= BASE_URL ?>/assets/js/script.js"></script>

</body>
</html>