<?php
// auth/logout.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =====================================================
   CLEAR ALL SESSION DATA
===================================================== */
$_SESSION = [];

/* Destroy session */
session_destroy();

/* =====================================================
   DELETE REMEMBER ME COOKIE (IMPORTANT)
===================================================== */
if (isset($_COOKIE['remember_token'])) {
    setcookie("remember_token", "", time() - 3600, "/");
}
if (isset($_SESSION['user_id'])) {

    $stmt = $pdo->prepare("
        UPDATE users
        SET remember_token = NULL
        WHERE id = ?
    ");

    $stmt->execute([$_SESSION['user_id']]);
}

/* =====================================================
   REDIRECT TO LOGIN
===================================================== */
header("Location: /PROJECT/auth/login.php");
exit();
?>