<?php

require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../config/database.php';

requireAdmin();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =====================================================
   ACTIVATE / DEACTIVATE
===================================================== */

if (isset($_GET['toggle'])) {

    $student_id = (int) $_GET['toggle'];

    $stmt = $pdo->prepare("
        UPDATE users
        SET is_active =
        CASE
            WHEN is_active = 1 THEN 0
            ELSE 1
        END
        WHERE id = ?
        AND role = 'student'
    ");

    $stmt->execute([$student_id]);

    header("Location: students.php");
    exit();
}

/* =====================================================
   FETCH STUDENTS
===================================================== */

$stmt = $pdo->prepare("
    SELECT
        id,
        full_name,
        email,
        registration_number,
        phone_number,
        profile_picture,
        email_verified,
        is_active,
        created_at
    FROM users
    WHERE role = 'student'
    ORDER BY created_at DESC
");

$stmt->execute();

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =====================================================
   UNREAD NOTIFICATIONS
===================================================== */

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM notifications
    WHERE user_id = ?
    AND is_read = 0
");

$stmt->execute([$_SESSION['user_id']]);

$unreadCount = $stmt->fetchColumn();

/* =====================================================
   CURRENT USER
===================================================== */

$stmt = $pdo->prepare("
    SELECT *
    FROM users
    WHERE id = ?
");

$stmt->execute([$_SESSION['user_id']]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
    Student Management
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<link rel="stylesheet"
href="../assets/css/style.css">

<style>

/* =====================================================
   PAGE
===================================================== */

body{

    background:#f4f6f9;

    font-family:'Segoe UI',sans-serif;
}

/* =====================================================
   MAIN CONTENT
===================================================== */

.main-content{

    padding:30px;
    margin-left: 20px;
    margin-top: 10px;
}

/* =====================================================
   HEADER
===================================================== */

.page-header{

    background:white;

    padding:20px;

    border-radius:15px;

    margin-bottom:25px;

    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

/* =====================================================
   TABLE CARD
===================================================== */

.table-card{

    background:white;

    border-radius:15px;

    padding:20px;

    box-shadow:0 3px 12px rgba(0,0,0,0.05);
}

/* =====================================================
   PROFILE IMAGE
===================================================== */

.student-img{

    width:45px;

    height:45px;

    border-radius:50%;

    object-fit:cover;
}

/* =====================================================
   SEARCH
===================================================== */

.search-box{

    max-width:300px;
}

/* =====================================================
   TABLE
===================================================== */

.table td{

    vertical-align:middle;
}

</style>

</head>

<body>

<!-- HEADER -->
<?php include __DIR__ . '/../includes/admin_header.php'; ?>

<!-- SIDEBAR -->
<?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>

<!-- MAIN -->
<div class="main-content">

    <!-- PAGE HEADER -->

    <div class="page-header d-flex justify-content-between align-items-center">

        <div>

            <h3 class="mb-1">

                <i class="fas fa-users text-primary"></i>

                Student Management

            </h3>

            <small class="text-muted">
                Manage registered students
            </small>

        </div>

        <input
            type="text"
            id="searchInput"
            class="form-control search-box"
            placeholder="Search student..."
        >

    </div>

    <!-- TABLE -->

    <div class="table-card">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th>Photo</th>
                        <th>Full Name</th>
                        <th>Registration No</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Verified</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody id="studentTable">

                <?php foreach ($students as $student): ?>

                    <?php

                    $image = '../assets/images/default-profile.png';

                    if (!empty($student['profile_picture'])) {

                        $path =
                            __DIR__ .
                            '/../assets/uploads/' .
                            $student['profile_picture'];

                        if (file_exists($path)) {

                            $image =
                                '../assets/uploads/' .
                                $student['profile_picture'];
                        }
                    }

                    ?>

                    <tr>

                        <td>

                            <img
                                src="<?= $image ?>"
                                class="student-img"
                            >

                        </td>

                        <td>

                            <?= htmlspecialchars($student['full_name']) ?>

                        </td>

                        <td>

                            <?= htmlspecialchars($student['registration_number']) ?>

                        </td>

                        <td>

                            <?= htmlspecialchars($student['email']) ?>

                        </td>

                        <td>

                            <?= htmlspecialchars($student['phone_number']) ?>

                        </td>

                        <td>

                            <?php if ($student['email_verified'] == 1): ?>

                                <span class="badge bg-success">
                                    Verified
                                </span>

                            <?php else: ?>

                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <?php if ($student['is_active'] == 1): ?>

                                <span class="badge bg-success">
                                    Active
                                </span>

                            <?php else: ?>

                                <span class="badge bg-danger">
                                    Disabled
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <?= date(
                                'd M Y',
                                strtotime($student['created_at'])
                            ) ?>

                        </td>

                        <td>

                            <a
                                href="?toggle=<?= $student['id'] ?>"
                                class="btn btn-sm <?= $student['is_active'] == 1 ? 'btn-danger' : 'btn-success' ?>"
                            >

                                <?= $student['is_active'] == 1 ? 'Disable' : 'Enable' ?>

                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- SEARCH SCRIPT -->

<script>

const searchInput =
    document.getElementById('searchInput');

searchInput.addEventListener('keyup', function(){

    let value =
        this.value.toLowerCase();

    let rows =
        document.querySelectorAll('#studentTable tr');

    rows.forEach(row => {

        row.style.display =
            row.innerText.toLowerCase().includes(value)
            ? ''
            : 'none';
    });
});

</script>

<script src="../assets/js/script.js"></script>

</body>
</html>