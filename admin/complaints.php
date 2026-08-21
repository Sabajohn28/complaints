<?php
require_once __DIR__ . '/../includes/admin_auth.php';
requireAdmin();

require_once __DIR__ . '/../config/database.php';

/* =========================
   FILTER
========================= */
$status = $_GET['status'] ?? 'all';

$sql = "
    SELECT c.*, u.full_name, cat.name AS category_name
    FROM complaints c
    LEFT JOIN users u ON c.user_id = u.id
    LEFT JOIN categories cat ON c.category_id = cat.id
";

if ($status !== 'all') {
    $sql .= " WHERE c.status = :status";
}

$sql .= " ORDER BY c.created_at DESC";

$stmt = $pdo->prepare($sql);

if ($status !== 'all') {
    $stmt->bindValue(':status', $status);
}

$stmt->execute();
$complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Complaints</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
<!-- HEADER -->
<?php include __DIR__ . '/../includes/admin_header.php'; ?>

<!-- SIDEBAR -->
<?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>

<div class="container-fluid p-4">

    <h3 class="mb-3">Complaint Management</h3>

    <!-- FILTER BUTTONS -->
    <div class="mb-3">
        <a href="?status=all" class="btn btn-secondary btn-sm">All</a>
        <a href="?status=pending" class="btn btn-warning btn-sm">Pending</a>
        <a href="?status=in_review" class="btn btn-info btn-sm">In Review</a>
        <a href="?status=resolved" class="btn btn-success btn-sm">Resolved</a>
    </div>

    <!-- TABLE -->
    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Category</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($complaints as $c): ?>
                    <tr>
                        <td><code><?= $c['tracking_id'] ?></code></td>
                        <td><?= htmlspecialchars($c['full_name'] ?? 'Anonymous') ?></td>
                        <td><?= htmlspecialchars($c['category_name']) ?></td>
                        <td><?= htmlspecialchars($c['title']) ?></td>

                        <td>
                            <span class="badge bg-<?=
                                $c['status'] == 'pending' ? 'warning' :
                                ($c['status'] == 'in_review' ? 'info' : 'success')
                            ?>">
                                <?= ucfirst($c['status']) ?>
                            </span>
                        </td>

                        <td><?= date('d M Y', strtotime($c['created_at'])) ?></td>

                        <td>
                            <a href="view_complaint.php?id=<?= $c['id'] ?>"
                               class="btn btn-sm btn-primary">
                               View
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>

            </table>

        </div>
    </div>

</div>
<script src="<?= BASE_URL ?>/assets/js/script.js"></script>
</body>
</html>