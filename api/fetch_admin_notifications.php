<?php

require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {

    echo json_encode([
        'success' => false
    ]);

    exit();
}

$user_id = $_SESSION['user_id'];

/* =====================================================
   FETCH NOTIFICATIONS
===================================================== */

$stmt = $pdo->prepare("
    SELECT *
    FROM notifications
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 10
");

$stmt->execute([$user_id]);

$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =====================================================
   UNREAD COUNT
===================================================== */

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM notifications
    WHERE user_id = ?
    AND is_read = 0
");

$stmt->execute([$user_id]);

$unreadCount = $stmt->fetchColumn();

/* =====================================================
   RETURN JSON
===================================================== */

echo json_encode([
    'success' => true,
    'unread' => $unreadCount,
    'notifications' => $notifications
]);