<?php
session_start();

// Session timeout security
$timeout_duration = 1800;
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: ../login/login.php?timeout=1");
    exit;
}
$_SESSION['LAST_ACTIVITY'] = time();

if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login.php");
    exit;
}

// Secure include
include $_SERVER['DOCUMENT_ROOT'] . '/product based sentiment analysis/inc/db_connect.php';

// Fetch vendors
$vendors = mysqli_query($conn, "SELECT * FROM vendors ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vendor Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/product based sentiment analysis/admin/admin-header.php'; ?>

<div class="container mt-5 mb-5">
    <h3 class="text-primary mb-4">Manage Vendors</h3>

    <?php if (isset($_GET['status'])): ?>
        <?php if ($_GET['status'] == 'deleted'): ?>
            <div class="alert alert-success">Vendor deleted successfully!</div>
        <?php elseif ($_GET['status'] == 'updated'): ?>
            <div class="alert alert-success">Vendor updated successfully!</div>
        <?php else: ?>
            <div class="alert alert-danger">Action failed. Please try again.</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Registered On</th>
                    <th style="width: 180px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($vendors) > 0): ?>
                    <?php while ($vendor = mysqli_fetch_assoc($vendors)): ?>
                    <tr>
                        <td><?= $vendor['id'] ?></td>
                        <td><?= htmlspecialchars($vendor['name']) ?></td>
                        <td><?= htmlspecialchars($vendor['email']) ?></td>
                        <td><?= htmlspecialchars($vendor['phone']) ?></td>
                        <td><?= htmlspecialchars($vendor['address']) ?></td>
                        <td><?= isset($vendor['created_at']) ? htmlspecialchars($vendor['created_at']) : '-' ?></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="vendor-edit.php?id=<?= $vendor['id'] ?>" class="btn btn-sm btn-primary">
                                    Edit
                                </a>
                                <a href="vendor-delete.php?id=<?= $vendor['id'] ?>" 
                                   onclick="return confirm('Are you sure you want to delete this vendor?');" 
                                   class="btn btn-sm btn-outline-danger">
                                    Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center">No vendors found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
