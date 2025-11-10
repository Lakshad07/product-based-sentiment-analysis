<?php
$categoryTitles = [
  "men's clothing" => "Men's Clothing",
  "women's clothing" => "Women's Clothing",
  "electronics" => "Electronics",
  "jewelery" => "Jewelry"
];

$categoryIds = [
  "men's clothing" => "mens-clothing",
  "women's clothing" => "womens-clothing",
  "electronics" => "electronics",
  "jewelery" => "jewelery"
];

$bgColors = [
  "men's clothing" => "bg-primary",
  "women's clothing" => "bg-danger",
  "electronics" => "bg-warning text-dark",
  "jewelery" => "bg-success"
];
?>
<!-- Sidebar -->
<div class="col-md-3 mb-4">
  <div class="list-group sticky-top sidebar-custom">
    <a href="index.php#mens-clothing" class="list-group-item list-group-item-action">Men's Clothing</a>
    <a href="index.php#womens-clothing" class="list-group-item list-group-item-action">Women's Clothing</a>
    <a href="index.php#electronics" class="list-group-item list-group-item-action">Electronics</a>
    <a href="index.php#jewelery" class="list-group-item list-group-item-action">Jewelry</a>
  </div>
</div>


    <!-- Product Grid -->
    <div class="col-md-9">
      <div class="row">
        <?php foreach ($groupedProducts as $category => $items):
          $sectionId = $categoryIds[$category];
        ?>
        <div id="<?php echo $sectionId; ?>" class="col-12 mb-4">
          <div class="card">
            <div class="card-header <?php echo $bgColors[$category]; ?> text-white fw-bold">
              <?php echo $categoryTitles[$category]; ?>
            </div>
            <div class="card-body d-flex flex-wrap gap-3 overflow-auto" style="max-height: 600px;">
              <?php foreach ($items as $product): ?>
                <div class="product-card text-center border rounded p-2" style="width: 200px;">
                  <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" class="img-fluid mb-2" style="height: 120px; object-fit: contain;">
                  <h6 class="small"><?php echo htmlspecialchars($product['title']); ?></h6>
                  <?php
                    $actualPrice = round($product['price'] * 10);
                    $discountPrice = round($product['price'] * 8);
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
  </div>
</div>
