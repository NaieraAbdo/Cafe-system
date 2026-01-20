<?php
session_start();
include __DIR__ . '/../includes/db_connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../customer/login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: categories.php");
    exit();
}

$id = intval($_GET['id']);
$error = '';
$success = '';

// جلب بيانات الكاتيجوري الحالية
$stmt = $conn->prepare("SELECT name FROM categories WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($current_name);
$stmt->fetch();
$stmt->close();

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = trim($_POST['name']);
    if(empty($name)){
        $error = "Please enter category name";
    } else {
        $stmt_check = $conn->prepare("SELECT id FROM categories WHERE name = ? AND id != ?");
        $stmt_check->bind_param("si", $name, $id);
        $stmt_check->execute();
        $stmt_check->store_result();

        if($stmt_check->num_rows > 0){
            $error = "Category name already exists";
        } else {
            $stmt_update = $conn->prepare("UPDATE categories SET name = ? WHERE id = ?");
            $stmt_update->bind_param("si", $name, $id);
            $stmt_update->execute();
            $stmt_update->close();
            $success = "Category updated successfully";
            $current_name = $name;
        }

        $stmt_check->close();
    }
}
?>

<?php include __DIR__ . '/includes/admin_header.php'; ?>
<?php include __DIR__ . '/includes/admin_sidebar.php'; ?>

<div class="main-content" style="margin-left:220px; padding:40px 20px; min-height:100vh; display:flex; justify-content:center; align-items:flex-start; background-color:#f4f4f4;">
    <div class="card" style="max-width:500px; width:100%; padding:30px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); background-color:#fff; text-align:center;">
        <h3 class="title" style="color:#4b0082; display:flex; align-items:center; gap:10px; justify-content:center;">
            <i class="bi bi-pencil"></i> Edit Category
        </h3>

        <?php if($error != ''): ?>
            <div class="alert alert-danger mt-3"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if($success != ''): ?>
            <div class="alert alert-success mt-3"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" class="mt-4">
            <div class="mb-3 text-start">
                <label class="form-label" style="font-weight:bold;">Category Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($current_name) ?>" placeholder="Category Name" required>
            </div>

            <div class="d-flex justify-content-start gap-3 mt-4">
                <button type="submit" class="btn-update" style="background-color:#4b0082;color:white;border:none;padding:10px 20px;border-radius:5px; display:flex; align-items:center; gap:6px; font-weight:bold;">
                    <i class="bi bi-save"></i> Update Category
                </button>
                <a href="categories.php" class="btn-back" style="background-color:#6c757d;color:white;border:none;padding:10px 20px;border-radius:5px; display:flex; align-items:center; gap:6px; text-decoration:none;">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/includes/admin_footer.php'; ?>