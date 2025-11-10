<?php
session_start();
include '../inc/user-session-check.php';
include '../inc/db_connect.php';

$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    echo "<h2 class='text-center text-danger mt-5'>Please log in to view your cart.</h2>";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

include '../inc/price_config.php';

$cartItems = [];
while ($row = $result->fetch_assoc()) {
    $productStmt = $conn->prepare("SELECT * FROM mytable WHERE id = ?");
    $productStmt->bind_param("i", $row['product_id']);
    $productStmt->execute();
    $productResult = $productStmt->get_result();
    if ($productResult->num_rows > 0) {
        $productData = $productResult->fetch_assoc();
        $cartItems[] = array_merge($productData, ['quantity' => $row['quantity']]);
    }
}

$orderDetails = [];
foreach ($cartItems as $item) {
    $stmtOrder = $conn->prepare("
        SELECT o.id AS order_id, o.order_date, o.status
        FROM order_items oi
        JOIN orders o ON oi.order_id = o.id
        WHERE oi.product_id = ? AND o.user_id = ?
        ORDER BY o.order_date DESC LIMIT 1
    ");
    $stmtOrder->bind_param("ii", $item['id'], $userId);
    $stmtOrder->execute();
    $resultOrder = $stmtOrder->get_result();
    if ($resultOrder->num_rows > 0) {
        $orderDetails[$item['id']] = $resultOrder->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body, .container, .row {
      margin: 0;
      padding: 0;
    }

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

    .cart-card {
      margin-bottom: 1.5rem;
    }

    .cart-card img {
      object-fit: contain;
      height: 200px;
    }

    .cart-card:hover {
      transform: scale(1.03);
      transition: .3s ease;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid d-flex justify-content-between align-items-center" style="margin-left: 0; margin-right: 0;">
    <a href="index.php" class="navbar-brand" style="margin-left: 0;"> <i class="bi bi-arrow-left-circle"></i> Back to PBSA</a>
    <a href="../login/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>

<!-- Cart Content -->
<div class="container mt-4">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3 sidebar">
      <h5>☰ Categories</h5>
      <a href="index.php#mens-clothing">Men's Clothing</a>
      <a href="index.php#womens-clothing">Women's Clothing</a>
      <a href="index.php#electronics">Electronics</a>
      <a href="index.php#jewelery">Jewelry</a>

      <!-- Orders Section in Sidebar -->
      <h5>🛒 Your Orders</h5>
      <a href="order_history.php">Order History</a>
      <a href="order_tracking.php">Track Order</a>
      <a href="my_orders.php">My Orders</a>
    </div>

    <!-- Main Content -->
    <div class="col-md-9" style="margin-left: 250px;">
      <h2>Your Cart</h2>
      <div class="row">
        <?php if (empty($cartItems)): ?>
          <p class="text-center text-danger">Your cart is empty.</p>
        <?php else: ?>
          <?php foreach ($cartItems as $item): ?>
            <div class="col-md-4 mb-4">
              <div class="card cart-card h-100 text-center position-relative">
                <img src="<?= $item['image'] ?>" class="card-img-top" alt="<?= htmlspecialchars($item['title']) ?>">
                <div class="card-body">
                  <h6 class="card-title"><?= htmlspecialchars($item['title']) ?></h6>
                  <h5 class="text-success">₹<?= number_format(round($item['price'] * DISCOUNT_PRICE_MULTIPLIER, 2), 2) ?></h5>
                  <p>Quantity: <?= $item['quantity'] ?></p>
                  <p>Total: ₹<?= number_format(round($item['price'] * $item['quantity'] * DISCOUNT_PRICE_MULTIPLIER, 2), 2) ?></p>

                  <!-- Order Detail -->
                  <?php if (isset($orderDetails[$item['id']])): ?>
                    <p class="text-muted small">
                      Last ordered: <?= date("d M Y", strtotime($orderDetails[$item['id']]['order_date'])) ?><br>
                      Status: <?= htmlspecialchars($orderDetails[$item['id']]['status']) ?>
                    </p>
                  <?php endif; ?>

                  <a href="product.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-primary">View</a>
                  <form action="remove_from_cart.php" method="post" class="d-inline">
                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-heart-broken"></i> Remove</button>
                  </form>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php
  $totalPrice = 0;
  foreach ($cartItems as $item) {
    $totalPrice += $item['price'] * $item['quantity'] * DISCOUNT_PRICE_MULTIPLIER;
  }
  ?>
  <!-- Total Price -->
  <div class="d-flex justify-content-end mt-3">
    <h4>Total: ₹<?= number_format($totalPrice, 2) ?></h4>
  </div>

  <!-- Checkout Button -->
  <?php if (!empty($cartItems)): ?>
    <form action="checkout.php" method="post" class="d-flex justify-content-end mt-2">
      <input type="hidden" name="user_id" value="<?= htmlspecialchars($userId) ?>">
      <button type="submit" class="btn btn-success btn-lg">
        <i class="bi bi-bag-check"></i> Proceed to Checkout
      </button>
    </form>
  <?php endif; ?>

</div>

</body>
</html>
