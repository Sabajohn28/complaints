<?php

require_once __DIR__ . '/../includes/admin_auth.php';
requireAdmin();

require_once __DIR__ . '/../config/database.php';

/* =====================================================
   FILTER INPUTS
===================================================== */

$status = $_GET['status'] ?? 'all';
$from   = $_GET['from'] ?? null;
$to     = $_GET['to'] ?? null;

/* =====================================================
   BASE QUERY
===================================================== */

$query = "
    SELECT c.*, u.full_name, cat.name AS category_name
    FROM complaints c
    LEFT JOIN users u ON c.user_id = u.id
    LEFT JOIN categories cat ON c.category_id = cat.id
    WHERE 1=1
";

$params = [];

/* STATUS FILTER */
if ($status !== 'all') {
    $query .= " AND c.status = :status ";
    $params[':status'] = $status;
}

/* DATE FILTER */
if ($from) {
    $query .= " AND DATE(c.created_at) >= :from ";
    $params[':from'] = $from;
}

if ($to) {
    $query .= " AND DATE(c.created_at) <= :to ";
    $params[':to'] = $to;
}

$query .= " ORDER BY c.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =====================================================
   MONTHLY TREND (FOR CHART)
===================================================== */

$trend = $pdo->query("
    SELECT MONTH(created_at) m, COUNT(*) t
    FROM complaints
    GROUP BY MONTH(created_at)
    ORDER BY MONTH(created_at)
")->fetchAll(PDO::FETCH_ASSOC);

$months = [];
$counts = [];

foreach ($trend as $t) {
    $months[] = date("M", mktime(0,0,0,$t['m'],1));
    $counts[] = $t['t'];
}

/* =====================================================
   CATEGORY HEATMAP
===================================================== */

$heat = $pdo->query("
    SELECT cat.name, COUNT(c.id) as total
    FROM categories cat
    LEFT JOIN complaints c ON c.category_id = cat.id
    GROUP BY cat.id
")->fetchAll(PDO::FETCH_ASSOC);

/* =====================================================
   SIMPLE RISK DETECTION
===================================================== */

$last3 = array_slice($counts, -3);
$prev3 = array_slice($counts, -6, 3);

$avgLast = count($last3) ? array_sum($last3)/count($last3) : 0;
$avgPrev = count($prev3) ? array_sum($prev3)/count($prev3) : 0;

$trendPercent = ($avgPrev > 0)
    ? (($avgLast - $avgPrev) / $avgPrev) * 100
    : 0;

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Reports</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>

.admin-content {
    margin-top: 120px;
    padding: 20px;
    width: 100%;
    transition: 0.3s ease;
}

@media (max-width:768px){
    .admin-content{
        margin-top:140px;
        padding:15px;
    }
}

.card-box{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

.heat-red{color:red;font-weight:bold;}
.heat-orange{color:orange;font-weight:bold;}
.heat-green{color:green;font-weight:bold;}

</style>

</head>

<body>

<?php include __DIR__ . '/../includes/admin_header.php'; ?>
<?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>

<div class="admin-content">

<!-- TITLE -->
<div class="d-flex justify-content-between mb-3">
    <h4>Reports & Analytics</h4>
</div>

<!-- FILTERS -->
<form method="GET" class="row g-2 mb-3">

    <div class="col-md-3">
        <select name="status" class="form-control">
            <option value="all">All</option>
            <option value="pending" <?= $status=='pending'?'selected':'' ?>>Pending</option>
            <option value="in_review" <?= $status=='in_review'?'selected':'' ?>>In Review</option>
            <option value="resolved" <?= $status=='resolved'?'selected':'' ?>>Resolved</option>
        </select>
    </div>

    <div class="col-md-3">
        <input type="date" name="from" class="form-control" value="<?= $from ?>">
    </div>

    <div class="col-md-3">
        <input type="date" name="to" class="form-control" value="<?= $to ?>">
    </div>

    <div class="col-md-3">
        <button class="btn btn-primary w-100">Filter</button>
    </div>

</form>

<!-- EXPORT -->
<a class="btn btn-danger mb-3"
   href="export_reports.php?status=<?= $status ?>&from=<?= $from ?>&to=<?= $to ?>">
   Export PDF
</a>

<!-- RISK ALERT -->
<?php if ($trendPercent > 15): ?>
<div class="alert alert-danger">
    ⚠️ High Risk: Complaints increased by <?= round($trendPercent) ?>%
</div>
<?php elseif ($trendPercent > 0): ?>
<div class="alert alert-warning">
    📊 Moderate increase (+<?= round($trendPercent) ?>%)
</div>
<?php else: ?>
<div class="alert alert-success">
    ✅ Complaint trend is stable
</div>
<?php endif; ?>

<!-- TABLE -->
<div class="card-box mb-4">
<table class="table table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Category</th>
            <th>Title</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
    <?php foreach($reports as $r): ?>
        <tr>
            <td><?= $r['tracking_id'] ?></td>
            <td><?= htmlspecialchars($r['full_name']) ?></td>
            <td><?= htmlspecialchars($r['category_name']) ?></td>
            <td><?= htmlspecialchars($r['title']) ?></td>
            <td><?= ucfirst($r['status']) ?></td>
            <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<!-- CHART -->
<div class="card-box mb-4">
    <h5>Monthly Trends</h5>
    <canvas id="trendChart"></canvas>
</div>

<!-- HEATMAP -->
<div class="card-box">
    <h5>Category Heatmap</h5>

    <?php foreach($heat as $h): ?>
        <div>
            <?= $h['name'] ?> :
            <span class="
                <?= $h['total'] > 30 ? 'heat-red' :
                   ($h['total'] > 10 ? 'heat-orange' : 'heat-green') ?>
            ">
                <?= $h['total'] ?>
            </span>
        </div>
    <?php endforeach; ?>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById("trendChart"), {
    type: 'line',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
            label: 'Complaints',
            data: <?= json_encode($counts) ?>,
            borderColor: '#0d6efd',
            fill: true
        }]
    }
});
</script>

<script src="<?= BASE_URL ?>/assets/js/script.js"></script>

</body>
</html>