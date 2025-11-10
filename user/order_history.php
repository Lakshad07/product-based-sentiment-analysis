<?php
session_start();
include '../inc/db_connect.php';

$user_id = $_SESSION['user_id'] ?? 0;
$orders = [];

if ($user_id) {
    // Fetch Delivered and Cancelled orders
    $status = ['Delivered', 'Cancelled'];
    $placeholders = implode(',', array_fill(0, count($status), '?'));

    $sql = "SELECT * FROM orders WHERE user_id = ? AND status IN ($placeholders) ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);

    // Bind params correctly
    $types = "i" . str_repeat("s", count($status));
    $stmt->bind_param($types, $user_id, ...$status);

    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order History</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
    }
    .d-flex {
      display: flex;
    }
    .sidebar {
      background: #000;
      padding: 1rem;
      color: #fff;
      width: 250px;
      height: calc(100vh - 56px);
      position: sticky;
      top: 56px;
      flex-shrink: 0;
    }
    .sidebar a {
      color: #fff;
      margin: 0.5rem 0;
      display: block;
      text-decoration: none;
    }
    .sidebar h5 {
      margin-top: 1rem;
      margin-bottom: 1rem;
      font-size: 1.1rem;
    }
    .main-content {
      flex-grow: 1;
      padding: 1rem;
    }
    .table {
      width: 100%;
      margin-left: 0 !important;
    }
    .table th, .table td {
      text-align: left;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark sticky-top">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a href="cart.php" class="navbar-brand"><i class="bi bi-arrow-left-circle"></i> Back to PBSA</a>
    <a href="../login/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>

<div class="d-flex">
  <!-- Sidebar -->
  <div class="sidebar">
    <h5>☰ Categories</h5>
    <a href="index.php#mens-clothing">Men's Clothing</a>
    <a href="index.php#womens-clothing">Women's Clothing</a>
    <a href="index.php#electronics">Electronics</a>
    <a href="index.php#jewelery">Jewelry</a>
    <hr>
    <h5>☰ Orders</h5>
    <a href="order_history.php">Order History</a>
    <a href="order_tracking.php">Track Order</a>
    <a href="my_orders.php">My Orders</a>
  </div>

  <!-- Main Content -->
  <div class="main-content container-fluid py-4">
    <h3>Order History</h3>
    <hr class="mb-2">
    <?php if (empty($orders)): ?>
      <p>No past orders found.</p>
    <?php else: ?>
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>Order ID</th>
            <th>Date</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $order): ?>
            <tr>
              <td><?= htmlspecialchars($order['id']) ?></td>
              <td><?= date("d M Y", strtotime($order['created_at'])) ?></td>
              <td><?= htmlspecialchars($order['status']) ?></td>
              <td>
                <a href="order_detail.php?order_id=<?= htmlspecialchars($order['id']) ?>" class="btn btn-sm btn-primary">View Details</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
