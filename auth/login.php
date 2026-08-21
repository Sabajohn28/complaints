<?php
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";

/* =====================================================
   AUTO LOGIN USING REMEMBER ME COOKIE
===================================================== */

if (
    !isset($_SESSION['user_id']) &&
    isset($_COOKIE['remember_token'])
) {

    $stmt = $pdo->prepare("
        SELECT * FROM users
        WHERE remember_token = ?
        LIMIT 1
    ");

    $stmt->execute([$_COOKIE['remember_token']]);

    $rememberUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($rememberUser) {

        $_SESSION['user_id']   = $rememberUser['id'];
        $_SESSION['user_name'] = $rememberUser['full_name'];
        $_SESSION['user_role'] = $rememberUser['role'];

        if ($rememberUser['role'] === 'admin') {

            header("Location: /PROJECT/admin/dashboard.php");

        } else {

            header("Location: /PROJECT/student/dashboard.php");
        }

        exit();
    }
}

/* =====================================================
   REDIRECT IF ALREADY LOGGED IN
===================================================== */

if (isset($_SESSION['user_id']) && isset($_SESSION['user_role'])) {

    if ($_SESSION['user_role'] === 'admin') {

        header("Location: /PROJECT/admin/dashboard.php");
        exit();
    }

    if ($_SESSION['user_role'] === 'student') {

        header("Location: /PROJECT/student/dashboard.php");
        exit();
    }

    session_unset();
    session_destroy();
}

/* =====================================================
   LOGIN PROCESS
===================================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login   = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($login) || empty($password)) {

        $error = "Please fill in all fields";

    } else {

        $stmt = $pdo->prepare("
            SELECT * FROM users
            WHERE email = ?
               OR registration_number = ?
            LIMIT 1
        ");

        $stmt->execute([$login, $login]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        /* =====================================================
           VALIDATIONS
        ===================================================== */

        if (!$user) {

            $error = "Invalid login credentials";

        } elseif (empty($user['password'])) {

            $error = "This account uses Google Login";

        } elseif (!password_verify($password, $user['password'])) {

            $error = "Invalid login credentials";

        } elseif ((int)$user['is_active'] !== 1) {

            $error = "Your account has been deactivated";

        } elseif (
            isset($user['email_verified']) &&
            (int)$user['email_verified'] !== 1
        ) {

            $_SESSION['verify_email'] = $user['email'];

            header("Location: verify_email.php");
            exit();

        } else {

            /* =====================================================
               CREATE SECURE SESSION
            ===================================================== */

            session_regenerate_id(true);

            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];

            /* =====================================================
               REMEMBER ME
            ===================================================== */

            if (isset($_POST['remember_me'])) {

                $token = bin2hex(random_bytes(32));

                setcookie(
                    "remember_token",
                    $token,
                    time() + (86400 * 30),
                    "/",
                    "",
                    false,
                    true
                );

                $saveToken = $pdo->prepare("
                    UPDATE users
                    SET remember_token = ?
                    WHERE id = ?
                ");

                $saveToken->execute([$token, $user['id']]);
            }

            /* =====================================================
               UPDATE LAST LOGIN
            ===================================================== */

            $update = $pdo->prepare("
                UPDATE users
                SET last_login = NOW()
                WHERE id = ?
            ");

            $update->execute([$user['id']]);

            /* =====================================================
               ROLE REDIRECTION
            ===================================================== */

            if ($user['role'] === 'admin') {

                header("Location: /PROJECT/admin/dashboard.php");

            } else {

                header("Location: /PROJECT/student/dashboard.php");
            }

            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>MUST Complaint System - Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>

body{
    margin:0;
    height:100vh;
    display:flex;
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
}

/* LEFT PANEL */

.left-panel{
    width:50%;
    background:#0d1b4c;
    color:white;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    padding:40px;
    text-align:center;
}

.left-panel img{
    width:140px;
    margin-bottom:20px;
}

/* RIGHT PANEL */

.right-panel{
    width:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

/* LOGIN CARD */

.login-card{
    width:100%;
    max-width:420px;
    background:white;
    padding:35px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.btn-login{
    background:#0d6efd;
    color:white;
    width:100%;
    border:none;
    padding:12px;
    font-weight:bold;
    border-radius:8px;
}

.btn-login:hover{
    background:#0b5ed7;
    color:white;
}

.google-btn{
    border-radius:8px;
}

/* MOBILE */

@media(max-width:768px){

    .left-panel{
        display:none;
    }

    .right-panel{
        width:100%;
    }
}

</style>

</head>

<body>

<!-- LEFT SIDE -->

<div class="left-panel">

    <img src="../assets/images/must-logo.png" alt="MUST Logo">

    <h2>MUST Complaint System</h2>

    <p>Mbeya University of Science and Technology</p>

    <small>
        Report issues, track complaints and improve services
    </small>

</div>

<!-- RIGHT SIDE -->

<div class="right-panel">

    <div class="login-card">

        <h3 class="text-center mb-4">
            Login
        </h3>

        <?php if ($error): ?>

            <div class="alert alert-danger">

                <?= htmlspecialchars($error) ?>

            </div>

        <?php endif; ?>

        <form method="POST">

            <!-- LOGIN -->

            <div class="mb-3">

                <label class="form-label">
                    Email or Registration Number
                </label>

                <input
                    type="text"
                    name="login"
                    class="form-control"
                    required
                >

            </div>

            <!-- PASSWORD -->

            <div class="mb-3">

                <label class="form-label">
                    Password
                </label>

                <div class="input-group">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        required
                    >

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        onclick="togglePassword()"
                    >

                        <i class="fas fa-eye" id="eyeIcon"></i>

                    </button>

                </div>

            </div>

            <!-- REMEMBER ME -->

            <div class="mb-3 form-check">

                <div class="form-check mb-3">
                 <input
                    class="form-check-input"
                    type="checkbox"
                    name="remember_me"
                    id="remember_me"
                 >

                 <label class="form-check-label" for="remember_me">
                    Remember Me
                 </label>
                </div>

            </div>

            <!-- FORGOT PASSWORD -->

            <div class="mb-3 text-end">

                <a href="forgot_password.php">

                    Forgot Password?

                </a>

            </div>

            <!-- LOGIN BUTTON -->

            <button
                type="submit"
                class="btn btn-login"
            >

                Login

            </button>

        </form>

        <!-- GOOGLE LOGIN -->

        <a
            href="google_login.php"
            class="btn btn-danger w-100 mt-3 google-btn"
        >

            <i class="fab fa-google"></i>

            Continue with Google

        </a>

        <!-- REGISTER -->

        <div class="text-center mt-4">

            <small>

                Don't have an account?

                <a href="register.php">

                    Register

                </a>

            </small>

        </div>

    </div>

</div>

<script>

function togglePassword() {

    const password = document.getElementById('password');

    const eyeIcon = document.getElementById('eyeIcon');

    if (password.type === "password") {

        password.type = "text";

        eyeIcon.classList.remove("fa-eye");
        eyeIcon.classList.add("fa-eye-slash");

    } else {

        password.type = "password";

        eyeIcon.classList.remove("fa-eye-slash");
        eyeIcon.classList.add("fa-eye");
    }
}

</script>

</body>
</html>