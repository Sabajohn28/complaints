<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/google_config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use Google\Service\Oauth2;

if (!isset($_GET['code'])) {

    // STEP 1: Redirect to Google
    $authUrl = $client->createAuthUrl();
    header("Location: " . $authUrl);
    exit();
}

/* =====================================================
   STEP 2: GOOGLE CALLBACK
===================================================== */

$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
$client->setAccessToken($token['access_token']);

$oauth = new Google_Service_Oauth2($client);
$userInfo = $oauth->userinfo->get();

$email = $userInfo->email;
$name = $userInfo->name;
$picture = $userInfo->picture;

/* =====================================================
   CHECK USER IN DATABASE
===================================================== */

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {

    // CREATE NEW USER
    $stmt = $pdo->prepare("
        INSERT INTO users (full_name, email, password, role, is_active, profile_picture, is_verified)
        VALUES (?, ?, '', 'student', 1, ?, 1)
    ");

    $stmt->execute([$name, $email, $picture]);

    $user_id = $pdo->lastInsertId();

} else {
    $user_id = $user['id'];
}

/* =====================================================
   LOGIN USER
===================================================== */

$_SESSION['user_id'] = $user_id;
$_SESSION['user_role'] = 'student';

header("Location: ../student/dashboard.php");
exit();