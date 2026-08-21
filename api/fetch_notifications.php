<?php
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =====================================================
   SECURITY CHECK
===================================================== */
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Unauthorized"
    ]);
    exit();
}

$user_id = $_SESSION['user_id'];

try {

    /* =====================================================
       COUNT UNREAD NOTIFICATIONS
    ===================================================== */
    $stmt = $pdo->prepare("
        SELECT COUNT(*) AS unread
        FROM notifications
        WHERE user_id = ?
        AND is_read = 0
    ");
    $stmt->execute([$user_id]);
    $unread = $stmt->fetch(PDO::FETCH_ASSOC)['unread'] ?? 0;

    /* =====================================================
       FETCH LATEST NOTIFICATIONS (OPTIONAL)
    ===================================================== */
    $stmt = $pdo->prepare("
        SELECT id, title, message, created_at, is_read
        FROM notifications
        WHERE user_id = ?
        ORDER BY created_at DESC
        LIMIT 5
    ");
    $stmt->execute([$user_id]);
    $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /* =====================================================
       RESPONSE (JSON FOR AJAX)
    ===================================================== */
    echo json_encode([
        "success" => true,
        "unread" => (int)$unread,
        "notifications" => $notifications
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => "Server error"
    ]);
}
?>