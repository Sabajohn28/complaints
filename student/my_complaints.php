<?php
// student/dashboard.php

require_once __DIR__ . '/../includes/auth.php';
requireStudent();

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/config.php';

/* =====================================================
   CURRENT USER
===================================================== */

$user = null;

if (isset($_SESSION['user_id'])) {

    $stmt = $pdo->prepare("
        SELECT *
        FROM users
        WHERE id = ?
    ");

    $stmt->execute([$_SESSION['user_id']]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}

/* =====================================================
   GET STATISTICS
===================================================== */

$stmt = $pdo->prepare("
    SELECT 
        COUNT(*) as total_complaints,

        SUM(
            CASE 
                WHEN status = 'pending'
                THEN 1
                ELSE 0
            END
        ) as pending,

        SUM(
            CASE 
                WHEN status = 'resolved'
                THEN 1
                ELSE 0
            END
        ) as resolved,

        SUM(
            CASE 
                WHEN status = 'in_review'
                THEN 1
                ELSE 0
            END
        ) as in_review

    FROM complaints

    WHERE user_id = ?
");

$stmt->execute([$_SESSION['user_id']]);

$stats = $stmt->fetch(PDO::FETCH_ASSOC);

/* =====================================================
   RECENT COMPLAINTS
===================================================== */

$stmt = $pdo->prepare("
    SELECT 
        c.*,
        cat.name as category_name

    FROM complaints c

    JOIN categories cat
        ON c.category_id = cat.id

    WHERE c.user_id = ?

    ORDER BY c.created_at DESC

    LIMIT 5
");

$stmt->execute([$_SESSION['user_id']]);

$recentComplaints = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =====================================================
   UNREAD NOTIFICATIONS
===================================================== */

$unreadCount = getUnreadNotificationCount(
    $pdo,
    $_SESSION['user_id']
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
    Student Dashboard - MUST Complaint System
</title>

<!-- BOOTSTRAP -->
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
>

<!-- FONT AWESOME -->
<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
>

<!-- MAIN CSS -->
<link
    rel="stylesheet"
    href="<?= BASE_URL ?>/assets/css/style.css"
>

<style>

/* =====================================================
   BODY
===================================================== */

body{

    background:#f4f6f9;

    overflow-x:hidden;
}

/* =====================================================
   MAIN CONTENT
===================================================== */

.main-content{

    padding:25px;
    margin-left: 30px;
    margin-right: 30px;

    margin-top:80px;
}

/* =====================================================
   STAT CARDS
===================================================== */

.stat-card{

    border:none;

    border-radius:15px;

    box-shadow:0 4px 15px rgba(0,0,0,0.08);

    transition:0.3s;
}

.stat-card:hover{

    transform:translateY(-3px);
}

/* =====================================================
   TABLE CARD
===================================================== */

.card{

    border:none;

    border-radius:15px;

    box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

.card-header{

    border-bottom:none;

    border-radius:15px 15px 0 0 !important;
}

/* =====================================================
   MOBILE
===================================================== */

@media(max-width:768px){

    .main-content{

        padding:15px;
    }

    h2{

        font-size:22px;
    }
}

</style>

</head>

<body>

<!-- =====================================================
     HEADER
===================================================== -->

<?php include __DIR__ . '/../includes/header.php'; ?>

<!-- =====================================================
     SIDEBAR
===================================================== -->

<?php include __DIR__ . '/../includes/sidebar.php'; ?>

<!-- =====================================================
     MAIN CONTENT
===================================================== -->

<div class="main-content">

    <!-- PAGE TITLE -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="mb-1">

                <i class="fas fa-tachometer-alt text-primary"></i>

                Student Dashboard

            </h2>

            <small class="text-muted">

                Welcome back,
                <?= htmlspecialchars($user['full_name']) ?>

            </small>

        </div>

    </div>

    <!-- =====================================================
         STATISTICS
    ===================================================== -->

    <div class="row g-4 mb-4">

        <!-- TOTAL -->

        <div class="col-md-3 col-sm-6">

            <div class="card stat-card bg-primary text-white">

                <div class="card-body">

                    <h6>Total Complaints</h6>

                    <h2>

                        <?= $stats['total_complaints'] ?? 0 ?>

                    </h2>

                </div>

            </div>

        </div>

        <!-- PENDING -->

        <div class="col-md-3 col-sm-6">

            <div class="card stat-card bg-warning text-white">

                <div class="card-body">

                    <h6>Pending</h6>

                    <h2>

                        <?= $stats['pending'] ?? 0 ?>

                    </h2>

                </div>

            </div>

        </div>

        <!-- IN REVIEW -->

        <div class="col-md-3 col-sm-6">

            <div class="card stat-card bg-info text-white">

                <div class="card-body">

                    <h6>In Review</h6>

                    <h2>

                        <?= $stats['in_review'] ?? 0 ?>

                    </h2>

                </div>

            </div>

        </div>

        <!-- RESOLVED -->

        <div class="col-md-3 col-sm-6">

            <div class="card stat-card bg-success text-white">

                <div class="card-body">

                    <h6>Resolved</h6>

                    <h2>

                        <?= $stats['resolved'] ?? 0 ?>

                    </h2>

                </div>

            </div>

        </div>

    </div>

    <!-- =====================================================
         RECENT COMPLAINTS
    ===================================================== -->

    <div class="card">

        <div class="card-header bg-white">

            <h5 class="mb-0">

                <i class="fas fa-folder-open text-primary"></i>

                Recent Complaints

            </h5>

        </div>

        <div class="card-body">

            <?php if(count($recentComplaints) > 0): ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>

                            <tr>

                                <th>Tracking ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach($recentComplaints as $complaint): ?>

                            <tr>

                                <td>

                                    <code>

                                        <?= $complaint['tracking_id'] ?>

                                    </code>

                                </td>

                                <td>

                                    <?= htmlspecialchars($complaint['title']) ?>

                                </td>

                                <td>

                                    <?= htmlspecialchars($complaint['category_name']) ?>

                                </td>

                                <td>

                                    <?= getStatusBadge($complaint['status']) ?>

                                </td>

                                <td>

                                    <?= date(
                                        'd M Y',
                                        strtotime($complaint['created_at'])
                                    ) ?>

                                </td>

                                <td>

                                    <a
                                        href="track_complaint.php?id=<?= $complaint['tracking_id'] ?>"
                                        class="btn btn-sm btn-primary"
                                    >

                                        View

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="text-center py-5">

                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>

                    <h5>No complaints submitted yet</h5>

                    <p class="text-muted">

                        Start by submitting your first complaint.

                    </p>

                    <a
                        href="submit_complaint.php"
                        class="btn btn-primary"
                    >

                        <i class="fas fa-plus-circle"></i>

                        Submit Complaint

                    </a>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<!-- =====================================================
     OVERLAY FOR SIDEBAR
===================================================== -->

<div
    class="sidebar-overlay"
    id="sidebarOverlay"
></div>

<!-- =====================================================
     BOOTSTRAP JS
===================================================== -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- =====================================================
     MAIN JS
===================================================== -->

<script src="<?= BASE_URL ?>/assets/js/script.js"></script>

</body>
</html>