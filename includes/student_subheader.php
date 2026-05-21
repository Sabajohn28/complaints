<?php

require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =====================================================
   CHECK LOGIN
===================================================== */

if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");
    exit();
}

/* =====================================================
   GET USER
===================================================== */

$stmt = $pdo->prepare("
    SELECT
        full_name,
        registration_number,
        profile_picture
    FROM users
    WHERE id = ?
");

$stmt->execute([$_SESSION['user_id']]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

/* =====================================================
   PROFILE IMAGE
===================================================== */

$profileImage = '../assets/images/default-profile.png';

if (!empty($user['profile_picture'])) {

    $path =
        __DIR__ .
        '/../assets/uploads/' .
        $user['profile_picture'];

    if (file_exists($path)) {

        $profileImage =
            '../assets/uploads/' .
            $user['profile_picture'];
    }
}
?>

<style>

/* =====================================================
   REMOVE PAGE SPACING
===================================================== */

body{
    margin:0;
    padding:0;
}

/* =====================================================
   SUBHEADER
===================================================== */

.student-subheader{

    width:100%;

    background:#ffffff;

    padding:15px 25px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    border-bottom:1px solid #dee2e6;

    box-shadow:0 2px 10px rgba(0,0,0,0.05);

    margin:0;
    margin-top: 70px;
}

/* =====================================================
   LEFT SIDE
===================================================== */

.subheader-left{

    display:flex;

    align-items:center;

    gap:15px;
}

/* =====================================================
   PROFILE IMAGE
===================================================== */

.subheader-profile{

    width:55px;

    height:55px;

    border-radius:50%;

    object-fit:cover;

    border:2px solid #0d6efd;
}

/* =====================================================
   USER INFO
===================================================== */

.subheader-name{

    margin:0;

    font-size:17px;

    font-weight:600;

    color:#0d1b4c;
}

.subheader-reg{

    margin:0;

    font-size:13px;

    color:#6c757d;
}

/* =====================================================
   RIGHT SIDE
===================================================== */

.subheader-right{

    display:flex;

    align-items:center;

    gap:20px;
}

/* =====================================================
   NOTIFICATION
===================================================== */

.notification-wrapper{

    position:relative;
}

.notification-link{

    text-decoration:none;

    font-size:24px;

    color:#0d1b4c;
}

/* =====================================================
   BADGE
===================================================== */

#notifBadge{

    position:absolute;

    top:-5px;

    right:-10px;

    min-width:20px;

    height:20px;

    border-radius:50%;

    display:none;

    align-items:center;

    justify-content:center;

    font-size:11px;
}

/* =====================================================
   MOBILE
===================================================== */

@media(max-width:768px){

    .student-subheader{

        padding:12px 15px;
    }

    .subheader-profile{

        width:45px;

        height:45px;
    }

    .subheader-name{

        font-size:15px;
    }

    .subheader-reg{

        font-size:12px;
    }

    .notification-link{

        font-size:20px;
    }
}

</style>

<!-- =====================================================
     SUBHEADER
===================================================== -->

<div class="student-subheader">

    <!-- LEFT SIDE -->
    <div class="subheader-left">

        <img
            src="<?= $profileImage ?>"
            class="subheader-profile"
            alt="Profile Picture"
        >

        <div>

            <p class="subheader-name">

                <?= htmlspecialchars($user['full_name']) ?>

            </p>

            <p class="subheader-reg">

                <?= htmlspecialchars($user['registration_number']) ?>

            </p>

        </div>

    </div>

    <!-- RIGHT SIDE -->
    <div class="subheader-right">

        <div class="notification-wrapper">

            <a
                href="notifications.php"
                class="notification-link"
            >
                🔔
            </a>

            <span
                id="notifBadge"
                class="badge bg-danger"
            >
                0
            </span>

        </div>

    </div>

</div>

<script>

/* =====================================================
   LOAD NOTIFICATIONS
===================================================== */

async function loadNotifications() {

    try {

        const response = await fetch(
            '../api/fetch_notifications.php'
        );

        const data = await response.json();

        const badge =
            document.getElementById('notifBadge');

        const unreadCount = data.unread_count ?? data.unread ?? 0;

        if (unreadCount > 0) {

            badge.style.display = 'flex';

            badge.innerText = unreadCount;

        } else {

            badge.style.display = 'none';
        }

    } catch(error) {

        console.log(error);
    }
}

/* =====================================================
   AUTO REFRESH
===================================================== */

loadNotifications();

setInterval(loadNotifications, 5000);

</script>