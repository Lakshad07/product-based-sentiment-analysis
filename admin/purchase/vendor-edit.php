<?php
session_start();
include '../inc/admin-session-check.php';
include '../inc/db_connect.php';

// Get vendor ID
if (!isset($_GET['id'])) {
    header('Location: vendor-list.php?status=error');
    exit();
}

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM vendors WHERE id = $id");

if (mysqli_num_rows($query) == 0) {
    header('Location: vendor-list.php?status=error');
    exit();
}

$vendor = mysqli_fetch_assoc($query);

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $update = mysqli_query($conn, "
        UPDATE vendors 
        SET name = '$name', email = '$email', phone = '$phone', address = '$address' 
        WHERE id = $id
    ");

    if ($update) {
        header('Location: vendor-list.php?status=updated');
        exit();
    } else {
        echo "<div class='alert alert-danger'>Update failed. Try again!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Vendor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include '../inc/admin-header.php'; ?>

<div class="container mt-5">
    <h3 class="text-primary mb-4">Edit Vendor</h3>

    <form method="POST" class="p-4 bg-light rounded">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($vendor['name']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($vendor['email']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($vendor['phone']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" required><?= htmlspecialchars($vendor['address']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-success">Update Vendor</button>
        <a href="vendor-list.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
