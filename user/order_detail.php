<?php
session_start();
include '../inc/db_connect.php';
include '../inc/price_config.php';

$orderId = $_GET['order_id'] ?? 0;

// Fetch order items for the given order ID
$orderItems = [];
$totalPrice = 0;

if ($orderId) {
    $stmt = $conn->prepare("SELECT oi.*, p.title, p.image, p.price 
                            FROM order_items oi 
                            JOIN mytable p ON oi.product_id = p.id 
                            WHERE oi.order_id = ?");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $row['calculated_price'] = round($row['price'] * DISCOUNT_PRICE_MULTIPLIER, 2);
        $row['total'] = round($row['price'] * $row['quantity'] * DISCOUNT_PRICE_MULTIPLIER, 2);
        $totalPrice += $row['total'];
        $orderItems[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Detail</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .sidebar {
      background: #000;
      padding: 1rem;
      color: #fff;
      width: 250px;
      position: fixed;
      top: 56px;
      left: 0;
      height: calc(100vh - 56px);
      z-index: 10;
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
    .container-fluid {
      margin-left: 250px;
      padding-top: 1rem;
    }
  </style>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a href="index.php" class="navbar-brand"><i class="bi bi-arrow-left-circle"></i> Back to PBSA</a>
    <a href="../login/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>

<!-- Sidebar -->
<div class="sidebar">
  <h5>☰ Orders</h5>
  <a href="order_history.php">Order History</a>
  <a href="order_detail.php?order_id=<?= htmlspecialchars($orderId) ?>">Order Detail</a>
  <a href="my_orders.php">My Orders</a>
</div>

<!-- Page Content -->
<div class="container-fluid py-5">
  <div class="card p-4 shadow text-center mb-5">
    <div class="mb-3">
      <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
    </div>
    <h2 class="text-success">Order Placed Successfully!</h2>
    <p class="mt-2">Your order ID is <strong>#<?= htmlspecialchars($orderId) ?></strong></p>
    <a href="index.php" class="btn btn-primary mt-3"><i class="bi bi-shop"></i> Continue Shopping</a>
  </div>

  <?php if (!empty($orderItems)): ?>
    <div class="card shadow">
      <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Order Summary</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <?php foreach ($orderItems as $item): ?>
            <div class="col-md-4 mb-4">
              <div class="card h-100">
                <img src="<?= $item['image'] ?>" class="card-img-top" alt="<?= htmlspecialchars($item['title']) ?>" style="height: 200px; object-fit: contain;">
                <div class="card-body">
                  <h6 class="card-title"><?= htmlspecialchars($item['title']) ?></h6>
                  <p>Quantity: <?= $item['quantity'] ?></p>
                  <p>Unit Price: ₹<?= number_format($item['calculated_price'], 2) ?></p>
                  <p>Total: <strong>₹<?= number_format($item['total'], 2) ?></strong></p>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <hr>
        <div class="text-end">
          <h4 class="text-success">Grand Total: ₹<?= number_format($totalPrice, 2) ?></h4>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>

</body>
</html>
