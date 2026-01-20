<?php
session_start();
include '../includes/db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
$error = '';
$success = '';
if (!isset($_GET['id'])) { header("Location: dashboard.php"); exit; }
$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows != 1) { header("Location: dashboard.php"); exit; }
$product = $result->fetch_assoc();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    if (empty($name) || empty($price) || empty($quantity)) {
        $error = "الرجاء ملء جميع الحقول المطلوبة";
    } else {
        $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, quantity=? WHERE id=?");
        $stmt->bind_param("ssdii", $name, $description, $price, $quantity, $id);
        if ($stmt->execute()) { $success = "تم تحديث المنتج بنجاح!"; }
        else { $error = "حدث خطأ: ".$stmt->error; }
        $stmt->close();

        $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تعديل منتج</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>تعديل المنتج</h2>
    <?php if ($error != ''): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <?php if ($success != ''): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <form method="POST" action="">
        <div class="mb-3"><label>اسم المنتج</label><input type="text" name="name" class="form-control" value="<?= $product['name'] ?>" required></div>
        <div class="mb-3"><label>الوصف</label><textarea name="description" class="form-control"><?= $product['description'] ?></textarea></div>
        <div class="mb-3"><label>السعر</label><input type="number" step="0.01" name="price" class="form-control" value="<?= $product['price'] ?>" required></div>
        <div class="mb-3"><label>الكمية</label><input type="number" name="quantity" class="form-control" value="<?= $product['quantity'] ?>" required></div>
        <button type="submit" class="btn btn-primary">تحديث المنتج</button>
        <a href="dashboard.php" class="btn btn-secondary">رجوع</a>
    </form>
</div>
</body>
</html>
