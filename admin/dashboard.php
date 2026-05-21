<?php

require_once __DIR__ . '/../includes/admin_auth.php';
requireAdmin();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

/* =========================
   ADMIN INFO
========================= */

$stmt = $pdo->prepare("
    SELECT *
    FROM users
    WHERE id = ?
");

$stmt->execute([$_SESSION['user_id']]);

$admin = $stmt->fetch(PDO::FETCH_ASSOC);

/* =========================
   UNREAD NOTIFICATIONS
========================= */

$unreadCount = 0;

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM notifications
    WHERE is_read = 0
");

$stmt->execute();

$unreadCount = $stmt->fetchColumn();

/* =========================
   DASHBOARD STATS
========================= */

$total = $pdo
    ->query("SELECT COUNT(*) FROM complaints")
    ->fetchColumn();

$pending = $pdo
    ->query("SELECT COUNT(*) FROM complaints WHERE status='pending'")
    ->fetchColumn();

$in_review = $pdo
    ->query("SELECT COUNT(*) FROM complaints WHERE status='in_review'")
    ->fetchColumn();

$resolved = $pdo
    ->query("SELECT COUNT(*) FROM complaints WHERE status='resolved'")
    ->fetchColumn();

/* =========================
   RECENT COMPLAINTS
========================= */

$stmt = $pdo->query("
    SELECT
        c.*,
        u.full_name,
        cat.name AS category_name
    FROM complaints c
    LEFT JOIN users u
        ON c.user_id = u.id
    LEFT JOIN categories cat
        ON c.category_id = cat.id
    ORDER BY c.created_at DESC
    LIMIT 5
");

$recent = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
    Admin Dashboard
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<link rel="stylesheet"
href="../assets/css/style.css">

<style>

/* =========================
   BODY
========================= */

body{

    background:#f4f6f9;

    font-family:'Segoe UI',sans-serif;
}

/* =========================
   MAIN CONTENT
========================= */

.main-content{

      margin-top:30px;
        padding:20px;
        margin-left: 70px;
}

/* =========================
   PAGE TITLE
========================= */

.page-title{

    font-size:28px;

    font-weight:700;

    color:#0d1b4c;
}

/* =========================
   CARDS
========================= */

.stat-card{

    border:none;

    border-radius:15px;

    overflow:hidden;

    color:white;

    transition:0.3s;
}

.stat-card:hover{

    transform:translateY(-3px);
}

.stat-card .card-body{

    padding:25px;
}

.stat-card h6{

    opacity:0.9;

    margin-bottom:10px;
}

.stat-card h2{

    font-size:35px;

    font-weight:bold;
}

/* COLORS */

.bg-blue{

    background:linear-gradient(135deg,#0d6efd,#0056b3);
}

.bg-orange{

    background:linear-gradient(135deg,#fd7e14,#d95f02);
}

.bg-purple{

    background:linear-gradient(135deg,#6f42c1,#59359c);
}

.bg-green{

    background:linear-gradient(135deg,#198754,#146c43);
}

/* =========================
   TABLE CARD
========================= */

.table-card{

    border:none;

    border-radius:15px;

    overflow:hidden;

    box-shadow:0 4px 15px rgba(0,0,0,0.05);
}

.table-card .card-header{

    background:white;

    border-bottom:1px solid #eee;

    padding:18px 20px;
}

/* =========================
   STATUS BADGES
========================= */

.status-badge{

    padding:6px 10px;

    border-radius:20px;

    font-size:12px;

    font-weight:600;
}

.pending{

    background:#fff3cd;

    color:#856404;
}

.in_review{

    background:#d1ecf1;

    color:#0c5460;
}

.resolved{

    background:#d4edda;

    color:#155724;
}

/* =========================
   MOBILE
========================= */

@media(max-width:768px){

    .main-content{

        padding:85px 15px 20px 15px;
    }

    .page-title{

        font-size:22px;
    }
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

    <!-- TOP -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="page-title">

                <i class="fas fa-user-shield"></i>

                Admin Dashboard

            </h2>

            <small class="text-muted">

                Welcome back,
                <?= htmlspecialchars($admin['full_name']) ?>

            </small>

        </div>

    </div>

    <!-- STATS -->
    <div class="row g-4 mb-4">

        <!-- TOTAL -->

        <div class="col-md-3">

            <div class="card stat-card bg-blue">

                <div class="card-body">

                    <h6>Total Complaints</h6>

                    <h2><?= $total ?></h2>

                    <i class="fas fa-folder-open fa-2x opacity-50"></i>

                </div>

            </div>

        </div>

        <!-- PENDING -->

        <div class="col-md-3">

            <div class="card stat-card bg-orange">

                <div class="card-body">

                    <h6>Pending</h6>

                    <h2><?= $pending ?></h2>

                    <i class="fas fa-clock fa-2x opacity-50"></i>

                </div>

            </div>

        </div>

        <!-- REVIEW -->

        <div class="col-md-3">

            <div class="card stat-card bg-purple">

                <div class="card-body">

                    <h6>In Review</h6>

                    <h2><?= $in_review ?></h2>

                    <i class="fas fa-search fa-2x opacity-50"></i>

                </div>

            </div>

        </div>

        <!-- RESOLVED -->

        <div class="col-md-3">

            <div class="card stat-card bg-green">

                <div class="card-body">

                    <h6>Resolved</h6>

                    <h2><?= $resolved ?></h2>

                    <i class="fas fa-check-circle fa-2x opacity-50"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- RECENT COMPLAINTS -->

    <div class="card table-card">

        <div class="card-header">

            <h5 class="mb-0">

                <i class="fas fa-list"></i>

                Recent Complaints

            </h5>

        </div>

        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>Tracking ID</th>
                        <th>Student</th>
                        <th>Category</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Date</th>

                    </tr>

                </thead>

                <tbody>

                <?php foreach ($recent as $c): ?>

                    <tr>

                        <td>

                            <code>

                                <?= $c['tracking_id'] ?>

                            </code>

                        </td>

                        <td>

                            <?= htmlspecialchars($c['full_name'] ?? 'Anonymous') ?>

                        </td>

                        <td>

                            <?= htmlspecialchars($c['category_name']) ?>

                        </td>

                        <td>

                            <?= htmlspecialchars($c['title']) ?>

                        </td>

                        <td>

                            <span class="status-badge <?= $c['status'] ?>">

                                <?= ucfirst($c['status']) ?>

                            </span>

                        </td>

                        <td>

                            <?= date('d M Y', strtotime($c['created_at'])) ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="<?= BASE_URL ?>/assets/js/script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>