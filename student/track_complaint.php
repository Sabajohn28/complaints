<?php 
require_once __DIR__ . '/../includes/auth.php';
requireStudent();
require_once __DIR__ . '/../includes/functions.php';

$complaint = null;
$history = [];
$trackingId = $_GET['id'] ?? $_POST['tracking_id'] ?? '';

if (!empty($trackingId)) {
    $stmt = $pdo->prepare("SELECT c.*, cat.name as category_name, cat.icon 
        FROM complaints c 
        JOIN categories cat ON c.category_id = cat.id 
        WHERE c.tracking_id = ? AND (c.user_id = ? OR c.is_anonymous = 0)");
    $stmt->execute([$trackingId, $_SESSION['user_id']]);
    $complaint = $stmt->fetch();
    
    if ($complaint) {
        $stmt = $pdo->prepare("SELECT * FROM tracking_history WHERE complaint_id = ? ORDER BY created_at DESC");
        $stmt->execute([$complaint['id']]);
        $history = $stmt->fetchAll();
    }
}

$unreadCount = getUnreadNotificationCount($pdo, $_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Track Complaint - MUST Complaint System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}
.timeline::before {
    content: '';
    position: absolute;
    left: 10px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}
.timeline-item {
    position: relative;
    margin-bottom: 25px;
}
.timeline-item::before {
    content: '';
    position: absolute;
    left: -24px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #667eea;
    border: 2px solid white;
    box-shadow: 0 0 0 2px #667eea;
}
</style>
</head>

<body>

<!-- ✅ HEADER -->
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="container-fluid">
<div class="row">

    <!-- ✅ SIDEBAR -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <!-- ✅ MAIN CONTENT -->
    <div class="col-md-10 p-4">

        <h2 class="mb-4"><i class="fas fa-search"></i> Track Complaint Status</h2>

        <!-- SEARCH -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-8">
                            <input type="text" name="tracking_id" class="form-control form-control-lg"
                                   placeholder="Enter Tracking ID"
                                   value="<?php echo htmlspecialchars($trackingId); ?>">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                Track Complaint
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?php if($complaint): ?>

        <!-- DETAILS -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                Complaint: <?php echo $complaint['tracking_id']; ?>
            </div>

            <div class="card-body">
                <p><strong>Title:</strong> <?php echo htmlspecialchars($complaint['title']); ?></p>
                <p><strong>Category:</strong> <?php echo $complaint['category_name']; ?></p>
                <p><strong>Status:</strong> <?php echo getStatusBadge($complaint['status']); ?></p>
                <p><strong>Date:</strong> <?php echo date('d M Y', strtotime($complaint['created_at'])); ?></p>
            </div>
        </div>

        <!-- TIMELINE -->
        <div class="card">
            <div class="card-header bg-secondary text-white">
                Timeline
            </div>

            <div class="card-body">
                <div class="timeline">
                    <?php foreach($history as $event): ?>
                        <div class="timeline-item">
                            <strong><?php echo $event['status']; ?></strong>
                            <small class="text-muted d-block">
                                <?php echo date('d M Y H:i', strtotime($event['created_at'])); ?>
                            </small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <?php elseif($trackingId): ?>

        <div class="alert alert-danger">
            No complaint found for this Tracking ID
        </div>

        <?php endif; ?>

    </div>
</div>
</div>

<!-- ✅ REQUIRED JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>

</body>
</html>