<?php
session_start();
include '../includes/db_connect.php';

// حماية الأدمن
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../customer/login.php");
    exit();
}

$error = '';
$success = '';

// جلب كل الفئات
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");

// إضافة عنصر جديد
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);

    $image = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/'.$image);
    }

    if(empty($name) || empty($description) || empty($price) || empty($category_id)){
        $error = "Please fill all required fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, category_id, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdiss", $name, $description, $price, $category_id, $image);
        if($stmt->execute()){
            $success = "Item added successfully.";
            // تفريغ الحقول بعد الإضافة
            $name = $description = '';
            $price = $category_id = '';
            $image = '';
        } else {
            $error = "Error: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<?php include 'includes/admin_header.php'; ?>
<?php include 'includes/admin_sidebar.php'; ?>

<div class="main-content" style="margin-left:220px; padding:40px 20px; min-height:100vh; display:flex; justify-content:center; background-color:#f4f4f4;">
    <div class="card" style="width:100%; max-width:600px; text-align:center; padding:30px; border-radius:10px; box-shadow:0 0 15px rgba(0,0,0,0.1); background-color:#fff;">
        <h3 style="color:#4b0082; display:flex; align-items:center; justify-content:center; gap:10px;">
            <i class="bi bi-plus-circle"></i> Add New Item
        </h3>

        <?php if($error) echo "<div class='alert alert-danger mt-3'>$error</div>"; ?>
        <?php if($success) echo "<div class='alert alert-success mt-3'>$success</div>"; ?>

       <form method="POST" enctype="multipart/form-data" class="mt-4 text-start">

            <!-- Item Name -->
            <div class="mb-3 position-relative">
                <label class="form-label">Item Name</label>
                <input type="text" name="name" class="form-control" value="<?= isset($name) ? htmlspecialchars($name) : '' ?>" required>
            </div>

            <!-- Description -->
            <div class="mb-3 position-relative">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" required><?= isset($description) ? htmlspecialchars($description) : '' ?></textarea>
            </div>

            <!-- Price -->
            <div class="mb-3 position-relative">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?= isset($price) ? $price : '' ?>" required>
            </div>

            <!-- Category -->
            <div class="mb-3 position-relative">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?= $cat['id'] ?>" <?= (isset($category_id) && $category_id == $cat['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Image -->
            <div class="mb-3">
                <label class="form-label">Choose File</label>
                <input type="file" name="image" class="form-control">
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-start gap-3 mt-4">
                <button type="submit" class="btn-update-user" style="background-color:#4b0082;color:white;border:none;padding:10px 20px;border-radius:5px; display:flex; align-items:center; gap:6px;">
                    <i class="bi bi-plus-circle"></i> Add
                </button>
                <a href="items.php" class="btn-back" style="background-color:#6c757d;color:white;border:none;padding:10px 20px;border-radius:5px; display:flex; align-items:center; gap:6px;text-decoration:none;">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>

        </form>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>