<?php

require_once __DIR__ . '/../includes/auth.php';
requireStudent();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =========================
   HELPER FUNCTIONS
========================= */

function analyzeSentiment($text)
{
    $score = 0;
    $lower = strtolower($text);

    $positiveWords = ['good','great','excellent','happy','satisfied','love','positive'];
    $negativeWords = ['bad','poor','terrible','angry','issue','problem','complaint','hate'];

    foreach ($positiveWords as $w) {
        if (strpos($lower, $w) !== false) $score++;
    }

    foreach ($negativeWords as $w) {
        if (strpos($lower, $w) !== false) $score--;
    }

    return [
        'score' => $score,
        'label' => $score > 0 ? 'positive' : ($score < 0 ? 'negative' : 'neutral')
    ];
}

function generateTrackingId()
{
    return strtoupper(bin2hex(random_bytes(4))) . '-' . strtoupper(bin2hex(random_bytes(2)));
}

function sendNotification($pdo, $userId, $title, $message, $complaintId = null)
{
    if (!$userId) return; // IMPORTANT FIX: avoid anonymous crash

    $stmt = $pdo->prepare("
        INSERT INTO notifications (user_id, title, message, complaint_id, created_at)
        VALUES (?, ?, ?, ?, NOW())
    ");

    $stmt->execute([$userId, $title, $message, $complaintId]);
}

/* =========================
   FETCH CATEGORY
========================= */

$categories = $pdo->query("SELECT id, name, icon FROM categories")->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   PROCESS FORM
========================= */

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $category_id  = $_POST['category_id'] ?? null;
    $title        = trim($_POST['title'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $anonymous    = isset($_POST['is_anonymous']) ? 1 : 0;

    /* VALIDATION */
    if (!$category_id || !$title || !$description) {
        $error = "All fields are required";
    } else {

        $sentiment = analyzeSentiment($description);
        $tracking_id = generateTrackingId();

        /* =========================
           USER LOGIC FIX
        ========================= */

        $user_id = $anonymous ? null : ($_SESSION['user_id'] ?? null);

        /* =========================
           INSERT COMPLAINT
        ========================= */

        $stmt = $pdo->prepare("
            INSERT INTO complaints
            (tracking_id, user_id, category_id, title, description, is_anonymous, sentiment_score, sentiment_label, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ");

        $ok = $stmt->execute([
            $tracking_id,
            $user_id,
            $category_id,
            $title,
            $description,
            $anonymous,
            $sentiment['score'],
            $sentiment['label']
        ]);

        if ($ok) {

            $complaintId = $pdo->lastInsertId();

            /* =========================
               TRACKING HISTORY
            ========================= */

            $pdo->prepare("
                INSERT INTO tracking_history (complaint_id, status, notes)
                VALUES (?, 'pending', 'Complaint submitted')
            ")->execute([$complaintId]);

            /* =========================
               NOTIFICATION FIX
            ========================= */

            if ($user_id) {
                sendNotification(
                    $pdo,
                    $user_id,
                    "Complaint Submitted",
                    "Your complaint has been received. Tracking ID: $tracking_id",
                    $complaintId
                );
            }

            $success = "Complaint submitted successfully. Tracking ID: $tracking_id";

        } else {
            $error = "Failed to submit complaint";
        }
    }
}

/* =========================
   UNREAD COUNT (SAFE)
========================= */

$unreadCount = 0;

if (!empty($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM notifications 
        WHERE user_id = ? AND is_read = 0
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $unreadCount = $stmt->fetchColumn();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Complaint - MUST Complaint System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <div class="container-fluid" style="margin-top: 90px;">
        <div class="row">
            <!-- Sidebar -->
            <?php include __DIR__ . '/../includes/sidebar.php'; ?>
            
            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <h2 class="mb-4"><i class="fas fa-plus-circle"></i> Submit New Complaint/Suggestion</h2>
                
                <?php if($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Complaint Form</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="" id="complaintForm">
                                    <div class="mb-3">
                                        <label class="form-label d-block mb-2">Category *</label>
                                        <div class="row g-2">
                                            <?php foreach($categories as $cat): ?>
                                                <div class="col-md-6">
                                                    <div class="form-check border rounded p-3 h-100">
                                                        <input class="form-check-input" type="radio" name="category_id" id="category_<?php echo $cat['id']; ?>" value="<?php echo $cat['id']; ?>" required>
                                                        <label class="form-check-label d-flex align-items-center" for="category_<?php echo $cat['id']; ?>">
                                                            <i class="<?php echo htmlspecialchars($cat['icon']); ?> fa-fw me-2"></i>
                                                            <?php echo htmlspecialchars($cat['name']); ?>
                                                        </label>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Title *</label>
                                        <input type="text" name="title" class="form-control" placeholder="Brief summary of your issue" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Description *</label>
                                        <textarea name="description" rows="8" class="form-control" placeholder="Please provide detailed information about your complaint or suggestion..." required></textarea>
                                        <small class="text-muted">Be specific and include relevant details to help us address your concern effectively.</small>
                                    </div>
                                    
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" name="is_anonymous" id="is_anonymous" class="form-check-input" value="1">
                                        <label class="form-check-label" for="is_anonymous">
                                            <i class="fas fa-user-secret"></i> Submit Anonymously (We won't reveal your identity)
                                        </label>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane"></i> Submit Complaint
                                    </button>
                                    <button type="reset" class="btn btn-secondary">Clear Form</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Guidelines</h6>
                            </div>
                            <div class="card-body small">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-check-circle text-success"></i> Be clear and concise</li>
                                    <li class="mb-2"><i class="fas fa-check-circle text-success"></i> Provide evidence if possible</li>
                                    <li class="mb-2"><i class="fas fa-check-circle text-success"></i> Avoid abusive language</li>
                                    <li class="mb-2"><i class="fas fa-check-circle text-success"></i> One issue per complaint</li>
                                    <li><i class="fas fa-check-circle text-success"></i> Keep your tracking ID safe</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="card">
                            <div class="card-header bg-warning">
                                <h6 class="mb-0"><i class="fas fa-clock"></i> Response Time</h6>
                            </div>
                            <div class="card-body small">
                                <p>Response times by category:</p>
                                <ul>
                                    <li>Urgent issues: 24-48 hours</li>
                                    <li>Academic: 3-5 days</li>
                                    <li>Others: 5-7 days</li>
                                </ul>
                            </div>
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