<?php
session_start();
include '../includes/db_connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../customer/login.php");
    exit();
}

// ============ Get Order ID ============
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("Invalid order ID");
}

$order_id = intval($_GET['id']);
$error = '';
$success = '';

/* =======================
   Fetch Order Data
======================= */
$stmt = $conn->prepare("
    SELECT o.*, u.name AS user_name, u.email AS user_email
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.id = ?
");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$order){
    die("Order not found");
}

/* =======================
   Fetch Order Items
======================= */
$items = [];
$stmt = $conn->prepare("
    SELECT oi.*, p.name AS product_name, p.price AS original_price
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result_items = $stmt->get_result();

while($row = $result_items->fetch_assoc()){
    $items[] = $row;
}
$stmt->close();

/* =======================
   Fetch Users + Products
======================= */
$users = $conn->query("SELECT id, name, email FROM users ORDER BY name ASC");
$products = $conn->query("SELECT id, name, price FROM products ORDER BY name ASC");

/* =======================
   Handle Save Update
======================= */
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $user_id = intval($_POST['user_id']);
    $status = $_POST['status'];

    $product_ids = $_POST['product_id'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    $prices = $_POST['price'] ?? [];

    if($user_id <= 0){
        $error = "Please select a user.";
    } else {

        $new_total = 0;
        $new_items = [];

        for($i=0; $i<count($product_ids); $i++){
            $pid = intval($product_ids[$i]);
            $qty = intval($quantities[$i]);
            $price = floatval($prices[$i]);

            if($pid > 0 && $qty > 0){
                $new_items[] = [
                    'product_id' => $pid,
                    'qty' => $qty,
                    'price' => $price
                ];
                $new_total += $qty * $price;
            }
        }

        $stmt = $conn->prepare("UPDATE orders SET user_id=?, status=?, total_price=? WHERE id=?");
        $stmt->bind_param("isdi", $user_id, $status, $new_total, $order_id);
        $stmt->execute();
        $stmt->close();

        $conn->query("DELETE FROM order_items WHERE order_id=$order_id");

        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach($new_items as $item){
            $stmt->bind_param("iiid", $order_id, $item['product_id'], $item['qty'], $item['price']);
            $stmt->execute();
        }
        $stmt->close();

        header("Location: orders.php");
        exit();
    }
}
?>

<?php include 'includes/admin_header.php'; ?>
<?php include 'includes/admin_sidebar.php'; ?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-7">
            <div class="card p-4 mt-5 shadow-sm">

                <div class="mb-3">
                    <h3><i class="bi bi-pencil-square"></i> Edit Order #<?= $order_id ?></h3>
                </div>

                <?php if($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST" id="editForm">

                    <!-- USER -->
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-person-circle"></i> User</label>
                        <select name="user_id" class="form-select" required>
                            <?php while($u = $users->fetch_assoc()): ?>
                                <option value="<?= $u['id'] ?>" <?= $u['id']==$order['user_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($u['name'].' ('.$u['email'].')') ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- STATUS -->
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-info-circle"></i> Status</label>
                        <select name="status" class="form-select">
                            <option value="Pending" <?= $order['status']=="Pending" ? 'selected':'' ?>>Pending</option>
                            <option value="Confirmed" <?= $order['status']=="Confirmed" ? 'selected':'' ?>>Confirmed</option>
                            <option value="Completed" <?= $order['status']=="Completed" ? 'selected':'' ?>>Completed</option>
                        </select>
                    </div>

                    <!-- ITEMS -->
                    <label class="form-label"><i class="bi bi-box-seam"></i> Products</label>
                    <div id="itemsArea">
                        <?php foreach($items as $it): ?>
                        <div class="row g-2 align-items-center mb-2 product-row">
                            <div class="col">
                                <select name="product_id[]" class="form-select product-select">
                                    <?php 
                                    $products->data_seek(0);
                                    while($p = $products->fetch_assoc()): 
                                    ?>
                                    <option value="<?= $p['id'] ?>"
                                        data-price="<?= $p['price'] ?>"
                                        <?= $p['id']==$it['product_id'] ? 'selected':'' ?>>
                                        <?= htmlspecialchars($p['name'].' — $'.number_format($p['price'],2)) ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="col-2">
                                <input type="number" name="quantity[]" class="form-control qty-input"
                                       value="<?= $it['quantity'] ?>" min="1">
                            </div>

                            <div class="col-2">
                                <input type="text" name="price[]" class="form-control price-input"
                                       value="<?= $it['price'] ?>" readonly>
                            </div>

                            <div class="col-auto">
                                <button type="button" class="btn btn-danger btn-remove">&times;</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <button type="button" id="addRow" class="btn btn-purple mt-2">Add Product</button>

                    <div class="mt-4 text-end">
                        <h4>Total: $<span id="totalDisplay">0.00</span></h4>
                    </div>

                    <button type="submit" class="btn btn-purple mt-3">Save Changes</button>
                     <a href="orders.php" class="btn btn-secondary mt-3">Back</a>
                    
                    
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function recalc(){
    let total = 0;
    document.querySelectorAll('.product-row').forEach(row=>{
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        total += price * qty;
    });
    document.getElementById('totalDisplay').textContent = total.toFixed(2);
}

document.addEventListener('change', function(e){
    if(e.target.classList.contains('product-select')){
        const row = e.target.closest('.product-row');
        const price = e.target.options[e.target.selectedIndex].getAttribute('data-price');
        row.querySelector('.price-input').value = parseFloat(price).toFixed(2);
        recalc();
    }
    if(e.target.classList.contains('qty-input')){
        recalc();
    }
});

document.addEventListener('click', function(e){
    if(e.target.classList.contains('btn-remove')){
        e.target.closest('.product-row').remove();
        recalc();
    }
});

document.getElementById('addRow').addEventListener('click', function(){
    const area = document.getElementById('itemsArea');
    const first = area.querySelector('.product-row');
    const clone = first.cloneNode(true);

    clone.querySelector('.product-select').value = "";
    clone.querySelector('.qty-input').value = 1;
    clone.querySelector('.price-input').value = "";

    area.appendChild(clone);
});

document.addEventListener('DOMContentLoaded', recalc);
</script>

