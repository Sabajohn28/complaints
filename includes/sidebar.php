<?php
require_once __DIR__ . '/config.php';

if (!isset($unreadCount)) {
    $unreadCount = 0;
}

/* ================= PROFILE IMAGE ================= */
$defaultImage = BASE_URL . '/assets/images/default-profile.png';
$profilePicture = $defaultImage;

if (!empty($user['profile_picture'])) {

    $uploadedPath = __DIR__ . '/../assets/uploads/' . $user['profile_picture'];

    if (file_exists($uploadedPath)) {
        $profilePicture = BASE_URL . '/assets/uploads/' . $user['profile_picture'];
    }
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<style>

/* ================= SIDEBAR ================= */
.sidebar {
    position: fixed;
    top: 70px;
    left: -280px;
    width: 280px;
    height: calc(100vh - 70px);
    background: #0d1b4c;
    color: white;
    z-index: 2000;
    transition: 0.3s ease;
    overflow-y: auto;
}

.sidebar.active {
    left: 0;
}

/* OVERLAY */
.sidebar-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 1500;
    display: none;
}

.sidebar-overlay.active {
    display: block;
}

/* PROFILE */
.profile {
    text-align: center;
    padding: 25px 15px;
}

.profile img {
    width: 85px;
    height: 85px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid rgba(255,255,255,0.3);
}

.profile h5 {
    margin-top: 10px;
    font-size: 16px;
}

.profile small {
    color: #ccc;
}

/* MENU */
.sidebar a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;

    padding: 12px 18px;
    color: white;
    text-decoration: none;
    transition: 0.2s;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.1);
}

.sidebar a.active {
    background: #0d6efd;
}

/* LEFT ICON GROUP */
.menu-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* BADGE */
.badge {
    background: red;
    padding: 4px 7px;
    border-radius: 50px;
    font-size: 12px;
}

hr {
    border-color: rgba(255,255,255,0.1);
}

</style>

<!-- OVERLAY (IMPORTANT FOR JS) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

    <!-- PROFILE -->
    <div class="profile">

        <img src="<?= $profilePicture ?>" alt="profile">

        <h5><?= htmlspecialchars($user['full_name'] ?? 'Student') ?></h5>

        <small><?= htmlspecialchars($user['registration_number'] ?? '') ?></small>

    </div>

    <hr>

    <!-- MENU -->

    <a href="<?= BASE_URL ?>/student/dashboard.php"
       class="<?= $currentPage=='dashboard.php'?'active':'' ?>">

        <div class="menu-left">
            <i class="fas fa-home"></i>
            Dashboard
        </div>

    </a>

    <a href="<?= BASE_URL ?>/student/submit_complaint.php">

        <div class="menu-left">
            <i class="fas fa-plus-circle"></i>
            New Complaint
        </div>

    </a>

    <a href="<?= BASE_URL ?>/student/my_complaints.php">

        <div class="menu-left">
            <i class="fas fa-folder-open"></i>
            My Complaints
        </div>

    </a>

    <a href="<?= BASE_URL ?>/student/track_complaint.php">

        <div class="menu-left">
            <i class="fas fa-search"></i>
            Track Complaint
        </div>

    </a>

    <a href="<?= BASE_URL ?>/student/notifications.php">

        <div class="menu-left">
            <i class="fas fa-bell"></i>
            Notifications
        </div>

        <?php if ($unreadCount > 0): ?>
            <span class="badge"><?= $unreadCount ?></span>
        <?php endif; ?>

    </a>

    <a href="<?= BASE_URL ?>/student/profile.php">

        <div class="menu-left">
            <i class="fas fa-user"></i>
            Profile
        </div>

    </a>

    <a href="<?= BASE_URL ?>/auth/logout.php">

        <div class="menu-left">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </div>

    </a>

    <!-- DARK MODE -->
    <a href="javascript:void(0);" onclick="toggleDarkMode()">

        <div class="menu-left">
            <i class="fas fa-moon"></i>
            Dark Mode
        </div>

    </a>

</div>