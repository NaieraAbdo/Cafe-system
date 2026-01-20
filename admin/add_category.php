<?php
session_start();
include __DIR__ . '/../includes/db_connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../customer/login.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST['name']);
    if(empty($name)){
        $error = "Please enter category name.";
    } else {
        $stmt_check = $conn->prepare("SELECT id FROM categories WHERE name = ?");
        $stmt_check->bind_param("s", $name);
        $stmt_check->execute();
        $stmt_check->store_result();

        if($stmt_check->num_rows > 0){
            $error = "Category already exists.";
        } else {
            $stmt_insert = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt_insert->bind_param("s", $name);
            if($stmt_insert->execute()){
                $success = "Category added successfully.";
                $name = '';
            } else {
                $error = "Error: ".$conn->error;
            }
            $stmt_insert->close();
        }
        $stmt_check->close();
    }
}
?>

<?php include __DIR__ . '/includes/admin_header.php'; ?>
<?php include __DIR__ . '/includes/admin_sidebar.php'; ?>

<div class="main-content" style="margin-left:220px; padding:40px 20px; min-height:100vh; background-color:#f4f4f4;">
    <div class="card" style="max-width:500px; margin:0 auto; padding:30px; border-radius:10px; box-shadow:0 0 15px rgba(0,0,0,0.1); background-color:#fff;">
        <h3 class="title" style="color:#4b0082; display:flex; align-items:center; gap:10px;">
            <i class="bi bi-plus-circle"></i> Add New Category
        </h3>

        <?php if($error) echo "<div class='alert alert-danger mt-3'>$error</div>"; ?>
        <?php if($success) echo "<div class='alert alert-success mt-3'>$success</div>"; ?>

        <form method="POST" class="mt-4">
            <div class="mb-3">
                <label>Category Name</label>
                <input type="text" name="name" class="form-control" placeholder="Category Name" value="<?= isset($name)?htmlspecialchars($name):'' ?>" required>
            </div>

            <div class="d-flex justify-content-start gap-3 mt-4">
                <button type="submit" class="btn-add-category" style="background-color:#4b0082;color:white;border:none;padding:10px 20px;border-radius:5px; display:flex; align-items:center; gap:6px; font-weight:bold;">
                    <i class="bi bi-plus-circle"></i> Add Category
                </button>
                <a href="categories.php" class="btn-back" style="background-color:#6c757d;color:white;border:none;padding:10px 20px;border-radius:5px; display:flex; align-items:center; gap:6px; text-decoration:none;">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>