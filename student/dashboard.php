<?php
require_once __DIR__ . '/../includes/auth.php';
requireStudent();
require_once __DIR__ . '/../includes/functions.php';

$user = getCurrentUser($pdo);

// stats
$stmt = $pdo->prepare("
    SELECT 
        COUNT(*) as total_complaints,
        SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status='resolved' THEN 1 ELSE 0 END) as resolved,
        SUM(CASE WHEN status='in_review' THEN 1 ELSE 0 END) as in_review
    FROM complaints
    WHERE user_id = ?
");

$stmt->execute([$_SESSION['user_id']]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

// recent complaints
$stmt = $pdo->prepare("
    SELECT c.*, cat.name as category_name
    FROM complaints c
    JOIN categories cat ON c.category_id = cat.id
    WHERE c.user_id = ?
    ORDER BY c.created_at DESC
    LIMIT 5
");

$stmt->execute([$_SESSION['user_id']]);
$recentComplaints = $stmt->fetchAll(PDO::FETCH_ASSOC);

$unreadCount = getUnreadNotificationCount($pdo, $_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<?php require_once __DIR__ . '/../includes/student_subheader.php'; ?>
<div class="container-fluid">

    <!-- MAIN CONTENT -->
    <div class="p-4">

        <h2 class="mb-4">Dashboard</h2>

        <div class="row g-3">

            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h6>Total</h6>
                        <h2><?= $stats['total_complaints'] ?? 0 ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h6>Pending</h6>
                        <h2><?= $stats['pending'] ?? 0 ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h6>In Review</h6>
                        <h2><?= $stats['in_review'] ?? 0 ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6>Resolved</h6>
                        <h2><?= $stats['resolved'] ?? 0 ?></h2>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>

</body>
</html>