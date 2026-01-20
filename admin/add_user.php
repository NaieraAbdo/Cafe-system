<?php
if (session_status() == PHP_SESSION_NONE) session_start();
include __DIR__ . '/../Includes/db_connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../customer/login.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];
    $profile_pic = '';

    if(empty($name) || empty($email) || empty($password) || empty($confirm_password) || empty($role)){
        $error = "Please fill all required fields.";
    } elseif($password !== $confirm_password){
        $error = "Passwords do not match.";
    } else {
        if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0){
            $allowed_ext = ['jpg','jpeg','png','gif'];
            $ext = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
            if(in_array($ext, $allowed_ext)){
                $profile_pic = uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['profile_pic']['tmp_name'], __DIR__ . '/../uploads/'.$profile_pic);
            } else {
                $error = "Invalid image format.";
            }
        }

        if(!$error){
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, profile_pic) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $email, $hashed_password, $role, $profile_pic);
            if($stmt->execute()){
                $success = "User added successfully.";
                $name = $email = $password = $confirm_password = $role = '';
            } else {
                $error = "Error: " . $conn->error;
            }
            $stmt->close();
        }
    }
}
?>

<?php include __DIR__ . '/includes/admin_header.php'; ?>
<?php include __DIR__ . '/includes/admin_sidebar.php'; ?>

<div class="main-content" style="margin-left:220px; padding:40px 20px; min-height:100vh; display:flex; justify-content:center; background-color:#f4f4f4;">
    <div class="card" style="width:100%; max-width:500px; padding:40px; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.1); background-color:#fff; text-align:left;">
        <h3 style="color:#4b0082; margin-bottom:30px; display:flex; align-items:center; gap:10px;">
            <i class="bi bi-plus-circle"></i> Add New User
        </h3>

        <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <?php if($success) echo "<div class='alert alert-success'>$success</div>"; ?>

        <form method="POST" enctype="multipart/form-data">
            <!-- Name -->
            <div class="mb-3">
                <label class="form-label"><i class="bi bi-person"></i> Name</label>
                <input type="text" name="name" class="form-control" value="<?= isset($name)?htmlspecialchars($name):'' ?>" required>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label"><i class="bi bi-envelope"></i> Email</label>
                <input type="email" name="email" class="form-control" value="<?= isset($email)?htmlspecialchars($email):'' ?>" required>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="form-label"><i class="bi bi-lock"></i> Password</label>
                <div class="input-group">
                    <input type="password" name="password" class="form-control password-field" required>
                    <span class="input-group-text toggle-password" style="cursor:pointer;"><i class="bi bi-eye"></i></span>
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="mb-3">
                <label class="form-label"><i class="bi bi-lock"></i> Confirm Password</label>
                <div class="input-group">
                    <input type="password" name="confirm_password" class="form-control password-field" required>
                    <span class="input-group-text toggle-password" style="cursor:pointer;"><i class="bi bi-eye"></i></span>
                </div>
            </div>

            <!-- Role -->
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-control" required>
                    <option value="user" <?= (isset($role) && $role=='user')?'selected':'' ?>>User</option>
                    <option value="admin" <?= (isset($role) && $role=='admin')?'selected':'' ?>>Admin</option>
                </select>
            </div>

            <!-- Profile Picture -->
            <div class="mb-3">
                <label class="form-label">Profile Picture</label>
                <input type="file" name="profile_pic" class="form-control">
            </div>

            <!-- Buttons -->
            <div class="d-flex gap-3 mt-4">
                <button type="submit" class="btn-add-user" style="background-color:#4b0082;color:white;border:none;padding:10px 20px;border-radius:5px; display:flex; align-items:center; gap:6px;">
                    <i class="bi bi-plus-circle"></i> Add User
                </button>
                <a href="users.php" class="btn-back" style="background-color:#6c757d;color:white;border:none;padding:10px 20px;border-radius:5px; display:flex; align-items:center; gap:6px; text-decoration:none;">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

<script>
document.querySelectorAll('.toggle-password').forEach(function(el){
    el.addEventListener('click', function(){
        const input = this.parentElement.querySelector('.password-field');
        if(input.type === 'password'){
            input.type = 'text';
            this.innerHTML = '<i class="bi bi-eye-slash"></i>';
        } else {
            input.type = 'password';
            this.innerHTML = '<i class="bi bi-eye"></i>';
        }
    });
});
</script>