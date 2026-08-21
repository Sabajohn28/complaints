```php
<?php

require_once __DIR__ . '/../includes/admin_auth.php';
requireAdmin();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/config.php';

/* =====================================================
   FETCH PENDING COMPLAINTS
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
    WHERE c.status = 'pending'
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

<title>Pending Complaints</title>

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

    overflow-x:hidden;
}

/* =====================================================
   PAGE CONTENT
===================================================== */

.page-content{

    margin-top:30px;

    padding:25px;

    width:100%;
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

    border-radius:15px;

    box-shadow:0 4px 15px rgba(0,0,0,0.05);

    overflow:hidden;
}

.table-card .card-header{

    background:#fff;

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

    background:#fff3cd;

    color:#856404;
}

/* =====================================================
   MOBILE
===================================================== */

@media(max-width:768px){

    .page-content{

        margin-top:140px;

        padding:15px;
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

<!-- PAGE CONTENT -->
<div class="page-content">

    <!-- TOP -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="page-title">

            <i class="fas fa-clock text-warning"></i>

            Pending Complaints

        </h2>

    </div>

    <!-- TABLE -->
    <div class="table-card">

        <div class="card-header">

            <h5 class="mb-0">

                Complaints Awaiting Review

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
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php if(count($complaints) > 0): ?>

                    <?php foreach($complaints as $c): ?>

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

                                <span class="status-badge">

                                    Pending

                                </span>

                            </td>

                            <td>

                                <?= date('d M Y', strtotime($c['created_at'])) ?>

                            </td>

                            <td>

                                <a href="view_complaint.php?id=<?= $c['id'] ?>"
                                   class="btn btn-sm btn-primary">

                                    View

                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="7" class="text-center text-muted">

                            No pending complaints found

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="<?= BASE_URL ?>/assets/js/script.js"></script>

</body>
</html>

