<?php
session_start();
$conn = new mysqli("localhost", "swetha", "password", "pbsa");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    echo "<h2 class='text-center text-danger mt-5'>Please log in to view your wishlist.</h2>";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM wishlist WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

include '../inc/price_config.php';

$wishlistItems = [];
while ($row = $result->fetch_assoc()) {
    $productStmt = $conn->prepare("SELECT * FROM mytable WHERE id = ?");
    $productStmt->bind_param("i", $row['product_id']);
    $productStmt->execute();
    $productResult = $productStmt->get_result();
    if ($productResult->num_rows > 0) {
        $wishlistItems[] = $productResult->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Wishlist</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    /* Reset all padding and margin to align everything to the left */
    body, .container, .row {
      margin: 0;
      padding: 0;
    }

    /* Sidebar styling */
    .sidebar {
      background: #000;
      padding: 1rem;
      color: #fff;
      width: 250px;
      position: fixed; /* Fixed to the left of the screen */
      top: 56px; /* Adjusted based on navbar height */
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

    /* Adjusting the main content to align with the sidebar */
    .container-fluid {
      margin-left: 250px; /* Make space for sidebar */
      padding-top: 1rem;
    }

    .wishlist-card {
      margin-bottom: 1.5rem;
    }
    
    .wishlist-card img {
      object-fit: contain;
      height: 200px;
    }

    .wishlist-card:hover {
      transform: scale(1.03);
      transition: .3s ease;
    }

    .star-icon {
      color: #ccc;
      cursor: pointer;
      font-size: 1.3rem;
    }

    .star-icon.selected {
      color: #ffc107;
    }

    .review-card {
      background: #f9f9f9;
      border-radius: 8px;
      padding: 1rem;
      margin-bottom: 1rem;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid d-flex justify-content-between align-items-center" style="margin-left: 0; margin-right: 0;">
    <a href="index.php" class="navbar-brand" style="margin-left: 0;"> <i class="bi bi-arrow-left-circle"></i> Back to PBSA</a>
    <a href="../login/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>

<div class="container mt-4">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3 sidebar">
      <h5>☰ Categories</h5>
      <a href="index.php#mens-clothing">Men's Clothing</a>
      <a href="index.php#womens-clothing">Women's Clothing</a>
      <a href="index.php#electronics">Electronics</a>
      <a href="index.php#jewelery">Jewelry</a>
    </div>

    <!-- Main Content -->
    <div class="col-md-9" style="margin-left: 250px;"> <!-- Added margin-left to align with sidebar -->
      <h2>Your Wishlist</h2>
      <div class="row">
        <?php if (empty($wishlistItems)): ?>
          <p class="text-center text-danger">Your wishlist is empty.</p>
        <?php else: ?>
          <?php foreach ($wishlistItems as $item): ?>
            <div class="col-md-4 mb-4">
              <div class="card wishlist-card">
                <img src="<?= $item['image'] ?>" class="card-img-top" alt="<?= htmlspecialchars($item['title']) ?>">
                <div class="card-body">
                  <h6 class="card-title"><?= htmlspecialchars($item['title']) ?></h6>
                  <h5 class="text-success">₹<?= number_format(round($item['price'] * DISCOUNT_PRICE_MULTIPLIER, 2), 2) ?></h5>
                  <a href="product.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-primary">View</a>
                  <form action="remove_from_wishlist.php" method="post" class="d-inline">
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
</div>

</body>
</html>
