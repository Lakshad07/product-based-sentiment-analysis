<?php
session_start();
require_once '../inc/db_connect.php';

// (Optional) Add admin authentication check here

$query = "SELECT o.id, u.username, o.order_date, SUM(oi.total_price) AS order_total
          FROM orders o
          JOIN users u ON o.user_id = u.id
          JOIN order_items oi ON o.id = oi.order_id
          GROUP BY o.id, u.username, o.order_date
          ORDER BY o.order_date DESC";

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - All Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>All Orders</h3>
  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>Order ID</th>
        <th>User</th>
        <th>Order Date</th>
        <th>Total Amount</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['username']) ?></td>
        <td><?= $row['order_date'] ?></td>
        <td>₹<?= number_format($row['order_total'], 2) ?></td>
        <td><a href="order_detail.php?order_id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">View</a></td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
