<?php
session_start();
include '../includes/db_connect.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $profile_pic = !empty($_FILES['profile_pic']['name']) ? $_FILES['profile_pic']['name'] : 'default.png';
    $role = 'customer';

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill all fields";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email already registered";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            if ($_FILES['profile_pic']['name']) {
                $target_dir = "../uploads/";
                $target_file = $target_dir . basename($profile_pic);
                move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_file);
            }

            $insert = $conn->prepare("INSERT INTO users (name, email, password, profile_pic, role) VALUES (?, ?, ?, ?, ?)");
            $insert->bind_param("sssss", $name, $email, $hashed_password, $profile_pic, $role);

            if($insert->execute()){
                header("Location: login.php");
                exit();
            } else {
                $error = "Error: " . $insert->error;
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
body {
    margin: 0;
    padding: 0;
    height: 100vh;
    font-family: Arial, sans-serif;
    background: url('../assets/images/background.jpg') no-repeat center center fixed;
    background-size: cover;
    display: flex;
    flex-direction: column;
}
.navbar {
    margin-bottom: 20px;
}
.register-wrapper {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
}
.register-container {
    width: 100%;
    max-width: 500px;
    background: rgba(255,255,255,0.9);
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.input-group-text {
    background: #fff;
    border-right: 0;
}
.form-control {
    border-left: 0;
}
.password-toggle {
    cursor: pointer;
}
.label-with-icon {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
    margin-bottom: 5px;
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Cafe</a>
  </div>
</nav>

<div class="register-wrapper">
    <div class="register-container">
        <h2 class="text-center mb-4">Register</h2>

        <?php if ($error != ''): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success != ''): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <!-- Name -->
            <div class="mb-3">
                <label class="label-with-icon"><i class="bi bi-person-fill"></i> Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="label-with-icon"><i class="bi bi-envelope-fill"></i> Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="label-with-icon"><i class="bi bi-lock-fill"></i> Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" required>
                    <span class="input-group-text password-toggle" onclick="togglePassword('password','toggleIcon1')">
                        <i class="bi bi-eye" id="toggleIcon1"></i>
                    </span>
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="mb-3">
                <label class="label-with-icon"><i class="bi bi-lock-fill"></i> Confirm Password</label>
                <div class="input-group">
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                    <span class="input-group-text password-toggle" onclick="togglePassword('confirm_password','toggleIcon2')">
                        <i class="bi bi-eye" id="toggleIcon2"></i>
                    </span>
                </div>
            </div>

            <!-- Profile Picture -->
            <div class="mb-3">
                <label class="label-with-icon"><i class="bi bi-image-fill"></i> Profile Picture</label>
                <input type="file" name="profile_pic" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>

        <p class="text-center mt-3">
            Already have an account? <a href="login.php">Login</a>
        </p>
    </div>
</div>

<script>
function togglePassword(inputId, iconId) {
    const passwordInput = document.getElementById(inputId);
    const toggleIcon = document.getElementById(iconId);
    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        toggleIcon.classList.remove('bi-eye');
        toggleIcon.classList.add('bi-eye-slash');
    } else {
        passwordInput.type = "password";
        toggleIcon.classList.remove('bi-eye-slash');
        toggleIcon.classList.add('bi-eye');
    }
}
</script>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>