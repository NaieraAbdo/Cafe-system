<?php
session_start();
include '../includes/db_connect.php';

// Protect page for admin only
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

$admin_id = $_SESSION['user_id'];

// Fetch admin data
$query = $conn->prepare("SELECT * FROM users WHERE id = ?");
$query->bind_param("i", $admin_id);
$query->execute();
$result = $query->get_result();
$admin = $result->fetch_assoc();

// Update profile
if(isset($_POST['update_profile'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    
    if(!empty($_FILES['profile_pic']['name'])){
        $image_name = time() . "_" . $_FILES['profile_pic']['name'];
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], "../uploads/" . $image_name);
    } else {
        $image_name = $admin['profile_pic'];
    }

    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, profile_pic=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $email, $image_name, $admin_id);
    $stmt->execute();
    header("Location: settings.php?success=1");
    exit();
}

// Change password
if(isset($_POST['change_password'])){
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if(password_verify($current, $admin['password'])){
        if($new === $confirm){
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt->bind_param("si", $hashed, $admin_id);
            $stmt->execute();
            header("Location: settings.php?pass_success=1");
            exit();
        } else {
            $error = "New password does not match";
        }
    } else {
        $error = "Current password is incorrect";
    }
}
?>
<?php include 'includes/admin_header.php'; ?>
<?php include 'includes/admin_sidebar.php'; ?>

<div class="main-content">
    <h2><i class="bi bi-gear"></i> Settings</h2>

    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success">Profile updated successfully ✅</div>
    <?php endif; ?>
    <?php if(isset($_GET['pass_success'])): ?>
        <div class="alert alert-success">Password changed successfully 🔒</div>
    <?php endif; ?>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Edit Profile Card -->
    <div class="card mb-4" style="max-width:600px; margin:auto;">
        <div class="card-header text-white" style="background-color: #4b0082;">Edit Profile</div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3 text-center">
                    <img src="../uploads/<?= !empty($admin['profile_pic']) ? $admin['profile_pic'] : 'default.png' ?>" 
                         class="profile-img" style="width:100px; height:100px; border-radius:50%; object-fit:cover;">
                </div>
                <div class="mb-3">
                    <label><i class="bi bi-person"></i> Name</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($admin['name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label><i class="bi bi-envelope"></i> Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($admin['email']) ?>" required>
                </div>
                <div class="mb-3">
                    <label><i class="bi bi-image"></i> Profile Picture</label>
                    <input type="file" name="profile_pic" class="form-control">
                </div>
                <button type="submit" name="update_profile" class="btn btn-success">Save Changes</button>
            </form>
        </div>
    </div>

    <!-- Change Password Card -->
    <div class="card" style="max-width:600px; margin:auto;">
        <div class="card-header text-white" style="background-color: #4b0082;">Change Password</div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3 position-relative">
                    <label><i class="bi bi-lock"></i> Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" required>
                    <i class="bi bi-eye-slash password-toggle" onclick="togglePassword('current_password')" 
                       style="position:absolute; top:38px; right:10px; cursor:pointer;"></i>
                </div>
                <div class="mb-3 position-relative">
                    <label><i class="bi bi-lock"></i> New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" required>
                    <i class="bi bi-eye-slash password-toggle" onclick="togglePassword('new_password')" 
                       style="position:absolute; top:38px; right:10px; cursor:pointer;"></i>
                </div>
                <div class="mb-3 position-relative">
                    <label><i class="bi bi-lock"></i> Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                    <i class="bi bi-eye-slash password-toggle" onclick="togglePassword('confirm_password')" 
                       style="position:absolute; top:38px; right:10px; cursor:pointer;"></i>
                </div>
                <button type="submit" name="change_password" class="btn btn-primary">Change Password</button>
            </form>
        </div>
    </div>
</div>

<script>
function togglePassword(id){
    const input = document.getElementById(id);
    const icon = input.nextElementSibling;
    if(input.type === "password"){
        input.type = "text";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    }
}
</script>

<?php include 'includes/admin_footer.php'; ?>