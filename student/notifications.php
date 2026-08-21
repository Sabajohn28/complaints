<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

requireStudent();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_id = $_SESSION['user_id'];

/* =====================================================
   MARK AS READ (optional action via GET)
===================================================== */
if (isset($_GET['read'])) {

    $nid = (int) $_GET['read'];

    $stmt = $pdo->prepare("
        UPDATE notifications
        SET is_read = 1
        WHERE id = ? AND user_id = ?
    ");

    $stmt->execute([$nid, $user_id]);

    header("Location: notifications.php");
    exit();
}

/* =====================================================
   FETCH NOTIFICATIONS
===================================================== */
$stmt = $pdo->prepare("
    SELECT *
    FROM notifications
    WHERE user_id = ?
    ORDER BY created_at DESC
");

$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* unread count */
$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM notifications 
    WHERE user_id = ? AND is_read = 0
");
$stmt->execute([$user_id]);
$unreadCount = $stmt->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Notifications - MUST Complaint System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>

/* =========================
   MUST THEME
========================= */
body {
    background: #f4f6f9;
    font-family: 'Segoe UI', sans-serif;
}

/* HEADER */
.header {
    background: #0d1b4c;
    color: white;
    padding: 15px 20px;
}

.header h4 {
    margin: 0;
}

/* CONTAINER */
.container-box {
    max-width: 900px;
    margin: 30px auto;
}

/* NOTIFICATION CARD */
.notif-card {
    background: white;
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    border-left: 5px solid transparent;
}

/* UNREAD */
.notif-card.unread {
    border-left: 5px solid #0d6efd;
    background: #f8fbff;
}

/* TIME */
.time {
    font-size: 12px;
    color: gray;
}

/* BADGE */
.badge-unread {
    background: #0d6efd;
    color: white;
    font-size: 12px;
    padding: 3px 8px;
    border-radius: 20px;
}

/* MOBILE */
@media(max-width:768px){
    .container-box {
        padding: 0 15px;
    }
}

</style>
</head>

<body>
<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/sidebar.php'; ?>

<!-- HEADER -->
<div class="header d-flex justify-content-between align-items-center">
    <h4>
        <i class="fas fa-bell"></i> Notifications
    </h4>

    <div>
        Unread:
        <span class="badge-unread">
            <?= $unreadCount ?>
        </span>
    </div>
</div>

<!-- CONTENT -->
<div class="container-box">

    <?php if (count($notifications) == 0): ?>

        <div class="alert alert-info text-center">
            No notifications yet.
        </div>

    <?php endif; ?>

    <?php foreach ($notifications as $n): ?>

        <div class="notif-card <?= $n['is_read'] == 0 ? 'unread' : '' ?>">

            <div class="d-flex justify-content-between">

                <strong>
                    <?= htmlspecialchars($n['title']) ?>
                </strong>

                <?php if ($n['is_read'] == 0): ?>
                    <span class="badge bg-primary">New</span>
                <?php endif; ?>

            </div>

            <p class="mb-1">
                <?= htmlspecialchars($n['message']) ?>
            </p>

            <div class="time">
                <?= $n['created_at'] ?>
            </div>

            <?php if ($n['is_read'] == 0): ?>
                <a href="?read=<?= $n['id'] ?>" class="btn btn-sm btn-outline-primary mt-2">
                    Mark as read
                </a>
            <?php endif; ?>

        </div>

    <?php endforeach; ?>

</div>
<script src="../assets/js/script.js"></script>
</body>
</html>