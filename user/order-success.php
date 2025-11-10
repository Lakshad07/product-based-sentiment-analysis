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
  <title>Order Placed</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a href="cart.php" class="navbar-brand"><i class="bi bi-arrow-left-circle"></i> Back to PBSA</a>
    <a href="../login/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>

<div class="container py-5">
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
      <div class="card-body p-0">
        <table class="table mb-0">
          <thead class="table-light">
            <tr>
              <th>Product</th>
              <th>Quantity</th>
              <th>Unit Price</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orderItems as $item): ?>
              <tr>
                <td>
                  <img src="<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['title']) ?>" style="height: 50px; width: 50px; object-fit: contain; margin-right: 10px;">
                  <?= htmlspecialchars($item['title']) ?>
                </td>
                <td><?= $item['quantity'] ?></td>
                <td><?= format_inr($item['calculated_price']) ?></td>
                <td><strong><?= format_inr($item['total']) ?></strong></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <hr class="my-2">
        <div class="text-end pe-3">
          <h4 class="text-success">Grand Total: <?= format_inr($totalPrice) ?></h4>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>

</body>
</html>
