<?php

require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../config/database.php';

requireAdmin();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_id = $_SESSION['user_id'];

/* =====================================================
   MARK AS READ
===================================================== */

if (isset($_GET['read'])) {

    $notification_id = (int) $_GET['read'];

    $stmt = $pdo->prepare("
        UPDATE notifications
        SET is_read = 1
        WHERE id = ?
        AND user_id = ?
    ");

    $stmt->execute([
        $notification_id,
        $user_id
    ]);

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

/* =====================================================
   UNREAD COUNT
===================================================== */

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM notifications
    WHERE user_id = ?
    AND is_read = 0
");

$stmt->execute([$user_id]);

$unreadCount = $stmt->fetchColumn();

/* =====================================================
   CURRENT USER
===================================================== */

$stmt = $pdo->prepare("
    SELECT *
    FROM users
    WHERE id = ?
");

$stmt->execute([$user_id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
    Admin Notifications
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<link rel="stylesheet"
href="../assets/css/style.css">

<style>

/* =====================================================
   PAGE
===================================================== */

body{

    background:#f4f6f9;

    font-family:'Segoe UI',sans-serif;
}

/* =====================================================
   MAIN CONTENT
===================================================== */

.main-content{

    padding:30px;
    margin-left: 30px;
    margin-right: 30px;
    margin-top: 20px;
}

/* =====================================================
   PAGE HEADER
===================================================== */

.page-header{

    background:white;

    border-radius:15px;

    padding:20px;

    margin-bottom:25px;

    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

/* =====================================================
   NOTIFICATION CARD
===================================================== */

.notification-card{

    background:white;

    border-radius:14px;

    padding:18px;

    margin-bottom:15px;

    box-shadow:0 3px 12px rgba(0,0,0,0.05);

    border-left:5px solid transparent;

    transition:0.3s;
}

.notification-card:hover{

    transform:translateY(-2px);
}

/* =====================================================
   UNREAD
===================================================== */

.notification-card.unread{

    border-left:5px solid #0d6efd;

    background:#f8fbff;
}

/* =====================================================
   TIME
===================================================== */

.notification-time{

    font-size:13px;

    color:gray;
}

/* =====================================================
   EMPTY STATE
===================================================== */

.empty-box{

    background:white;

    border-radius:15px;

    padding:50px 20px;

    text-align:center;

    box-shadow:0 3px 12px rgba(0,0,0,0.05);
}

.empty-box i{

    font-size:60px;

    color:#c7c7c7;

    margin-bottom:15px;
}

</style>

</head>

<body>

<!-- HEADER -->
<?php include __DIR__ . '/../includes/admin_header.php'; ?>

<!-- SIDEBAR -->
<?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>

<!-- MAIN -->
<div class="main-content">

    <!-- PAGE HEADER -->

    <div class="page-header d-flex justify-content-between align-items-center">

        <div>

            <h3 class="mb-1">

                <i class="fas fa-bell text-primary"></i>

                Notifications

            </h3>

            <small class="text-muted">
                System alerts and complaint updates
            </small>

        </div>

        <div>

            <span class="badge bg-danger fs-6">

                <?= $unreadCount ?>

                Unread

            </span>

        </div>

    </div>

    <!-- NOTIFICATIONS -->

    <?php if (count($notifications) > 0): ?>
      <div id="notificationContainer">
        <?php foreach ($notifications as $notification): ?>

            <div class="notification-card <?= $notification['is_read'] == 0 ? 'unread' : '' ?>">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <h5 class="mb-2">

                            <?= htmlspecialchars($notification['title']) ?>

                        </h5>

                        <p class="mb-2">

                            <?= htmlspecialchars($notification['message']) ?>

                        </p>

                        <div class="notification-time">

                            <i class="fas fa-clock"></i>

                            <?= date(
                                'd M Y - h:i A',
                                strtotime($notification['created_at'])
                            ) ?>

                        </div>

                    </div>

                    <?php if ($notification['is_read'] == 0): ?>

                        <a href="?read=<?= $notification['id'] ?>"
                           class="btn btn-sm btn-outline-primary">

                            Mark Read

                        </a>

                    <?php else: ?>

                        <span class="badge bg-success">
                            Read
                        </span>

                    <?php endif; ?>

                </div>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="empty-box">

            <i class="fas fa-bell-slash"></i>

            <h4>
                No Notifications
            </h4>

            <p class="text-muted">
                There are currently no notifications.
            </p>

        </div>

    <?php endif; ?>

</div>

<script src="../assets/js/script.js"></script>
<script>

/* =====================================================
   LOAD NOTIFICATIONS
===================================================== */

function loadNotifications(){

    fetch('../api/fetch_admin_notifications.php')

    .then(response => response.json())

    .then(data => {

        if(!data.success) return;

        /* =========================
           UPDATE BADGE
        ========================= */

        const badge =
            document.getElementById('liveNotifBadge');

        if(badge){

            if(data.unread > 0){

                badge.style.display = 'inline-block';

                badge.innerText = data.unread;

            }else{

                badge.style.display = 'none';
            }
        }

        /* =========================
           UPDATE LIST
        ========================= */

        let html = '';

        data.notifications.forEach(notification => {

            html += `

            <div class="notification-card ${notification.is_read == 0 ? 'unread' : ''}">

                <div class="d-flex justify-content-between">

                    <div>

                        <h5>
                            ${notification.title}
                        </h5>

                        <p>
                            ${notification.message}
                        </p>

                        <small class="text-muted">
                            ${notification.created_at}
                        </small>

                    </div>

                    ${
                        notification.is_read == 0

                        ?

                        `<a href="?read=${notification.id}"
                            class="btn btn-sm btn-primary">
                            Mark Read
                        </a>`

                        :

                        `<span class="badge bg-success">
                            Read
                        </span>`
                    }

                </div>

            </div>

            `;
        });

        document.getElementById(
            'notificationContainer'
        ).innerHTML = html;
    });
}

/* =====================================================
   AUTO REFRESH EVERY 5 SECONDS
===================================================== */

setInterval(loadNotifications, 5000);

/* FIRST LOAD */
loadNotifications();

</script>
</body>
</html>