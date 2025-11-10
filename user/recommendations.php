<?php
session_start();
include '../inc/user-session-check.php';
include '../inc/db_connect.php';
include '../inc/price_config.php';

$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    echo "<h2 class='text-center text-danger mt-5'>Please log in to view recommendations.</h2>";
    exit;
}

// Fetch recommended products based on user purchase history
$recommendedProducts = [];
$stmt = $conn->prepare("
    SELECT DISTINCT p.*
    FROM mytable p
    JOIN order_items oi ON p.id = oi.product_id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.user_id = ?
    ORDER BY o.order_date DESC
    LIMIT 8
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $recommendedProducts[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Recommended Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body, html {
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            background: #fff;
            font-family: Arial, sans-serif;
        }

        /* Sticky Navbar */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1020;
        }

        .container, .row {
            margin: 0;
            padding: 0;
        }

        /* Sidebar Styling */
        .sidebar {
            background: #000;
            color: #fff;
            width: 250px;
            position: fixed;
            top: 56px;
            left: 0;
            height: calc(100vh - 56px);
            padding: 1rem;
            z-index: 10;
            overflow-y: auto;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            margin: 0.5rem 0;
            font-weight: 500;
        }

        .sidebar a:hover {
            text-decoration: underline;
            color: #0d6efd;
        }

        .sidebar h5 {
            font-size: 1.1rem;
            font-weight: 600;
            margin: 1rem 0;
        }

        /* Main Content */
        .content {
            margin-left: 250px;
            padding: 1rem;
            min-height: 100vh;
            background: #f8f9fa;
        }

        /* Product Card Styling */
        .product-card {
            margin-bottom: 1.5rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            min-height: 350px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            z-index: 10;
        }

        .product-card img {
            object-fit: contain;
            height: 200px;
            border-radius: 8px 8px 0 0;
            width: 100%;
        }

        .card-body {
            padding: 1rem;

        .card-title {
            font-weight: 600;
            font-size: 1rem;
            color: #222;
            margin-bottom: 0.5rem;
        }

        .price {
            font-weight: 700;
            font-size: 1.25rem;
            color: #198754;
        }

        .btn-outline-primary {
            font-size: 0.85rem;
            padding: 0.35rem 0.75rem;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <a href="index.php" class="navbar-brand">
            <i class="bi bi-arrow-left-circle"></i> Back to PBSA
        </a>
        <a href="../login/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<!-- Sidebar -->
<div class="sidebar">
    <h5>☰ Categories</h5>
    <a href="index.php#mens-clothing">Men's Clothing</a>
    <a href="index.php#womens-clothing">Women's Clothing</a>
    <a href="index.php#electronics">Electronics</a>
    <a href="index.php#jewelery">Jewelry</a>

    <h5>🛒 Your Orders</h5>
    <a href="order_history.php">Order History</a>
    <a href="order_tracking.php">Track Order</a>
    <a href="my_orders.php">My Orders</a>
</div>

<!-- Main Content -->
<div class="container mt-4">
  <div class="row">
    <div class="col-md-3 sidebar">
      <h5>☰ Categories</h5>
      <a href="index.php#mens-clothing">Men's Clothing</a>
      <a href="index.php#womens-clothing">Women's Clothing</a>
      <a href="index.php#electronics">Electronics</a>
      <a href="index.php#jewelery">Jewelry</a>

      <h5>🛒 Your Orders</h5>
      <a href="order_history.php">Order History</a>
      <a href="order_tracking.php">Track Order</a>
      <a href="my_orders.php">My Orders</a>
    </div>

    <div class="col-md-9" style="margin-left: 250px;">
      <h2>Recommended Products for You</h2>
      <div class="row">
        <?php if (empty($recommendedProducts)): ?>
          <p class="text-center text-danger">No recommendations available yet.</p>
        <?php else: ?>
          <?php foreach ($recommendedProducts as $product): ?>
            <div class="col-md-4 mb-4">
              <div class="card product-card">
                <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['title']) ?>">
                <div class="card-body">
                  <h6 class="card-title"><?= htmlspecialchars($product['title']) ?></h6>
                  <h5 class="price">
                    ₹<?= number_format(round($product['price'] * (defined('DISCOUNT_PRICE_MULTIPLIER') ? DISCOUNT_PRICE_MULTIPLIER : 1), 2), 2) ?>
                  </h5>
                  <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-outline-primary btn-sm">View Details</a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

</body>
</html>
