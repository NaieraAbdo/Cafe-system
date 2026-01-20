<?php
session_start();
include '../includes/db_connect.php';

// حماية الصفحة
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../customer/login.php");
    exit();
}

$error = '';
$success = '';

if(!isset($_GET['id'])){
    header("Location: users.php");
    exit();
}

$user_id = $_GET['id'];

// جلب بيانات المستخدم الحالي
$stmt = $conn->prepare("SELECT name, email, role, profile_pic FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $email, $role, $profile_pic);
$stmt->fetch();
$stmt->close();

// تحديث بيانات المستخدم
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];

    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0){
        $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $new_profile_pic = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], '../uploads/'.$new_profile_pic);
        $profile_pic = $new_profile_pic;
    }

    if(empty($name) || empty($email) || empty($role)){
        $error = "Please fill all required fields.";
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, role=?, profile_pic=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $email, $role, $profile_pic, $user_id);
        if($stmt->execute()){
            $success = "User updated successfully.";
        } else {
            $error = "Error: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<?php include __DIR__ . '/includes/admin_header.php'; ?>
<?php include __DIR__ . '/includes/admin_sidebar.php'; ?>

<div class="main-content" style="margin-left:220px; padding:40px 20px; min-height:100vh; display:flex; justify-content:center; background-color:#f4f4f4;">
    <div class="card" style="width:100%; max-width:600px; text-align:center; padding:30px; border-radius:10px; box-shadow:0 0 15px rgba(0,0,0,0.1); background-color:#fff;">
        <h3 style="color:#4b0082; display:flex; align-items:center; justify-content:center; gap:10px;">
            <i class="bi bi-pencil-square"></i> Edit User
        </h3>

        <?php if($error) echo "<div class='alert alert-danger mt-3'>$error</div>"; ?>
        <?php if($success) echo "<div class='alert alert-success mt-3'>$success</div>"; ?>

       <form method="POST" enctype="multipart/form-data" class="mt-4 text-start">

    <!-- Name Field -->
    <div class="mb-3 position-relative">
        <label class="form-label">
            <i class="bi bi-person"></i> Name
        </label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name) ?>" required>
    </div>

    <!-- Email Field -->
    <div class="mb-3 position-relative">
        <label class="form-label">
            <i class="bi bi-envelope"></i> Email
        </label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>" required>
    </div>

    <!-- Role Field -->
    <div class="mb-3 position-relative">
        <label class="form-label">Role</label>
        <select name="role" class="form-control" required>
            <option value="customer" <?= $role=='customer'?'selected':'' ?>>Customer</option>
            <option value="admin" <?= $role=='admin'?'selected':'' ?>>Admin</option>
        </select>
    </div>

    <!-- Profile Picture -->
    <div class="mb-3">
        <label class="form-label">Profile Picture</label>
        <input type="file" name="profile_pic" class="form-control">
        <?php if($profile_pic) echo "<img src='../uploads/$profile_pic' class='profile-img mt-2' style='width:80px;height:80px;border-radius:50%;object-fit:cover;'>"; ?>
    </div>

    <!-- Buttons -->
    <div class="d-flex justify-content-start gap-3 mt-4">
        <button type="submit" class="btn-update-user" style="background-color:#4b0082;color:white;border:none;padding:10px 20px;border-radius:5px; display:flex; align-items:center; gap:6px;">
            <i class="bi bi-pencil-square"></i> Update User
        </button>
        <a href="users.php" class="btn-back" style="background-color:#6c757d;color:white;border:none;padding:10px 20px;border-radius:5px; display:flex; align-items:center; gap:6px;text-decoration:none;">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>