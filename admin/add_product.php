<?php
session_start();

// Session timeout security
$timeout_duration = 1800; // 30 minutes
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: ../login/login.php?timeout=1");
    exit;
}
$_SESSION['LAST_ACTIVITY'] = time();

if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add New Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/product based sentiment analysis/admin/admin-header.php'; ?>

<div class="container mt-5 mb-5">
  <h3 class="text-primary mb-4">Add New Product</h3>

  <?php if (isset($_GET['status'])): ?>
      <?php if ($_GET['status'] == 'added'): ?>
          <div class="alert alert-success">Product added successfully!</div>
      <?php else: ?>
          <div class="alert alert-danger">Failed to add product. Please try again.</div>
      <?php endif; ?>
  <?php endif; ?>

  <form action="insert_product.php" method="POST">
    <div class="mb-3">
      <input type="text" name="title" class="form-control" placeholder="Product Title" required>
    </div>
    <div class="mb-3">
      <input type="number" step="0.01" name="price" class="form-control" placeholder="Price in ₹" required>
    </div>
    <div class="mb-3">
      <textarea name="description" class="form-control" rows="3" placeholder="Short Description" required></textarea>
    </div>
    <div class="mb-3">
      <input type="text" name="category" class="form-control" placeholder="Category (e.g., Electronics, Fashion)" required>
    </div>
    <div class="mb-3">
      <input type="url" name="image" class="form-control" placeholder="Image URL (e.g., https://example.com/img.jpg)" required>
    </div>
    <div class="mb-3">
      <input type="number" step="0.1" min="0" max="5" name="rating_rate" class="form-control" placeholder="Rating (0-5)" required>
    </div>
    <div class="mb-3">
      <input type="number" min="0" name="rating_count" class="form-control" placeholder="Total Rating Count" required>
    </div>

    <button type="submit" class="btn btn-success">➕ Add Product</button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
