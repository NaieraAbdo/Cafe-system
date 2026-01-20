<?php
if (session_status() == PHP_SESSION_NONE) session_start();
include __DIR__ . '/../Includes/db_connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../customer/login.php");
    exit();
}

// جلب الإحصائيات
$total_orders     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders"))['total'];
$pending_orders   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='Pending'"))['total'];
$complete_orders  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='Confirmed'"))['total'];
$completed_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='Completed'"))['total'];
$canceled_orders  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='Canceled'"))['total'];
$total_products   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products"))['total'];
$total_users      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
?>

<?php include __DIR__ . '/includes/admin_header.php'; ?>
<?php include __DIR__ . '/includes/admin_sidebar.php'; ?>

<div class="main-content">
    <h2 class="mb-4" style="display:flex; align-items:center; gap:10px;">
        <i class="bi bi-speedometer2" style="color:#4b0082; font-size:1.5rem;"></i> Dashboard Overview
    </h2>

    <div class="row mt-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white p-3">
                <h5>Total Orders</h5>
                <h3><?= $total_orders ?></h3>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white p-3">
                <h5>Pending Orders</h5>
                <h3><?= $pending_orders ?></h3>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white p-3">
                <h5>Confirmed Orders</h5>
                <h3><?= $complete_orders ?></h3>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white p-3">
                <h5>Completed Orders</h5>
                <h3><?= $completed_orders ?></h3>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white p-3">
                <h5>Canceled Orders</h5>
                <h3><?= $canceled_orders ?></h3>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white p-3">
                <h5>Total Products</h5>
                <h3><?= $total_products ?></h3>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-secondary text-white p-3">
                <h5>Total Users</h5>
                <h3><?= $total_users ?></h3>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>