<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * CHECK IF ADMIN IS LOGGED IN
 */
function requireAdmin() {

    // user not logged in
    if (!isset($_SESSION['user_id'])) {

        header("Location: /PROJECT/auth/login.php");
        exit();
    }

    // user not admin
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {

        header("Location: /PROJECT/auth/login.php");
        exit();
    }
}