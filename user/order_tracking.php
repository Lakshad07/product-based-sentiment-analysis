<?php
session_start();
include '../inc/user-session-check.php';
include '../inc/db_connect.php';

$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    echo "<h2 class='text-center text-danger mt-5'>Please log in to track your orders.</h2>";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

include '../inc/price_config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Track Your Order</title>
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
    .order-card {
      border: 1px solid #ddd;
      margin-bottom: 1.5rem;
      padding: 1rem;
      border-radius: 5px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    .order-card .order-header {
      font-size: 1.2rem;
      font-weight: bold;
    }
    .order-card .order-details {
      margin-top: 1rem;
      font-size: 1.1rem;
    }
    .order-card .order-status {
      font-size: 1rem;
      font-weight: bold;
      color: #28a745;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark sticky-top">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a href="index.php" class="navbar-brand"><i class="bi bi-arrow-left-circle"></i> Back to PBSA</a>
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
    <h2>Track Your Orders</h2>
    <hr class="mb-3">
    <?php if (empty($orders)): ?>
      <p class="text-center text-danger">You have no orders to track.</p>
    <?php else: ?>
      <?php foreach ($orders as $order): ?>
        <div class="order-card">
          <div class="order-header">
            Order ID: <?= htmlspecialchars($order['id']) ?>
          </div>
          <div class="order-details">
            <p><strong>Order Date:</strong> <?= date("d M Y", strtotime($order['order_date'])) ?></p>
            <p><strong>Order Total:</strong> ₹<?= number_format($order['total_amount'], 2) ?></p>
            <p><strong>Payment Status:</strong> 
              <?= isset($order['payment_status']) && !empty($order['payment_status']) ? htmlspecialchars($order['payment_status']) : 'Not Available' ?>
            </p>
          </div>
          <div class="order-status">
            <p>Status: <?= htmlspecialchars($order['status']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
