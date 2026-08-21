<?php
require_once __DIR__ . '/config.php';

if (!isset($unreadCount)) {
    $unreadCount = 0;
}

/* =====================================================
   PROFILE IMAGE
===================================================== */

$defaultImage = BASE_URL . '/assets/images/default-profile.png';

$profilePicture = $defaultImage;

if (!empty($user['profile_picture'])) {

    $uploadedPath =
        __DIR__ . '/../assets/uploads/' . $user['profile_picture'];

    if (file_exists($uploadedPath)) {

        $profilePicture =
            BASE_URL . '/assets/uploads/' . $user['profile_picture'];
    }
}

/* =====================================================
   CURRENT PAGE
===================================================== */

$currentPage = basename($_SERVER['PHP_SELF']);

?>

<style>

/* =====================================================
   ADMIN SIDEBAR
===================================================== */

.admin-sidebar {

    position: fixed;

    top: 0;
    left: -280px;

    width: 280px;
    height: 100vh;

    background: #0d1b4c;

    color: white;

    z-index: 4000;

    transition: 0.3s ease;

    overflow-y: auto;
}

/* OPEN SIDEBAR */

.admin-sidebar.active {

    left: 0;
}

/* =====================================================
   OVERLAY
===================================================== */

.sidebar-overlay {

    position: fixed;

    inset: 0;

    background: rgba(0,0,0,0.5);

    z-index: 3500;

    display: none;
}

.sidebar-overlay.active {

    display: block;
}

/* =====================================================
   PROFILE
===================================================== */

.admin-profile {

    text-align: center;

    padding: 30px 20px;
}

.admin-profile img {

    width: 90px;
    height: 90px;

    border-radius: 50%;

    object-fit: cover;

    border: 3px solid rgba(255,255,255,0.3);

    margin-bottom: 12px;
}

.admin-profile h5 {

    margin: 0;

    font-size: 18px;

    font-weight: 600;
}

.admin-profile small {

    color: #d1d1d1;
}

/* =====================================================
   MENU
===================================================== */

.admin-sidebar nav {

    padding: 10px 0;
}

.admin-sidebar nav a {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 13px 22px;

    color: white;

    text-decoration: none;

    transition: 0.2s;
}

.admin-sidebar nav a:hover {

    background: rgba(255,255,255,0.1);
}

/* =====================================================
   ACTIVE MENU
===================================================== */

.admin-sidebar nav a.active {

    background: #0d6efd;

    border-left: 4px solid white;
}

/* =====================================================
   ICON + TEXT
===================================================== */

.menu-left {

    display: flex;

    align-items: center;

    gap: 12px;
}

/* =====================================================
   BADGE
===================================================== */

.badge-count {

    background: red;

    color: white;

    font-size: 11px;

    padding: 4px 8px;

    border-radius: 30px;
}

/* =====================================================
   DIVIDER
===================================================== */

.admin-sidebar hr {

    border-color: rgba(255,255,255,0.1);
}

/* =====================================================
   DARK MODE
===================================================== */

.dark-mode {

    background: #121212 !important;

    color: white !important;
}

.dark-mode .card {

    background: #1e1e1e !important;

    color: white !important;
}

.dark-mode table {

    color: white !important;
}

</style>

<!-- =====================================================
     OVERLAY
===================================================== -->

<div
    class="sidebar-overlay"
    id="sidebarOverlay"
></div>

<!-- =====================================================
     SIDEBAR
===================================================== -->

<div
    class="admin-sidebar"
    id="adminSidebar"
>

    <!-- PROFILE -->

    <div class="admin-profile">

        <img
            src="<?= $profilePicture ?>"
            alt="Admin"
        >

        <h5>

            <?= htmlspecialchars($user['full_name'] ?? 'Administrator') ?>

        </h5>

        <small>

            System Administrator

        </small>

    </div>

    <hr>

    <!-- MENU -->

    <nav>

        <!-- DASHBOARD -->

        <a
            href="<?= BASE_URL ?>/admin/dashboard.php"
            class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>"
        >

            <div class="menu-left">

                <i class="fas fa-tachometer-alt"></i>

                Dashboard

            </div>

        </a>

        <!-- COMPLAINTS -->

        <a
            href="<?= BASE_URL ?>/admin/complaints.php"
            class="<?= $currentPage == 'complaints.php' ? 'active' : '' ?>"
        >

            <div class="menu-left">

                <i class="fas fa-folder-open"></i>

                Complaints

            </div>

        </a>

        <!-- PENDING -->

        <a
            href="<?= BASE_URL ?>/admin/pending.php"
        >

            <div class="menu-left">

                <i class="fas fa-clock"></i>

                Pending

            </div>

        </a>

        <!-- IN REVIEW -->

        <a
            href="<?= BASE_URL ?>/admin/in_review.php"
        >

            <div class="menu-left">

                <i class="fas fa-spinner"></i>

                In Review

            </div>

        </a>

        <!-- RESOLVED -->

        <a
            href="<?= BASE_URL ?>/admin/resolved.php"
        >

            <div class="menu-left">

                <i class="fas fa-check-circle"></i>

                Resolved

            </div>

        </a>

        <!-- STUDENTS -->

        <a
            href="<?= BASE_URL ?>/admin/students.php"
            class="<?= $currentPage == 'students.php' ? 'active' : '' ?>"
        >

            <div class="menu-left">

                <i class="fas fa-users"></i>

                Students

            </div>

        </a>

        <!-- CATEGORIES -->

        <a
            href="<?= BASE_URL ?>/admin/categories.php"
        >

            <div class="menu-left">

                <i class="fas fa-tags"></i>

                Categories

            </div>

        </a>

        <!-- NOTIFICATIONS -->

        <a
            href="<?= BASE_URL ?>/admin/notifications.php"
        >

            <div class="menu-left">

                <i class="fas fa-bell"></i>

                Notifications

            </div>

            <?php if ($unreadCount > 0): ?>

                <span class="badge-count">

                    <?= $unreadCount ?>

                </span>

            <?php endif; ?>

        </a>

        <!-- REPORTS -->

        <a
            href="<?= BASE_URL ?>/admin/reports.php"
        >

            <div class="menu-left">

                <i class="fas fa-chart-bar"></i>

                Reports

            </div>

        </a>

        <!-- SETTINGS -->

        <a
            href="<?= BASE_URL ?>/admin/settings.php"
        >

            <div class="menu-left">

                <i class="fas fa-cog"></i>

                Settings

            </div>

        </a>

        <!-- DARK MODE -->

        <a
            href="javascript:void(0);"
            onclick="toggleDarkMode()"
        >

            <div class="menu-left">

                <i class="fas fa-moon"></i>

                <span id="darkModeText">

                    Dark Mode

                </span>

            </div>

        </a>

        <hr>

        <!-- LOGOUT -->

        <a
            href="<?= BASE_URL ?>/auth/logout.php"
        >

            <div class="menu-left">

                <i class="fas fa-sign-out-alt"></i>

                Logout

            </div>

        </a>

    </nav>

</div>