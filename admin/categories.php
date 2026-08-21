<?php

require_once __DIR__ . '/../includes/admin_auth.php';
requireAdmin();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/config.php';

/* =====================================================
   ALERTS
===================================================== */

$success = "";
$error = "";

/* =====================================================
   ADD CATEGORY
===================================================== */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['add_category'])
) {

    $name = trim($_POST['name']);

    if (empty($name)) {

        $error = "Category name is required.";

    } else {

        $check = $pdo->prepare("
            SELECT id
            FROM categories
            WHERE name = ?
        ");

        $check->execute([$name]);

        if ($check->rowCount() > 0) {

            $error = "Category already exists.";

        } else {

            $insert = $pdo->prepare("
                INSERT INTO categories(name)
                VALUES(?)
            ");

            $insert->execute([$name]);

            $success = "Category added successfully.";
        }
    }
}

/* =====================================================
   UPDATE CATEGORY
===================================================== */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['update_category'])
) {

    $category_id = (int) $_POST['category_id'];

    $name = trim($_POST['name']);

    if (empty($name)) {

        $error = "Category name is required.";

    } else {

        $update = $pdo->prepare("
            UPDATE categories
            SET name = ?
            WHERE id = ?
        ");

        $update->execute([
            $name,
            $category_id
        ]);

        $success = "Category updated successfully.";
    }
}

/* =====================================================
   DELETE CATEGORY
===================================================== */

if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $delete = $pdo->prepare("
        DELETE FROM categories
        WHERE id = ?
    ");

    $delete->execute([$id]);

    header("Location: categories.php");
    exit();
}

/* =====================================================
   FETCH CATEGORIES
===================================================== */

$stmt = $pdo->query("
    SELECT *
    FROM categories
    ORDER BY id DESC
");

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Manage Categories</title>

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

.page-container{
    margin-top: -80px;
     min-height:100vh;
}

/* CARD */

.custom-card{

    background:white;

    border-radius:15px;

    overflow:hidden;

    box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

/* HEADER */

.card-header-custom{

    background:#0d1b4c;

    color:white;

    padding:18px 22px;
}

/* BODY */

.card-body-custom{

    padding:25px;
}

/* BUTTON */

.btn-custom{

    background:#0d6efd;

    color:white;

    border:none;
}

.btn-custom:hover{

    background:#0b5ed7;

    color:white;
}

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

<!-- SPACING -->
<div style="height:120px;"></div>

<div class="container-fluid page-container">

    <div class="row">

        <!-- ADD CATEGORY -->

        <div class="col-lg-4 mb-4">

            <div class="custom-card">

                <div class="card-header-custom">

                    <h5 class="mb-0">

                        <i class="fas fa-plus-circle"></i>

                        Add Category

                    </h5>

                </div>

                <div class="card-body-custom">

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

                        <div class="mb-3">

                            <label class="form-label">

                                Category Name

                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                placeholder="Enter category name"
                                required
                            >

                        </div>

                        <button
                            type="submit"
                            name="add_category"
                            class="btn btn-custom w-100"
                        >

                            <i class="fas fa-save"></i>

                            Save Category

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- CATEGORY TABLE -->

        <div class="col-lg-8">

            <div class="custom-card">

                <div class="card-header-custom">

                    <h5 class="mb-0">

                        <i class="fas fa-tags"></i>

                        Categories List

                    </h5>

                </div>

                <div class="card-body-custom table-responsive">

                    <table class="table table-hover">

                        <thead>

                            <tr>

                                <th>ID</th>

                                <th>Category Name</th>

                                <th width="150">Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php if(count($categories) > 0): ?>

                            <?php foreach($categories as $cat): ?>

                                <tr>

                                    <td>

                                        <?= $cat['id'] ?>

                                    </td>

                                    <td>

                                        <?= htmlspecialchars($cat['name']) ?>

                                    </td>

                                    <td>

                                        <div class="d-flex gap-2">

                                            <!-- EDIT -->

                                            <button
                                                class="btn btn-sm btn-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editModal<?= $cat['id'] ?>"
                                            >

                                                <i class="fas fa-edit"></i>

                                            </button>

                                            <!-- DELETE -->

                                            <a
                                                href="?delete=<?= $cat['id'] ?>"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Delete this category?')"
                                            >

                                                <i class="fas fa-trash"></i>

                                            </a>

                                        </div>

                                    </td>

                                </tr>

                                <!-- =====================================================
                                     EDIT MODAL
                                ===================================================== -->

                                <div
                                    class="modal fade"
                                    id="editModal<?= $cat['id'] ?>"
                                    tabindex="-1"
                                >

                                    <div class="modal-dialog">

                                        <div class="modal-content">

                                            <div class="modal-header">

                                                <h5 class="modal-title">

                                                    Edit Category

                                                </h5>

                                                <button
                                                    type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"
                                                ></button>

                                            </div>

                                            <form method="POST">

                                                <div class="modal-body">

                                                    <input
                                                        type="hidden"
                                                        name="category_id"
                                                        value="<?= $cat['id'] ?>"
                                                    >

                                                    <div class="mb-3">

                                                        <label class="form-label">

                                                            Category Name

                                                        </label>

                                                        <input
                                                            type="text"
                                                            name="name"
                                                            class="form-control"
                                                            value="<?= htmlspecialchars($cat['name']) ?>"
                                                            required
                                                        >

                                                    </div>

                                                </div>

                                                <div class="modal-footer">

                                                    <button
                                                        type="button"
                                                        class="btn btn-secondary"
                                                        data-bs-dismiss="modal"
                                                    >

                                                        Cancel

                                                    </button>

                                                    <button
                                                        type="submit"
                                                        name="update_category"
                                                        class="btn btn-primary"
                                                    >

                                                        Update Category

                                                    </button>

                                                </div>

                                            </form>

                                        </div>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="3" class="text-center">

                                    No categories found.

                                </td>

                            </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- BOOTSTRAP -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="<?= BASE_URL ?>/assets/js/script.js"></script>

</body>
</html>