<?php
session_start();
include '../includes/db_connect.php';

// حماية الصفحة: الأدمن فقط
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../customer/login.php");
    exit();
}

// جلب كل الأوردرز
$orders = mysqli_query($conn, "
    SELECT o.id as order_id, u.name as user_name, o.total_price, o.status, o.created_at
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
");

function getOrderItems($conn, $order_id) {
    $items = mysqli_query($conn, "
        SELECT i.name as item_name, i.price, oi.quantity, (i.price * oi.quantity) as subtotal
        FROM order_items oi
        JOIN products i ON oi.product_id = i.id
        WHERE oi.order_id = $order_id
    ");
    return $items;
}
?>

<?php include 'includes/admin_header.php'; ?>
<?php include 'includes/admin_sidebar.php'; ?>

<div class="container-fluid">
    <div class="row justify-content-start">
        <div class="col-12 col-md-10 col-lg-9 offset-lg-2">

            <h2 class="mb-4 text-center">
                <i class="bi bi-receipt"></i> Receipts
            </h2>

            <?php while($order = mysqli_fetch_assoc($orders)): ?>
                <div class="card p-3 mb-4 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5>Receipt #<?= $order['order_id'] ?></h5>
                        <button class="btn btn-sm btn-primary" onclick="printReceipt('receipt-<?= $order['order_id'] ?>')">
                            <i class="bi bi-printer"></i> Print
                        </button>
                    </div>

                    <div id="receipt-<?= $order['order_id'] ?>" class="mt-3">
                        <table class="table table-bordered table-striped receipt-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>User Name</th>
                                    <th>Item Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $items = mysqli_query($conn, "
                                    SELECT i.name as item_name, i.price, i.category, oi.quantity, (i.price * oi.quantity) as subtotal
                                    FROM order_items oi
                                    JOIN products i ON oi.product_id = i.id
                                    WHERE oi.order_id = ".$order['order_id']."
                                ");
                                while($item = mysqli_fetch_assoc($items)): ?>
                                    <tr>
                                        <td><?= $order['order_id'] ?></td>
                                        <td><?= htmlspecialchars($order['user_name']) ?></td>
                                        <td><?= htmlspecialchars($item['item_name']) ?></td>
                                        <td><?= htmlspecialchars($item['category']) ?></td>
                                        <td>$<?= number_format($item['price'],2) ?></td>
                                        <td><?= $item['quantity'] ?></td>
                                        <td>$<?= number_format($item['subtotal'],2) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endwhile; ?>

        </div>
    </div>
</div>


<script>
function printReceipt(id){
    const content = document.getElementById(id).innerHTML;
    const myWindow = window.open('', 'Print', 'height=600,width=900');
    myWindow.document.write('<html><head><title>Receipt</title>');
    myWindow.document.write('<link rel="stylesheet" href="../assets/css/bootstrap.min.css">');
    myWindow.document.write('<link rel="stylesheet" href="admin/assets/css/admin.css">'); 
    myWindow.document.write('</head><body>');
    myWindow.document.write(content);
    myWindow.document.write('</body></html>');
    myWindow.document.close();
    myWindow.print();
}
</script>
<?php include 'includes/admin_footer.php'; ?>
<link rel="stylesheet" href="admin/assets/css/admin.css">
<script src="admin/assets/js/admin.js"></script>