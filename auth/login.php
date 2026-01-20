<?php
session_start();
include '../includes/db_connect.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill all fields";
    } else {
        $stmt = $conn->prepare("SELECT id, name, profile_pic, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $name, $profile_pic, $hashed_password, $role);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_image'] = !empty($profile_pic) ? $profile_pic : 'default.png';
                $_SESSION['role'] = $role;

                if ($role === 'admin') {
                    header("Location: ../admin/dashboard.php");
                } else {
                    header("Location: ../customer/dashboard.php");
                }
                exit();
            } else {
                $error = "Incorrect password";
            }
        } else {
            $error = "No account found with this email";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
body {
    background: url('../assets/images/background.jpg') no-repeat center center fixed;
    background-size: cover;
}
.login-form {
    max-width: 400px;
    margin: 80px auto;
    padding: 30px;
    background: rgba(255,255,255,0.9);
    border-radius: 10px;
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

<div class="container">
    <div class="login-form">
        <h2 class="text-center mb-4">Login</h2>
        <?php if ($error != ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <!-- Email -->
            <div class="mb-3">
                <label class="label-with-icon">
                    <i class="bi bi-envelope-fill"></i> Email
                </label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="label-with-icon">
                    <i class="bi bi-lock-fill"></i> Password
                </label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" required>
                    <span class="input-group-text password-toggle" onclick="togglePassword()">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <p class="mt-3 text-center">
            Don't have an account? <a href="register.php">Register</a>
        </p>
        <p class="mt-2 text-center">
            <a href="forgot_password.php">Forgot Password?</a>
        </p>
    </div>
</div>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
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
</body>
</html>