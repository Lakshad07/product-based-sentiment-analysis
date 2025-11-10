<?php
session_start();
include '../inc/db_connect.php';

$user_id = $_SESSION['user_id'] ?? 0;
$orders = [];

if ($user_id) {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $user_id);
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
  <title>My Orders</title>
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
      display: block;
      margin: 0.5rem 0;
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

    .container-fluid {
      margin-top: 20px;
    }

    .content-container {
      margin-top: 2rem;
      text-align: left;
    }

    h3 {
      text-align: left;
    }

    .table {
      width: 100%;
      margin-left: 0 !important;
    }

    .table th, .table td {
      text-align: left;
    }

    .btn {
      margin-right: 10px;
    }
  </style>
</head>
<body>

<!-- Top Navbar -->
<nav class="navbar navbar-dark bg-dark sticky-top">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a href="index.php" class="navbar-brand"><i class="bi bi-arrow-left-circle"></i> Back to PBSA</a>
    <a href="../login/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>

<!-- Sidebar + Main Content Wrapper -->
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
  <div class="main-content container-fluid py-4 content-container">
    <h3>Your Orders</h3>
    <hr>
    <?php if (empty($orders)): ?>
      <p>You haven't placed any orders yet.</p>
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
                <a href="order_detail.php?order_id=<?= htmlspecialchars($order['id']) ?>" class="btn btn-sm btn-info">View Details</a>
                <?php if (strtolower($order['status']) === 'pending'): ?>
                  <a href="cancel_order.php?order_id=<?= $order['id'] ?>" class="btn btn-sm btn-danger">Cancel Order</a>
                <?php endif; ?>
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
