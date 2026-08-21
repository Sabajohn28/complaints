<?php
require_once __DIR__ . '/../includes/auth.php';
requireStudent();

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/config.php';

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$success = '';
$error = '';

/* =========================
   UPDATE PROFILE
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {

    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone_number = trim($_POST['phone_number']);

    // IMAGE UPLOAD
    if (!empty($_FILES['profile_picture']['name'])) {

        $file = $_FILES['profile_picture'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        $allowed = ['jpg','jpeg','png'];

        if (!in_array($ext, $allowed)) {
            $error = "Only JPG, JPEG, PNG allowed";
        } else {

            $newName = 'user_' . $_SESSION['user_id'] . '.' . $ext;
            $uploadPath = __DIR__ . '/../assets/uploads/' . $newName;

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $stmt = $pdo->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
                $stmt->execute([$newName, $_SESSION['user_id']]);
            }
        }
    }

    if (!$error) {
        $stmt = $pdo->prepare("
            UPDATE users 
            SET full_name = ?, email = ?, phone_number = ?
            WHERE id = ?
        ");
        $stmt->execute([$name, $email, $phone_number, $_SESSION['user_id']]);

        $success = "Profile updated successfully!";
        $user = getCurrentUser($pdo);
    }
}

/* =========================
   CHANGE PASSWORD
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {

    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if ($new !== $confirm) {
        $error = "Passwords do not match";
    } else {

        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $dbUser = $stmt->fetch();

        if (!password_verify($current, $dbUser['password'])) {
            $error = "Current password is incorrect";
        } else {

            if (strlen($new) < 6) {
                $error = "Password must be at least 6 characters";
            } else {

                $hashed = password_hash($new, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$hashed, $_SESSION['user_id']]);

                $success = "Password changed successfully!";
            }
        }
    }
}

/* =========================
   PROFILE IMAGE
========================= */
$profileImage = (!empty($user['profile_picture']))
    ? '../assets/uploads/' . $user['profile_picture']
    : '../assets/images/default.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Profile - MUST System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
.profile-pic {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #0d6efd;
}
</style>
</head>

<body>

<!-- HEADER (HAMBURGER INCLUDED HERE) -->
<?php include __DIR__ . '/../includes/header.php'; ?>

<!-- PAGE WRAPPER -->
<div class="container-fluid">
<div class="row">

    <!-- OFFCANVAS SIDEBAR -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <!-- MAIN CONTENT -->
    <div class="col-md-10 p-4">

        <!-- PAGE TITLE -->
        <h3 class="mb-4">My Profile</h3>

        <!-- ALERTS -->
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- PROFILE HEADER CARD -->
        <div class="card mb-4 text-center">
            <div class="card-body">

                <img src="<?php echo $profileImage; ?>" class="profile-pic mb-2">

                <h5><?php echo htmlspecialchars($user['full_name']); ?></h5>

                <p class="mb-0">
                    <strong>Reg No:</strong> <?php echo $user['registration_number']; ?>
                </p>

                <p class="text-muted">
                    <?php echo $user['email']; ?>
                </p>

            </div>
        </div>

        <!-- EDIT PROFILE -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <strong>Edit Profile</strong>
            </div>

            <div class="card-body">

                <form method="POST" enctype="multipart/form-data">

                    <input type="hidden" name="update_profile">

                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" name="full_name" class="form-control"
                               value="<?php echo htmlspecialchars($user['full_name']); ?>">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?php echo htmlspecialchars($user['email']); ?>">
                    </div>

                    <div class="mb-3">
                        <label>Phone Number</label>
                        <input type="text" name="phone_number" class="form-control"
                               value="<?php echo htmlspecialchars($user['phone_number'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label>Profile Picture</label>
                        <input type="file" name="profile_picture" class="form-control">
                    </div>

                    <button class="btn btn-primary">Save Changes</button>

                </form>

            </div>
        </div>

        <!-- CHANGE PASSWORD -->
        <div class="card">
            <div class="card-header bg-warning">
                <strong>Change Password</strong>
            </div>

            <div class="card-body">

                <form method="POST">

                    <input type="hidden" name="change_password">

                    <div class="mb-3">
                        <label>Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>New Password</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>

                    <button class="btn btn-warning">Update Password</button>

                </form>

            </div>
        </div>

    </div>
</div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>

</body>
</html>