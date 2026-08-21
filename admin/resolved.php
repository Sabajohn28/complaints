<?php

require_once __DIR__ . '/../includes/admin_auth.php';
requireAdmin();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/config.php';

/* =====================================================
   FETCH RESOLVED COMPLAINTS
===================================================== */

$stmt = $pdo->prepare("
    SELECT 
        c.*,
        u.full_name,
        cat.name AS category_name
    FROM complaints c
    LEFT JOIN users u
        ON c.user_id = u.id
    LEFT JOIN categories cat
        ON c.category_id = cat.id
    WHERE c.status = 'resolved'
    ORDER BY c.created_at DESC
");

$stmt->execute();

$complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Resolved Complaints</title>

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
    margin-top:-100px;

    padding:150px 25px 30px;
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
   TABLE CARD
===================================================== */

.table-card{

    background:#fff;

    border:none;

    border-radius:15px;

    overflow:hidden;

    box-shadow:0 4px 15px rgba(0,0,0,0.06);
}

.table-card .card-header{

    background:white;

    padding:18px 20px;

    border-bottom:1px solid #eee;
}

/* =====================================================
   STATUS BADGE
===================================================== */

.status-badge{

    padding:6px 12px;

    border-radius:20px;

    font-size:12px;

    font-weight:600;

    display:inline-block;
}

.resolved{

    background:#d4edda;

    color:#155724;
}

/* =====================================================
   BUTTONS
===================================================== */

.btn-view{

    border-radius:8px;

    padding:6px 12px;
}

/* =====================================================
   MOBILE
===================================================== */

@media(max-width:768px){

    .main-content{

        margin-left:0px;

        padding:145px 15px 20px;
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

    <!-- PAGE HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="page-title">

                <i class="fas fa-check-circle text-success"></i>

                Resolved Complaints

            </h2>

            <small class="text-muted">

                Successfully resolved complaints

            </small>

        </div>

        <span class="badge bg-success fs-6">

            <?= count($complaints) ?> Complaint(s)

        </span>

    </div>

    <!-- TABLE -->

    <div class="card table-card">

        <div class="card-header">

            <h5 class="mb-0">

                <i class="fas fa-list"></i>

                Resolved Complaints List

            </h5>

        </div>

        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th>Tracking ID</th>
                        <th>Student</th>
                        <th>Category</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php if(count($complaints) > 0): ?>

                    <?php foreach($complaints as $c): ?>

                        <tr>

                            <td>

                                <code>

                                    <?= htmlspecialchars($c['tracking_id']) ?>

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

                                <span class="status-badge resolved">

                                    Resolved

                                </span>

                            </td>

                            <td>

                                <?= date('d M Y', strtotime($c['created_at'])) ?>

                            </td>

                            <td>

                                <a href="view_complaint.php?id=<?= $c['id'] ?>"
                                   class="btn btn-success btn-sm btn-view">

                                    <i class="fas fa-eye"></i>

                                    View

                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="7" class="text-center py-4">

                            <i class="fas fa-info-circle text-muted"></i>

                            No resolved complaints found

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="<?= BASE_URL ?>/assets/js/script.js"></script>

</body>
</html>