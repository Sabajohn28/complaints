<?php

require_once __DIR__ . '/../includes/admin_auth.php';
requireAdmin();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/config.php';

/* =====================================================
   FETCH ADMIN
===================================================== */

$stmt = $pdo->prepare("
    SELECT *
    FROM users
    WHERE id = ?
");

$stmt->execute([$_SESSION['user_id']]);

$admin = $stmt->fetch(PDO::FETCH_ASSOC);

/* =====================================================
   UPDATE SETTINGS
===================================================== */

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone_number']);

    if (
        empty($full_name) ||
        empty($email)
    ) {

        $error = "Please fill all required fields.";

    } else {

        $update = $pdo->prepare("
            UPDATE users
            SET
                full_name = ?,
                email = ?,
                phone_number = ?
            WHERE id = ?
        ");

        $update->execute([
            $full_name,
            $email,
            $phone,
            $_SESSION['user_id']
        ]);

        $success = "Settings updated successfully.";

        /* REFRESH DATA */

        $stmt->execute([$_SESSION['user_id']]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

/* =====================================================
   PROFILE IMAGE
===================================================== */

$profileImage =
    BASE_URL . '/assets/images/default-profile.png';

if (!empty($admin['profile_picture'])) {

    $path =
        __DIR__ .
        '/../assets/uploads/' .
        $admin['profile_picture'];

    if (file_exists($path)) {

        $profileImage =
            BASE_URL .
            '/assets/uploads/' .
            $admin['profile_picture'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Admin Settings</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<link
rel="stylesheet"
href="<?= BASE_URL ?>/assets/css/style.css">

<style>

body{

    background:#f4f6f9;
}

/* PAGE */

.settings-container{

    padding:25px;
    margin-top: -80px;
     min-height:100vh;
}

/* CARD */

.settings-card{

    background:white;

    border-radius:15px;

    box-shadow:0 4px 15px rgba(0,0,0,0.08);

    overflow:hidden;
}

/* HEADER */

.settings-header{

    background:#0d1b4c;

    color:white;

    padding:20px;
}

/* PROFILE */

.profile-section{

    text-align:center;

    padding:25px;
}

.profile-section img{

    width:110px;
    height:110px;

    border-radius:50%;

    object-fit:cover;

    border:4px solid #0d6efd;

    margin-bottom:15px;
}

/* FORM */

.form-section{

    padding:25px;
}

.btn-save{

    background:#0d6efd;

    color:white;

    border:none;
}

.btn-save:hover{

    background:#0b5ed7;

    color:white;
}

</style>

</head>

<body>

<!-- HEADER -->
<?php include __DIR__ . '/../includes/admin_header.php'; ?>

<!-- SIDEBAR -->
<?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>

<!-- SPACING -->
<div style="height:120px;"></div>

<div class="container-fluid settings-container">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="settings-card">

                <!-- HEADER -->

                <div class="settings-header">

                    <h4 class="mb-0">

                        <i class="fas fa-cog"></i>

                        Admin Settings

                    </h4>

                </div>

                <!-- PROFILE -->

                <div class="profile-section">

                    <img
                        src="<?= $profileImage ?>"
                        alt="Admin"
                    >

                    <h5>

                        <?= htmlspecialchars($admin['full_name']) ?>

                    </h5>

                    <small class="text-muted">

                        Administrator

                    </small>

                </div>

                <!-- FORM -->

                <div class="form-section">

                    <?php if($success): ?>

                        <div class="alert alert-success">

                            <?= $success ?>

                        </div>

                    <?php endif; ?>

                    <?php if($error): ?>

                        <div class="alert alert-danger">

                            <?= $error ?>

                        </div>

                    <?php endif; ?>

                    <form method="POST">

                        <!-- FULL NAME -->

                        <div class="mb-3">

                            <label class="form-label">

                                Full Name

                            </label>

                            <input
                                type="text"
                                name="full_name"
                                class="form-control"
                                value="<?= htmlspecialchars($admin['full_name']) ?>"
                                required
                            >

                        </div>

                        <!-- EMAIL -->

                        <div class="mb-3">

                            <label class="form-label">

                                Email Address

                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="<?= htmlspecialchars($admin['email']) ?>"
                                required
                            >

                        </div>

                        <!-- PHONE -->

                        <div class="mb-3">

                            <label class="form-label">

                                Phone Number

                            </label>

                            <input
                                type="text"
                                name="phone_number"
                                class="form-control"
                                value="<?= htmlspecialchars($admin['phone_number']) ?>"
                            >

                        </div>

                        <!-- ROLE -->

                        <div class="mb-3">

                            <label class="form-label">

                                Role

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= ucfirst($admin['role']) ?>"
                                readonly
                            >

                        </div>

                        <!-- SAVE BUTTON -->

                        <button
                            type="submit"
                            class="btn btn-save"
                        >

                            <i class="fas fa-save"></i>

                            Save Changes

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="<?= BASE_URL ?>/assets/js/script.js"></script>

</body>
</html>