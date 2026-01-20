<?php
session_start();
include '../includes/db_connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../customer/login.php");
    exit();
}

$error = '';
$success = '';

$users = $conn->query("SELECT id, name, email FROM users ORDER BY name ASC");
$products = $conn->query("SELECT id, name, price FROM products ORDER BY name ASC");

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $product_ids = isset($_POST['product_id']) ? $_POST['product_id'] : [];
    $quantities = isset($_POST['quantity']) ? $_POST['quantity'] : [];
    $prices = isset($_POST['price']) ? $_POST['price'] : [];

    if($user_id <= 0 || empty($product_ids) || count($product_ids) !== count($quantities)){
        $error = "Please select user and add at least one product with quantity.";
    } else {
        $total = 0.0;
        $items_data = [];
        for($i=0;$i<count($product_ids);$i++){
            $pid = intval($product_ids[$i]);
            $qty = intval($quantities[$i]);
            $price = floatval($prices[$i]);
            if($pid <= 0 || $qty <= 0) continue;
            $subtotal = $price * $qty;
            $total += $subtotal;
            $items_data[] = ['product_id'=>$pid, 'quantity'=>$qty, 'price'=>$price];
        }

        if(empty($items_data)){
            $error = "Please add valid products.";
        } else {
            $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, status, created_at) VALUES (?, ?, 'Pending', NOW())");
            $stmt->bind_param("id", $user_id, $total);
            if($stmt->execute()){
                $order_id = $stmt->insert_id;
                $stmt->close();

                $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                foreach($items_data as $it){
                    $stmt2->bind_param("iiid", $order_id, $it['product_id'], $it['quantity'], $it['price']);
                    $stmt2->execute();
                }
                $stmt2->close();

                $success = "Order #$order_id added successfully.";
                header("Location: orders.php");
                exit();
            } else {
                $error = "DB Error: " . $conn->error;
            }
        }
    }
}
?>

<?php include 'includes/admin_header.php'; ?>
<?php include 'includes/admin_sidebar.php'; ?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-7">
            <div class="card p-4 mt-5 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 style="color:#6f42c1;"><i class="bi bi-plus-circle"></i> Add New Order</h3>
                </div>

                <?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                <?php if($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

                <form method="POST" id="orderForm">
                    <div class="mb-3">
                        <label><i class="bi bi-person-fill"></i> User</label>
                        <select name="user_id" class="form-control" required>
                            <option value="">-- Select User --</option>
                            <?php while($u = $users->fetch_assoc()): ?>
                                <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['name'].' ('.$u['email'].')') ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div id="productsArea">
                        <label><i class="bi bi-box-seam"></i> Products</label>
                        <div class="product-row d-flex gap-2 align-items-center mb-2" data-index="0">
                            <select name="product_id[]" class="form-control product-select" style="flex:1;">
                                <option value="">-- Select product --</option>
                                <?php $products->data_seek(0); while($p = $products->fetch_assoc()): ?>
                                    <option value="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>"><?= htmlspecialchars($p['name'].' — $'.number_format($p['price'],2)) ?></option>
                                <?php endwhile; ?>
                            </select>
                            <input type="number" name="quantity[]" class="form-control qty-input" value="1" min="1" style="width:80px;">
                            <input type="text" name="price[]" class="form-control price-input" placeholder="Price" readonly style="width:100px;">
                            <button type="button" class="btn btn-danger btn-sm remove-row" title="Remove" style="display:none;">&times;</button>
                        </div>
                    </div>

                    <div class="mt-2">
                        <button type="button" id="addProductBtn" class="btn" style="background:#6f42c1; color:#fff;">Add Another Product</button>
                    </div>

                    <div class="mt-3 text-end">
                        <h5>Total: $<span id="totalValue">0.00</span></h5>
                    </div>

                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn" style="background:#6f42c1; color:#fff;">Create Order</button>
                        <a href="orders.php" class="btn" style="background-color:#6c757d;color:white;border:none;padding:10px 20px;border-radius:5px; display:flex; align-items:center; gap:6px; text-decoration:none;">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const productsArea = document.getElementById('productsArea');
    const addBtn = document.getElementById('addProductBtn');
    const totalSpan = document.getElementById('totalValue');

    function recalcTotal(){
        let total = 0;
        document.querySelectorAll('#productsArea .product-row').forEach(row=>{
            const priceInput = row.querySelector('.price-input');
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const price = parseFloat(priceInput.value) || 0;
            total += price * qty;
        });
        totalSpan.textContent = total.toFixed(2);
    }

    function onProductChange(row){
        const sel = row.querySelector('.product-select');
        const priceInput = row.querySelector('.price-input');
        const selectedOpt = sel.options[sel.selectedIndex];
        const price = selectedOpt ? selectedOpt.getAttribute('data-price') || 0 : 0;
        priceInput.value = parseFloat(price).toFixed(2);
        recalcTotal();
    }

    productsArea.addEventListener('change', function(e){
        if(e.target.classList.contains('product-select')){
            const row = e.target.closest('.product-row');
            onProductChange(row);
        }
        if(e.target.classList.contains('qty-input')){
            recalcTotal();
        }
    });

    productsArea.addEventListener('click', function(e){
        if(e.target.classList.contains('remove-row')){
            const row = e.target.closest('.product-row');
            row.remove();
            recalcTotal();
        }
    });

    addBtn.addEventListener('click', function(){
        const idx = productsArea.querySelectorAll('.product-row').length;
        const firstRow = productsArea.querySelector('.product-row');
        const clone = firstRow.cloneNode(true);
        clone.dataset.index = idx;
        clone.querySelector('.product-select').value = '';
        clone.querySelector('.price-input').value = '';
        clone.querySelector('.qty-input').value = 1;
        clone.querySelector('.remove-row').style.display = 'inline-block';
        productsArea.appendChild(clone);
    });

    productsArea.querySelectorAll('.product-row').forEach(r=>{
        onProductChange(r);
    });

    document.getElementById('orderForm').addEventListener('submit', recalcTotal);
});
</script>