<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../../admin-login.php');
    exit();
}

include '../../inc/db_connect.php'; // Corrected path

$success = '';
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $vendorName = mysqli_real_escape_string($conn, $_POST['vendor_name']);
    $vendorEmail = mysqli_real_escape_string($conn, $_POST['vendor_email']);
    $vendorPhone = mysqli_real_escape_string($conn, $_POST['vendor_phone']);
    $vendorAddress = mysqli_real_escape_string($conn, $_POST['vendor_address']);

    $productId = (int) $_POST['product_id'];
    $quantity = (int) $_POST['quantity'];
    $purchasePrice = (float) $_POST['purchase_price'];
    $totalAmount = $quantity * $purchasePrice;

    if ($quantity < 1 || $purchasePrice <= 0) {
        $errors[] = "Invalid quantity or price.";
    } else {
        // Insert into vendors table
        $insertVendor = "INSERT INTO vendors (name, email, phone, address) 
                         VALUES ('$vendorName', '$vendorEmail', '$vendorPhone', '$vendorAddress')";

        if (mysqli_query($conn, $insertVendor)) {
            $vendorId = mysqli_insert_id($conn);

            // Insert into purchases table
            $insertPurchase = "INSERT INTO purchases (vendor_id, product_id, quantity, purchase_price, total_amount)
                               VALUES ('$vendorId', '$productId', '$quantity', '$purchasePrice', '$totalAmount')";

            if (mysqli_query($conn, $insertPurchase)) {
                $success = "Vendor and Purchase added successfully!";
            } else {
                $errors[] = "Failed to insert purchase: " . mysqli_error($conn);
            }
        } else {
            $errors[] = "Failed to insert vendor: " . mysqli_error($conn);
        }
    }
}

// Fetch products
$productOptions = mysqli_query($conn, "SELECT id, title FROM mytable");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Vendor & Purchase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f7f9fc; }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h3 { margin-bottom: 25px; }
    </style>
</head>
<body>

<?php include '../admin-header.php'; ?>

<div class="container mt-5 mb-5">
    <h3 class="text-primary">Add Vendor & Purchase</h3>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $e) echo "<li>$e</li>"; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST">
        <h5 class="fw-semibold">Vendor Information</h5>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Name</label>
                <input type="text" name="vendor_name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="vendor_email" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" name="vendor_phone" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Address</label>
                <input type="text" name="vendor_address" class="form-control" required>
            </div>
        </div>

        <h5 class="fw-semibold mt-4">Purchase Details</h5>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Select Product</label>
                <select name="product_id" class="form-select" required>
                    <option value="">-- Select Product --</option>
                    <?php while ($prod = mysqli_fetch_assoc($productOptions)): ?>
                        <option value="<?= $prod['id'] ?>"><?= htmlspecialchars($prod['title']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control" required min="1">
            </div>
            <div class="col-md-3">
                <label class="form-label">Purchase Price</label>
                <input type="number" step="0.01" name="purchase_price" class="form-control" required min="0">
            </div>
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-primary btn-lg">Submit</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
