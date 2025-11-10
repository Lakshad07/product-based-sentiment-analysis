<?php
include '../../inc/db_connect.php';



$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vendor_id = $_POST['vendor_id'];
    $product_ids = $_POST['product_id'];
    $quantities = $_POST['quantity'];

    $vendor_query = mysqli_query($conn, "SELECT name FROM vendors WHERE id='$vendor_id'");
    $vendor_data = mysqli_fetch_assoc($vendor_query);
    $vendor_name = $vendor_data['name'];

    $total_items = 0;
    $total_cost = 0;
    $items_data = [];

    foreach ($product_ids as $index => $product_id) {
        $quantity = intval($quantities[$index]);
        if ($quantity < 1) continue;

        $product_query = mysqli_query($conn, "SELECT title, price FROM mytable WHERE id='$product_id'");
        $product = mysqli_fetch_assoc($product_query);

        $item_total = $quantity * $product['price'];
        $total_items += $quantity;
        $total_cost += $item_total;

        $items_data[] = [
            'product_id' => $product_id,
            'quantity' => $quantity,
            'price' => $product['price']
        ];
    }

    if ($total_items > 0) {
        $date = date('Y-m-d');
        mysqli_query($conn, "INSERT INTO purchases (vendor_name, total_items, total_cost, purchase_date) 
                             VALUES ('$vendor_name', '$total_items', '$total_cost', '$date')");
        $purchase_id = mysqli_insert_id($conn);

        foreach ($items_data as $item) {
            mysqli_query($conn, "INSERT INTO purchase_items (purchase_id, product_id, quantity, unit_price) 
                                 VALUES ('$purchase_id', '{$item['product_id']}', '{$item['quantity']}', '{$item['price']}')");
            mysqli_query($conn, "UPDATE mytable SET stock = stock + {$item['quantity']} WHERE id = '{$item['product_id']}'");
        }

        $success = "Purchase recorded successfully!";
    } else {
        $errors[] = "No valid product quantities entered.";
    }
}

$vendors = mysqli_query($conn, "SELECT * FROM vendors");
$products = mysqli_query($conn, "SELECT * FROM mytable");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Purchase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f9fc;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .form-select, .form-control {
            border-radius: 0.375rem;
        }
        h3 {
            margin-bottom: 25px;
        }
        .table th, .table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>
<?php include '../admin-header.php'; ?>


<div class="container mt-5 mb-5">
    <h3 class="text-primary">Add New Purchase</h3>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <ul class="mb-0"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul>
        </div>
    <?php endif; ?>

    <form method="POST" class="needs-validation" novalidate>
        <div class="mb-4">
            <label class="form-label fw-semibold">Select Vendor</label>
            <select name="vendor_id" class="form-select" required>
                <option value="">-- Select --</option>
                <?php while ($v = mysqli_fetch_assoc($vendors)): ?>
                    <option value="<?= $v['id'] ?>"><?= $v['name'] ?> - <?= $v['contact'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <h5 class="mb-3 fw-semibold">Product List</h5>
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Price (₹)</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($p = mysqli_fetch_assoc($products)): ?>
                    <tr>
                        <td><?= $p['title'] ?><input type="hidden" name="product_id[]" value="<?= $p['id'] ?>"></td>
                        <td>₹<?= number_format($p['price'], 2) ?></td>
                        <td><input type="number" name="quantity[]" class="form-control" value="0" min="0"></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="d-grid gap-2 mt-4">
            <button type="submit" class="btn btn-primary btn-lg">Submit Purchase</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
