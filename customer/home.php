<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'customer') {
    header("Location: ../auth/login.php");
    exit;
}

include '../includes/db_connect.php';

// جلب المنتجات
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>صفحة العميل</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>مرحباً <?= $_SESSION['user_name'] ?>!</h2>
    <h4>المنتجات المتاحة</h4>
    <div class="row">
<?php while($row = $result->fetch_assoc()): ?>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><?= $row['name'] ?></h5>
                    <p class="card-text"><?= $row['description'] ?></p>
                    <p>السعر: <?= $row['price'] ?> جنيه</p>
                    <p>الكمية المتاحة: <?= $row['quantity'] ?></p>
                    <?php if($row['quantity'] > 0): ?>
                    <form method="POST" action="add_to_cart.php">
                        <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                        <input type="number" name="quantity" value="1" min="1" max="<?= $row['quantity'] ?>" class="form-control mb-2">
                        <button type="submit" class="btn btn-success">أضف إلى السلة</button>
                    </form>
                    <?php else: ?>
                        <button class="btn btn-secondary" disabled>نفذت الكمية</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
</body>
</html>