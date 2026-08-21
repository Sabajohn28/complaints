<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /PROJECT/auth/login.php");
        exit();
    }
}

function requireRole($roles = []) {

    requireLogin();

    if (!is_array($roles)) {
        $roles = [$roles];
    }

    if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], $roles)) {
        // NO unauthorized.php (we stop redirect loop issue)
        http_response_code(403);
        exit("403 - Unauthorized Access");
    }
}

function requireStudent() {
    requireRole('student');
}
if (
    !isset($_SESSION['user_id']) &&
    isset($_COOKIE['remember_me'])
) {

    $token = $_COOKIE['remember_me'];

    $stmt = $pdo->prepare("
        SELECT *
        FROM users
        WHERE remember_token = ?
        LIMIT 1
    ");

    $stmt->execute([$token]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
    }
}