<?php
session_start();
include '../includes/db_connect.php';

// حماية الأدمن
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../customer/login.php");
    exit();
}

// استقبال البحث والفلترة
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_status = isset($_GET['status']) ? trim($_GET['status']) : 'All';

// جلب الأوردرز
$sql = "SELECT o.id, o.user_id, o.total_price, o.status, o.created_at, 
               u.name AS user_name, u.email AS user_email
        FROM orders o
        JOIN users u ON o.user_id = u.id
        WHERE 1=1";

$params = [];

if($search !== ''){
    $sql .= " AND (u.name LIKE ? OR u.email LIKE ? OR o.id = ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = is_numeric($search) ? (int)$search : 0;
}

if($filter_status !== '' && $filter_status !== 'All'){
    $sql .= " AND o.status = ?";
    $params[] = $filter_status;
}

$sql .= " ORDER BY o.id DESC";

$stmt = $conn->prepare($sql);

if($stmt){
    if(count($params) > 0){
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $orders_result = $stmt->get_result();
} else {
    die("Query prepare failed: " . $conn->error);
}


// جلب عناصر الأوردر
$order_ids = [];
$orders_list = [];

while($row = $orders_result->fetch_assoc()){
    $order_ids[] = $row['id'];
    $orders_list[$row['id']] = $row;
}

$order_items_map = [];

if(!empty($order_ids)){
    $ids_placeholder = implode(',', array_fill(0, count($order_ids), '?'));
    $items_sql = "SELECT oi.order_id, oi.product_id, oi.quantity, oi.price, p.name AS product_name
                  FROM order_items oi
                  JOIN products p ON oi.product_id = p.id
                  WHERE oi.order_id IN ($ids_placeholder)
                  ORDER BY oi.id ASC";
    
    $stmt2 = $conn->prepare($items_sql);
    $types = str_repeat('i', count($order_ids));
    $stmt2->bind_param($types, ...$order_ids);
    $stmt2->execute();
    $items_result = $stmt2->get_result();

    while($it = $items_result->fetch_assoc()){
        $order_items_map[$it['order_id']][] = $it;
    }

    $stmt2->close();
}

?>

<?php include 'includes/admin_header.php'; ?>
<?php include 'includes/admin_sidebar.php'; ?>

<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><i class="bi bi-bag-check"></i> Order Management</h2>

        <div class="p-2 rounded" style="background:#6f42c1;">
            <a href="add_order.php" class="text-white fw-bold" style="text-decoration:none;">
                <i class="bi bi-plus-circle"></i> Add Order
            </a>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="card p-3 mb-4 shadow-sm">
        <form method="GET" class="d-flex gap-3 align-items-end flex-wrap">
          <div class="d-flex gap-2 align-items-end">
    
    <div class="d-flex flex-column" style="width: 530px;">
        <label for="search"><i class="bi bi-search"></i> Search</label>
        <input type="text" id="search" name="search" placeholder="Search..." 
               class="form-control" value="<?= htmlspecialchars($search) ?>">
    </div>

    <div class="d-flex flex-column" style="width: 530px;">
        <label for="status"><i class="bi bi-funnel"></i> Status</label>
        <select id="status" name="status" class="form-select">
            <option value="All">All Statuses</option>
            <option value="Pending"   <?= $filter_status=="Pending" ? 'selected' : '' ?>>Pending</option>
            <option value="Confirmed" <?= $filter_status=="Confirmed" ? 'selected' : '' ?>>Confirmed</option>
            <option value="Canceled" <?= $filter_status=="Canceled" ? 'selected' : '' ?>>Canceled</option>
            <option value="Completed" <?= $filter_status=="Completed" ? 'selected' : '' ?>>Completed</option>
        </select>
    </div>

</div>

            
            <div>
                <button type="submit" class="btn text-white fw-bold px-4"
                        style="background:#6f42c1; border-radius:6px;">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>

        </form>
    </div>

    <!-- Orders Table -->
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Order Date</th>
                    <th>Status</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

<?php if(empty($orders_list)): ?>
    <tr><td colspan="8" class="text-center">No orders found</td></tr>
<?php else: ?>

<?php foreach($orders_list as $order): 
    $items = isset($order_items_map[$order['id']]) ? $order_items_map[$order['id']] : [];
?>

<tr>

    <td><?= $order['id'] ?></td>
    <td><?= htmlspecialchars($order['user_name']) ?></td>
    <td><?= htmlspecialchars($order['user_email']) ?></td>
    <td><?= htmlspecialchars($order['created_at']) ?></td>

    <!-- Display Status -->
    <td>
        <span class="badge 
            <?php if($order['status']=="Pending") echo "bg-warning"; ?>
            <?php if($order['status']=="Confirmed") echo "bg-primary"; ?>
            <?php if($order['status']=="Canceled") echo "bg-danger"; ?>
            <?php if($order['status']=="Completed") echo "bg-success"; ?>
        ">
            <?= $order['status'] ?>
        </span>
    </td>

    <!-- Items -->
    <td>
        <?php if(empty($items)): ?>
            <div class="text-muted">No items</div>
        <?php else: ?>
            <?php foreach($items as $it): ?>
                <div>
                    <strong><?= htmlspecialchars($it['product_name']) ?></strong>
                    x<?= (int)$it['quantity'] ?> —
                    $<?= number_format($it['price']*$it['quantity'],2) ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </td>

    <td>$<?= number_format($order['total_price'],2) ?></td>

    <!-- Actions -->
     <!-- Actions -->
<td>

    <!-- Dropdown change status -->
    <form method="POST" action="update_status.php" class="d-flex gap-2 align-items-center">
        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">

        <select name="new_status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="Pending"   <?= $order['status']=='Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="Confirmed" <?= $order['status']=='Confirmed' ? 'selected' : '' ?>>Confirmed</option>
            <option value="Canceled" <?= $order['status']=='canceled' ? 'selected' : '' ?>>Canceled</option>
            <option value="Completed" <?= $order['status']=='Completed' ? 'selected' : '' ?>>Completed</option>
        </select>
    </form>

    <div class="d-flex gap-2 mt-2">

        <!-- ✔ Edit يظهر في كل الحالات -->
        <a href="edit_order.php?id=<?= $order['id'] ?>" 
           class="btn text-white px-3 py-1 fw-bold"
           style="background:#6f42c1; border-radius:6px;">
            <i class="bi bi-pencil-square"></i> Edit
        </a>

        <!-- ❌ Delete يظهر فقط لو Pending -->
        <?php if($order['status']=="Pending"): ?>
            <a href="delete_order.php?id=<?= $order['id'] ?>" 
               class="btn text-white px-3 py-1 fw-bold"
               style="background:#dc3545; border-radius:6px;"
               onclick="return confirm('Delete this order?');">
                <i class="bi bi-trash"></i> Delete
            </a>
        <?php endif; ?>

    </div>

</td>
    

</tr>

<?php endforeach; ?>
<?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

<?php include 'includes/admin_footer.php'; ?>
<link rel="stylesheet" href="admin/assets/css/admin.css">
<script src="admin/assets/js/admin.js"></script>