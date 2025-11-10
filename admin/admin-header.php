<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in or not admin
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login.php");
    exit;
}
?>

<!-- Admin Header HTML -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
    <a class="navbar-brand fw-bold" href="dashboard.php">PBSA Admin</a>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <a class="nav-link" href="/product based sentiment analysis/admin/dashboard.php">Dashboard</a>
            <a class="nav-link" href="/product based sentiment analysis/admin/add_product.php">Add Product</a>
            <a class="nav-link" href="/product based sentiment analysis/admin/purchase/purchase-add.php">Add Purchase</a>
            <a class="nav-link" href="/product based sentiment analysis/admin/purchase/purchase-list.php">Purchase List</a>
            <a class="nav-link" href="/product based sentiment analysis/admin/purchase/vendor-list.php">Vendors List</a>
        </ul>
        <span class="navbar-text text-white me-3">
            Welcome, <?= htmlspecialchars($_SESSION['username']) ?>
        </span>
        <!-- Correct logout path -->
        <a class="btn btn-light" href="/product%20based%20sentiment%20analysis/login/logout.php">Logout</a>
    </div>
</nav>
