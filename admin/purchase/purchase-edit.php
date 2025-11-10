<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../admin-login.php");
    exit();
}
include '../db.php';

$purchase_id = intval($_GET['id']);
$purchase = mysqli_query($conn, "SELECT * FROM purchases WHERE id = $purchase_id");
$purchase_data = mysqli_fetch_assoc($purchase);

// Update purchase
if (isset($_POST['update_purchase'])) {
    $vendor_id = $_POST['vendor_id'];
    $purchase_date = $_POST['purchase_date'];
    $status = $_POST['status'];
    
    mysqli_query($conn, "UPDATE purchases SET vendor_id = '$vendor_id', purchase_date = '$purchase_date', status = '$status' WHERE id = $purchase_id");

    // Delete old items
    mysqli_query($conn, "DELETE FROM purchase_items WHERE purchase_id = $purchase_id");

    if (isset($_POST['product_id'])) {
        foreach ($_POST['product_id'] as $index => $product_id) {
            $quantity = $_POST['quantity'][$index];
            $unit_price = $_POST['unit_price'][$index];
            mysqli_query($conn, "INSERT INTO purchase_items (purchase_id, product_id, quantity, unit_price) VALUES ('$purchase_id', '$product_id', '$quantity', '$unit_price')");
        }
    }

    $_SESSION['success'] = "Purchase updated successfully.";
    header("Location: purchase-view.php");
    exit();
}

// Load vendors and products
$vendors = mysqli_query($conn, "SELECT * FROM vendors");
$products = mysqli_query($conn, "SELECT * FROM products");

// Load current purchase items
$items = mysqli_query($conn, "SELECT * FROM purchase_items WHERE purchase_id = $purchase_id");
?>

    <?php include 'admin-header.php'; ?>
<div class="container mt-4">
    <h3>Edit Purchase</h3>
    <form method="post">
        <div class="mb-3">
            <label>Vendor</label>
            <select name="vendor_id" class="form-control" required>
                <?php while ($v = mysqli_fetch_assoc($vendors)): ?>
                    <option value="<?= $v['id'] ?>" <?= $v['id'] == $purchase_data['vendor_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($v['vendor_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Purchase Date</label>
            <input type="date" name="purchase_date" class="form-control" value="<?= $purchase_data['purchase_date'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="Pending" <?= $purchase_data['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Completed" <?= $purchase_data['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
            </select>
        </div>

        <hr>
        <h5>Purchase Items</h5>
        <div id="items-container">
            <?php while ($item = mysqli_fetch_assoc($items)): ?>
                <div class="row mb-2 item-row">
                    <div class="col-md-5">
                        <select name="product_id[]" class="form-control" required>
                            <?php
                            mysqli_data_seek($products, 0);
                            while ($p = mysqli_fetch_assoc($products)): ?>
                                <option value="<?= $p['id'] ?>" <?= $p['id'] == $item['product_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p['title']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="quantity[]" class="form-control" value="<?= $item['quantity'] ?>" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" step="0.01" name="unit_price[]" class="form-control" value="<?= $item['unit_price'] ?>" required>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger btn-sm remove-row">x</button>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <button type="button" id="add-item" class="btn btn-secondary btn-sm mb-3">Add Item</button>

        <br>
        <button type="submit" name="update_purchase" class="btn btn-primary">Update Purchase</button>
    </form>
</div>

<script>
    document.getElementById('add-item').addEventListener('click', function () {
        const itemRow = `
            <div class="row mb-2 item-row">
                <div class="col-md-5">
                    <select name="product_id[]" class="form-control" required>
                        <?php mysqli_data_seek($products, 0);
                        while ($p = mysqli_fetch_assoc($products)): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['title']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" name="quantity[]" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <input type="number" step="0.01" name="unit_price[]" class="form-control" required>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm remove-row">x</button>
                </div>
            </div>`;
        document.getElementById('items-container').insertAdjacentHTML('beforeend', itemRow);
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-row')) {
            e.target.closest('.item-row').remove();
        }
    });
</script>
<?php include 'admin-footer.php'; ?>
