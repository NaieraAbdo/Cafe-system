<?php
session_start();
include __DIR__ . '/../includes/db_connect.php';

// حماية الصفحة
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../customer/login.php");
    exit();
}

// حذف كاتيجوري لو تم طلبه عبر GET
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM categories WHERE id = $delete_id");
    header("Location: categories.php");
    exit();
}

// جلب جميع الكاتيجوريز
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
?>

<?php include __DIR__ . '/includes/admin_header.php'; ?>
<?php include __DIR__ . '/includes/admin_sidebar.php'; ?>

<div class="main-content" style="margin-left:220px; padding:40px 20px; min-height:100vh; background-color:#f4f4f4;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-tags"></i> Categories Management</h2>
        <a href="add_category.php" class="btn btn-add" style="background-color:#4b0082;color:white;display:flex;align-items:center;gap:5px;padding:8px 16px;border-radius:5px;font-weight:bold;text-decoration:none;">
            <i class="bi bi-plus-circle"></i> Add New Category
        </a>
    </div>
<br>
    <table class="table table-bordered bg-white">
        <thead>
            <tr style="background-color:#4b0082;color:white;text-align:center;">
                <th>ID</th>
                <th>Category Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($category = mysqli_fetch_assoc($categories)): ?>
            <tr style="text-align:center;">
                <td><?= $category['id'] ?></td>
                <td><?= htmlspecialchars($category['name']) ?></td>
                <td>
                    <a href="edit_category.php?id=<?= $category['id'] ?>" class="btn btn-edit btn-sm" style="background-color:#4b0082;color:white;border:none;display:inline-flex;align-items:center;gap:5px;">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="categories.php?delete_id=<?= $category['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')" style="display:inline-flex;align-items:center;gap:5px;">
                        <i class="bi bi-trash"></i> Delete
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>