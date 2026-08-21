<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

/* =====================================================
   CURRENT ADMIN
===================================================== */

if (!isset($user) && isset($_SESSION['user_id'])) {

    $user = getCurrentUser($pdo);
}

/* =====================================================
   UNREAD NOTIFICATIONS
===================================================== */

$unreadCount = $unreadCount ?? 0;

/* =====================================================
   PROFILE IMAGE
===================================================== */

$profileImage = BASE_URL . '/assets/images/default-profile.png';

if (!empty($user['profile_picture'])) {

    $path = __DIR__ . '/../assets/uploads/' . $user['profile_picture'];

    if (file_exists($path)) {

        $profileImage =
            BASE_URL .
            '/assets/uploads/' .
            $user['profile_picture'];
    }
}

?>

<style>

/* =====================================================
   HEADER
===================================================== */

.admin-header{

    position:fixed;

    top:0;
    left:0;
    right:0;

    height:70px;

    background:#0d1b4c;

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:0 20px;

    z-index:3000;

    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

/* =====================================================
   HEADER LEFT
===================================================== */

.admin-left{

    display:flex;

    align-items:center;

    gap:15px;
}

/* =====================================================
   LOGO
===================================================== */

.admin-logo{

    width:45px;
    height:45px;

    object-fit:contain;
}

/* =====================================================
   TITLE
===================================================== */

.admin-title{

    color:white;

    margin:0;

    font-size:21px;

    font-weight:600;
}

/* =====================================================
   HEADER RIGHT
===================================================== */

.admin-right{

    display:flex;

    align-items:center;

    gap:20px;
}

/* =====================================================
   HAMBURGER
===================================================== */

.hamburger-btn{

    width:42px;
    height:42px;

    border:none;

    border-radius:10px;

    background:#0d6efd;

    color:white;

    font-size:18px;

    cursor:pointer;

    transition:0.2s;
}

.hamburger-btn:hover{

    background:#0b5ed7;
}

/* =====================================================
   NOTIFICATIONS
===================================================== */

.notification-btn{

    position:relative;

    color:white;

    font-size:20px;

    text-decoration:none;
}

.notification-badge{

    position:absolute;

    top:-8px;
    right:-10px;

    background:red;

    color:white;

    font-size:11px;

    padding:3px 7px;

    border-radius:50px;
}

/* =====================================================
   SUBHEADER
===================================================== */

.admin-subheader{

    margin-top:70px;

    background:white;

    padding:14px 25px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    box-shadow:0 2px 8px rgba(0,0,0,0.05);

    border-bottom:1px solid #eee;
}

/* =====================================================
   SUBHEADER LEFT
===================================================== */

.sub-left{

    display:flex;

    align-items:center;

    gap:12px;
}

/* =====================================================
   PROFILE IMAGE
===================================================== */

.sub-left img{

    width:48px;
    height:48px;

    border-radius:50%;

    object-fit:cover;

    border:2px solid #0d6efd;
}

/* =====================================================
   ADMIN INFO
===================================================== */

.admin-info{

    line-height:1.2;
}

.admin-info h6{

    margin:0;

    font-size:16px;

    font-weight:600;

    color:#0d1b4c;
}

.admin-info small{

    color:gray;

    font-size:13px;
}

/* =====================================================
   DATE
===================================================== */

.sub-date{

    color:#666;

    font-size:14px;

    font-weight:500;
}

/* =====================================================
   MOBILE
===================================================== */

@media(max-width:768px){

    .admin-title{

        font-size:16px;
    }

    .sub-date{

        display:none;
    }

    .admin-subheader{

        padding:12px 15px;
    }
}

</style>

<!-- =====================================================
     HEADER
===================================================== -->

<div class="admin-header">

    <!-- LEFT -->

    <div class="admin-left">

        <img
            src="<?= BASE_URL ?>/assets/images/must-logo.png"
            class="admin-logo"
            alt="MUST Logo"
        >

        <h4 class="admin-title">

            MUST Complaint System

        </h4>

    </div>

    <!-- RIGHT -->

    <div class="admin-right">

        <!-- NOTIFICATIONS -->

        <a
            href="<?= BASE_URL ?>/admin/notifications.php"
            class="notification-btn"
        >

            <i class="fas fa-bell"></i>

            <?php if($unreadCount > 0): ?>

                <span class="notification-badge">

                    <?= $unreadCount ?>

                </span>

            <?php endif; ?>

        </a>

        <!-- HAMBURGER -->

        <button
            class="hamburger-btn"
            id="hamburgerBtn"
        >

            <i class="fas fa-bars"></i>

        </button>

    </div>

</div>

<!-- =====================================================
     SUBHEADER
===================================================== -->

<div class="admin-subheader">

    <!-- LEFT -->

    <div class="sub-left">

        <img
            src="<?= $profileImage ?>"
            alt="Admin"
        >

        <div class="admin-info">

            <h6>

                <?= htmlspecialchars($user['full_name'] ?? 'System Admin') ?>

            </h6>

            <small>

                Administrator

            </small>

        </div>

    </div>

    <!-- RIGHT -->

    <div class="sub-date">

        <?= date('l, d F Y') ?>

    </div>

</div>