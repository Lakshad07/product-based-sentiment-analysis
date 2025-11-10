<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>PBSA | Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="styles.css" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    html { scroll-behavior: smooth; }
    body { background-color:white; }
    .card-header { font-size: 1rem; text-align: center; }
    .card-body img { transition: transform 0.2s ease; cursor: pointer; }
    .card-body img:hover { transform: scale(1.05); }
    .carousel-caption h2 { font-size: 1.8rem; }
    .carousel-caption { bottom: 20px; }
  </style>
</head>
<body>

<?php
include '../inc/price_config.php';

$host = "localhost";
$user = "swetha";
$password = "password";
$database = "pbsa";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM mytable";
$result = $conn->query($sql);

$products = [];
$groupedProducts = [
  "men's clothing" => [],
  "women's clothing" => [],
  "electronics" => [],
  "jewelery" => []
];

while ($row = $result->fetch_assoc()) {
  $products[] = $row;
  $cat = strtolower($row['category']);
  if (isset($groupedProducts[$cat])) {
    $groupedProducts[$cat][] = $row;
  }
}

$carouselItems = array_slice($products, 0, 3);

$categoryIds = [
  "men's clothing" => "mens-clothing",
  "women's clothing" => "womens-clothing",
  "electronics" => "electronics",
  "jewelery" => "jewelery"
];
?>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark px-3">
  <a class="navbar-brand fw-bold text-white" href="home.php">PBSA | Home</a>
    <ul class="nav text-white ms-auto">
     
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">Categories</a>
        <ul class="dropdown-menu">
          <?php foreach ($categoryIds as $key => $id): ?>
            <li><a class="dropdown-item" href="index.php#<?php echo $id; ?>"><?php echo ucwords($key); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </li>
      <!-- <li class="nav-item"><a class="nav-link text-white" href="account.php">Account</a></li> -->
      <li class="nav-item"><a class="nav-link text-white" href="cart.php">Cart</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="recommendations.php">Recommended for You</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="../login/logout.php">Logout</a></li>
    </ul>
</nav>

<!-- Carousel -->
<div id="carouselBanner" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <?php foreach ($carouselItems as $index => $item): ?>
    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
      <img src="<?php echo $item['image']; ?>" class="d-block w-100" style="height: 500px; object-fit: contain;" alt="Banner">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 py-3">
        <h5 class="text-white fw-bold"><?php echo htmlspecialchars($item['title']); ?></h5>
        <p class="text-light mb-1">Starting at ₹99 | 20% offer</p>
        <p class="text-warning fw-semibold">Top Brands | Budget Friendly</p>
        <a href="index.php#<?php echo $categoryIds[strtolower($item['category'])]; ?>" class="btn btn-sm btn-primary">Explore Now</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselBanner" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselBanner" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- Product Sections -->
<div class="container my-4">
  <div class="row">
    <?php
    $bgColors = [
      "men's clothing" => "bg-primary",
      "women's clothing" => "bg-danger",
      "electronics" => "bg-warning text-dark",
      "jewelery" => "bg-success"
    ];

    foreach ($groupedProducts as $category => $items):
    ?>
    <div class="col-md-6 col-lg-3 mb-4">
      <div class="card h-100">
        <div class="card-header <?php echo $bgColors[$category]; ?> text-white fw-bold">
          <?php echo ucwords($category); ?>
        </div>
        <div class="card-body overflow-auto" style="max-height: 500px;">
          <?php foreach ($items as $product): ?>
            <div class="mb-3 text-center border rounded p-2">
              <a href="index.php#<?php echo $categoryIds[strtolower($product['category'])]; ?>">
                <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" class="img-fluid mb-2" style="height: 100px; object-fit: contain;">
              </a>
              <h6 class="small"><?php echo htmlspecialchars($product['title']); ?></h6>
              <?php
                $actualPrice = round($product['price'] * ACTUAL_PRICE_MULTIPLIER);
                $discountPrice = round($product['price'] * DISCOUNT_PRICE_MULTIPLIER);
              ?>
              <p class="text-muted text-decoration-line-through">₹<?= $actualPrice ?></p>
              <p class="text-primary fw-bold">₹<?= $discountPrice ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
