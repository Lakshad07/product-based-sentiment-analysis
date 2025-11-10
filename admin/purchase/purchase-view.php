<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}
include '../db.php';
$purchases = mysqli_query($conn, "SELECT * FROM purchases ORDER BY purchase_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Purchases</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
<?php include 'admin-header.php'; ?>

<div class="container mt-5">
    <h3>All Purchases</h3>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Vendor</th>
                <th>Total Items</th>
                <th>Total Cost (₹)</th>
                <th>Purchase Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($purchases) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($purchases)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['vendor_name']) ?></td>
                    <td><?= $row['total_items'] ?></td>
                    <td>₹<?= number_format($row['total_cost'], 2) ?></td>
                    <td><?= date('d-M-Y H:i A', strtotime($row['purchase_date'])) ?></td>
                    <td>
                        <a href="purchase-edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                        <a href="purchase-delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this purchase?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6" class="text-center">No purchases found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
