<?php
session_start();
include '../inc/db_connect.php';
include '../inc/sentiment_engine.php';
include '../inc/price_config.php';

$productId = $_GET['id'] ?? null;
if (!$productId) { echo "<h2 class='text-center text-danger mt-5'>Invalid product ID.</h2>"; exit; }

// Fetch selected product
$stmt = $conn->prepare("SELECT * FROM mytable WHERE id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$selectedProduct = $stmt->get_result()->fetch_assoc();
if (!$selectedProduct) { echo "<h2 class='text-center text-danger mt-5'>Product not found.</h2>"; exit; }

// Pricing
$originalPrice = round($selectedProduct['price'] * ACTUAL_PRICE_MULTIPLIER, 2);
$discountPrice = round($selectedProduct['price'] * DISCOUNT_PRICE_MULTIPLIER, 2);

// Ratings
$ratingStmt = $conn->prepare("SELECT AVG(rating_rate) AS avg_rating, COUNT(*) AS rating_count FROM reviews WHERE product_id = ?");
$ratingStmt->bind_param("i", $productId);
$ratingStmt->execute();
$ratingData = $ratingStmt->get_result()->fetch_assoc();
$avgRating = round($ratingData['avg_rating'] ?? 0, 1);
$ratingCount = $ratingData['rating_count'] ?? 0;

// Real-time sentiment (avg polarity)
$polarityStmt = $conn->prepare("SELECT AVG(polarity) AS avg_polarity FROM reviews WHERE product_id = ?");
$polarityStmt->bind_param("i", $productId);
$polarityStmt->execute();
$avgPolarity = $polarityStmt->get_result()->fetch_assoc()['avg_polarity'];

if ($avgPolarity === null) {
    $realSentiment = "No sentiment data yet.";
    $sentimentClass = "";
} elseif ($avgPolarity > 0.1) {
    $realSentiment = "Positive";
    $sentimentClass = "sentiment-positive";
} elseif ($avgPolarity < -0.1) {
    $realSentiment = "Negative";
    $sentimentClass = "sentiment-negative";
} else {
    $realSentiment = "Neutral";
    $sentimentClass = "sentiment-neutral";
}

// Handle review form
if (isset($_POST['submit_review']) && isset($_SESSION['user_id'])) {
    $rating = intval($_POST['rating']);
    $review_text = trim($_POST['review_text']);
    $user_id = $_SESSION['user_id'];

    $sentiment_label = detect_sentiment($rating, $review_text);
    $polarity_score = detect_polarity($review_text);

    $insert = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating_rate, comment, sentiment, polarity, created_at) 
                              VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $insert->bind_param("iiissd", $productId, $user_id, $rating, $review_text, $sentiment_label, $polarity_score);
    $insert->execute();
    header("Location: product.php?id=$productId");
    exit;
}

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

$totalReviewsStmt = $conn->prepare("SELECT COUNT(*) AS total FROM reviews WHERE product_id = ?");
$totalReviewsStmt->bind_param("i", $productId);
$totalReviewsStmt->execute();
$totalReviews = $totalReviewsStmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalReviews / $limit);

// Fetch paginated reviews
$reviewStmt = $conn->prepare("SELECT r.rating_rate, r.comment, u.username, r.created_at 
                              FROM reviews r 
                              JOIN users u ON r.user_id = u.id 
                              WHERE r.product_id = ? 
                              ORDER BY r.created_at DESC 
                              LIMIT ?, ?");
$reviewStmt->bind_param("iii", $productId, $offset, $limit);
$reviewStmt->execute();
$reviewResult = $reviewStmt->get_result();

// Related products
$relatedStmt = $conn->prepare("SELECT * FROM mytable WHERE category = ? AND id != ? LIMIT 4");
$relatedStmt->bind_param("si", $selectedProduct['category'], $productId);
$relatedStmt->execute();
$relatedResult = $relatedStmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($selectedProduct['title']) ?> - Product Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .star-icon { color: #ccc; font-size: 1.3rem; cursor: pointer; }
    .star-icon.filled { color: #ffc107; }
    .review-card { background: #f9f9f9; border-radius: 8px; padding: 1rem; margin-bottom: 1rem; }
    .related-card { height: 100%; display: flex; flex-direction: column; }
    .related-card img { object-fit: contain; height: 200px; }
    .related-card .card-body { flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
    .related-card:hover { transform: scale(1.03); transition: .3s ease; }
    .sidebar { background: #000; padding: 1rem; color: #fff; width: 250px; }
    .sidebar a { color: #fff; display: block; margin: 0.5rem 0; text-decoration: none; }
    .sentiment-positive { color: green; font-weight: bold; }
    .sentiment-negative { color: red; font-weight: bold; }
    .sentiment-neutral  { color: gray; font-weight: bold; }
  </style>
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a href="index.php" class="navbar-brand"><i class="bi bi-arrow-left-circle"></i> Back to PBSA</a>
    <a href="../login/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>

<div class="d-flex">
  <div class="sidebar">
    <h5>☰ Categories</h5>
    <a href="index.php#mens-clothing">Men's Clothing</a>
    <a href="index.php#womens-clothing">Women's Clothing</a>
    <a href="index.php#electronics">Electronics</a>
    <a href="index.php#jewelery">Jewelry</a>
  </div>

  <div class="container-fluid p-4">
    <div class="row">
      <div class="col-md-6 text-center">
        <img src="<?= $selectedProduct['image'] ?>" class="img-fluid" style="max-height: 400px;">
      </div>
      <div class="col-md-6">
        <h2><?= htmlspecialchars($selectedProduct['title']) ?></h2>
        <p class="text-muted">Category: <?= htmlspecialchars($selectedProduct['category']) ?></p>
        <h5 class="text-decoration-line-through text-muted">₹<?= number_format($originalPrice, 2) ?></h5>
        <h3 class="text-success">₹<?= number_format($discountPrice, 2) ?></h3>
        <p><?= htmlspecialchars($selectedProduct['description']) ?></p>

        <p><strong>User Sentiment:</strong> <span class="<?= $sentimentClass ?>"><?= $realSentiment ?></span></p>
        <p><strong>Rating:</strong> <span class="text-warning"><?= $avgRating ?>/5</span> (<?= $ratingCount ?> reviews)</p>

        <form action="add_to_cart.php" method="post" class="d-inline">
          <input type="hidden" name="id" value="<?= $selectedProduct['id'] ?>">
          <input type="hidden" name="title" value="<?= htmlspecialchars($selectedProduct['title']) ?>">
          <input type="hidden" name="price" value="<?= $discountPrice ?>">
          <input type="hidden" name="image" value="<?= $selectedProduct['image'] ?>">
          <button class="btn btn-primary"><i class="bi bi-cart"></i> Add to Cart</button>
        </form>

        <form action="add_to_wishlist.php" method="post" class="d-inline">
          <input type="hidden" name="id" value="<?= $selectedProduct['id'] ?>">
          <input type="hidden" name="title" value="<?= htmlspecialchars($selectedProduct['title']) ?>">
          <input type="hidden" name="price" value="<?= $discountPrice ?>">
          <input type="hidden" name="image" value="<?= $selectedProduct['image'] ?>">
          <button class="btn btn-outline-danger"><i class="bi bi-heart"></i> Wishlist</button>
        </form>
      </div>
    </div>

    <hr class="my-5">

    <?php if (isset($_SESSION['user_id'])): ?>
      <h4>Leave a Review</h4>
      <form method="post">
        <div class="mb-3">
          <div id="rating-stars">
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <i class="bi bi-star star-icon" data-value="<?= $i ?>"></i>
            <?php endfor; ?>
          </div>
          <input type="hidden" name="rating" id="rating-value" value="0" required>
        </div>
        <div class="mb-3">
          <textarea name="review_text" class="form-control" placeholder="Write your review..." required></textarea>
        </div>
        <button class="btn btn-success" name="submit_review">Submit Review</button>
      </form>
    <?php else: ?>
      <p class="text-muted">Please <a href="../login/login.php">login</a> to write a review.</p>
    <?php endif; ?>

    <h5 class="mt-5"><?= $ratingCount ?> Review<?= $ratingCount != 1 ? 's' : '' ?></h5>
    <?php while ($review = $reviewResult->fetch_assoc()): ?>
      <div class="review-card">
        <strong><?= htmlspecialchars($review['username']) ?></strong>
        <span class="text-muted small"> — <?= date('d M Y', strtotime($review['created_at'])) ?></span>
        <div class="star-rating mb-1">
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <i class="bi bi-star<?= $i <= $review['rating_rate'] ? '-fill' : '' ?> text-warning"></i>
          <?php endfor; ?>
        </div>
        <p><?= htmlspecialchars($review['comment']) ?></p>
      </div>
    <?php endwhile; ?>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
      <nav>
        <ul class="pagination">
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= ($i === $page ? 'active' : '') ?>">
              <a class="page-link" href="product.php?id=<?= $productId ?>&page=<?= $i ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
    <?php endif; ?>

    <hr>
    <h5>Related Products</h5>
    <div class="row">
      <?php while ($related = $relatedResult->fetch_assoc()): ?>
        <div class="col-md-3 mb-3 d-flex">
          <div class="card related-card w-100">
            <img src="<?= $related['image'] ?>" class="card-img-top" alt="<?= htmlspecialchars($related['title']) ?>">
            <div class="card-body">
              <h6 class="card-title"><?= htmlspecialchars($related['title']) ?></h6>
              <p class="card-text">₹<?= number_format($related['price'] * DISCOUNT_PRICE_MULTIPLIER, 2) ?></p>
              <a href="product.php?id=<?= $related['id'] ?>" class="btn btn-sm btn-primary mt-auto">View</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</div>

<script>
  document.querySelectorAll('.star-icon').forEach(function(star) {
    star.addEventListener('click', function() {
      let rating = this.dataset.value;
      document.getElementById('rating-value').value = rating;
      document.querySelectorAll('.star-icon').forEach(function(s, idx) {
        s.classList.toggle('filled', idx < rating);
      });
    });
  });
</script>
</body>
</html>
