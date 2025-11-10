<?php
session_start();
require_once '../inc/db_connect.php';

$order_id = $_GET['order_id'] ?? 0;

$query = "SELECT o.id, o.order_date, u.username, p.product_name, oi.quantity, oi.price, oi.total_price
          FROM orders o
          JOIN users u ON o.user_id = u.id
          JOIN order_items oi ON o.id = oi.order_id
          JOIN mytable p ON oi.product_id = p.id
          WHERE o.id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Order Details - ID #<?= htmlspecialchars($order_id) ?></h3>
  <table class="table table-bordered">
    <thead class="table-secondary">
      <tr>
        <th>Product</th>
        <th>Qty</th>
        <th>Unit Price</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
    <?php $total = 0; while ($row = $result->fetch_assoc()): $total += $row['total_price']; ?>
      <tr>
        <td><?= htmlspecialchars($row['product_name']) ?></td>
        <td><?= $row['quantity'] ?></td>
        <td>₹<?= number_format($row['price'], 2) ?></td>
        <td>₹<?= number_format($row['total_price'], 2) ?></td>
      </tr>
    <?php endwhile; ?>
      <tr>
        <td colspan="3" class="text-end fw-bold">Total</td>
        <td class="fw-bold">₹<?= number_format($total, 2) ?></td>
      </tr>
    </tbody>
  </table>
  <a href="order_list.php" class="btn btn-secondary">Back to Orders</a>
</div>
</body>
</html>
