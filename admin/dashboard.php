<?php
include '../inc/admin-session-check.php'; // session already started here
include '../inc/db_connect.php'; 

// Fetch counts for dashboard
$product_query = mysqli_query($conn, "SELECT COUNT(*) AS total_products FROM mytable");
$product_row = mysqli_fetch_assoc($product_query);

$order_query = mysqli_query($conn, "SELECT COUNT(*) AS total_orders FROM orders");
$order_row = mysqli_fetch_assoc($order_query);

$today = date('Y-m-d');
$sales_query = mysqli_query($conn, "SELECT SUM(total_amount) AS today_sales FROM orders WHERE DATE(order_date) = '$today'");
$sales_row = mysqli_fetch_assoc($sales_query);

$pending_orders_query = mysqli_query($conn, "SELECT COUNT(*) AS pending_orders FROM orders WHERE status = 'pending'");
$pending_orders_row = mysqli_fetch_assoc($pending_orders_query);

$total_users_query = mysqli_query($conn, "SELECT COUNT(*) AS total_users FROM users");
$total_users_row = mysqli_fetch_assoc($total_users_query);

// Fetch recent orders for display on the dashboard
$recent_orders_query = mysqli_query($conn, "SELECT o.id AS order_id, o.order_date, u.username, SUM(oi.total_price) AS total_amount
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN users u ON o.user_id = u.id
    GROUP BY o.id
    ORDER BY o.order_date DESC LIMIT 5");

// Fetch User Order History (all users)
$user_order_query = "
    SELECT o.id AS order_id, o.order_date, oi.product_id, oi.quantity, oi.price, oi.total_price, p.title AS product_name
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN mytable p ON oi.product_id = p.id
    ORDER BY o.order_date DESC
    LIMIT 10
";
$user_order_result = mysqli_query($conn, $user_order_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PBSA Seller Central - Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .dashboard-card {
      min-height: 120px;
      transition: transform 0.3s;
    }
    .dashboard-card:hover {
      transform: translateY(-5px);
    }
    .sidebar {
      min-height: 100vh;
      background-color: #343a40;
    }
    .sidebar a {
      color: #ffffff;
      text-decoration: none;
      padding: 12px 20px;
      display: block;
      font-size: 16px;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: #495057;
      border-left: 5px solid #0d6efd;
    }
    .custom-white-btn {
      background-color: white;
      color: #000;
      border-color: #ccc;
    }
    .navbar-brand {
      font-weight: bold;
      font-size: 24px;
    }
  </style>
</head>

<body class="d-flex flex-column min-vh-100">

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark px-3">
  <a class="navbar-brand" href="#">PBSA Admin Section</a>
  <span class="text-white me-auto ms-3">Welcome, Admin <?= htmlspecialchars($_SESSION['username']) ?></span>
  <div>
  <a class="btn btn-light" href="../login/logout.php">Logout</a>
  </div>
</nav>

<div class="container-fluid flex-grow-1">
  <div class="row">

    <!-- Sidebar -->
    <div class="col-md-2 sidebar py-4">
      <h6 class="text-light px-3">Navigation</h6>
      <a href="dashboard.php" class="active"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
      <a href="add_product.php"><i class="bi bi-box me-2"></i>Add Product</a>
      <a href="order/admin_orders.php"><i class="bi bi-bag-check me-2"></i>Orders</a>
      <a href="order/update_order_status.php"><i class="bi bi-arrow-repeat me-2"></i>Update Order Status</a>
      <hr class="text-light mx-3">

      <h6 class="text-light px-3 mt-3">Purchase Section</h6>
      <a href="purchase/purchase-add.php"><i class="bi bi-plus-circle me-2"></i>Add Purchase</a>
      <a href="purchase/purchase-list.php"><i class="bi bi-card-list me-2"></i>Purchase List</a>
      <a href="purchase/vendor-add.php"><i class="bi bi-person-plus me-2"></i>Add Vendor</a>
      <a href="purchase/vendor-list.php"><i class="bi bi-people me-2"></i>Vendor List</a>

      <!-- Sentiment Analysis Section -->
      <hr class="text-light mx-3">
      <h6 class="text-light px-3 mt-3">Sentiment Analysis</h6>
  
      <a href="sentiment_reports.php"><i class="bi bi-file-earmark-bar-graph me-2"></i>Sentiment Reports</a>
      <a href="sentiment_section.php"><i class="bi bi-file-earmark-bar-graph me-2"></i>Sentiment Analysis</a>
      <a href="swot_sentiment_section.php"><i class="bi bi-file-earmark-bar-graph me-2"></i>SWOT Analysis</a>
    </div>

    <!-- Main Content -->
    <div class="col-md-10 mt-4">
      <h3 class="mb-4">Dashboard Overview</h3>

      <div class="row g-4">
        <div class="col-md-3">
          <div class="card dashboard-card shadow-sm p-3">
            <h6><i class="bi bi-box-seam me-2"></i>Total Products</h6>
            <h4 class="fw-bold mt-2"><?= $product_row['total_products'] ?></h4>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card dashboard-card shadow-sm p-3">
            <h6><i class="bi bi-bag-check me-2"></i>Total Orders</h6>
            <h4 class="fw-bold mt-2"><?= $order_row['total_orders'] ?></h4>
          </div>
        </div>
       
        <div class="col-md-3">
          <div class="card dashboard-card shadow-sm p-3">
            <h6><i class="bi bi-person-fill me-2"></i>Total Users</h6>
            <h4 class="fw-bold mt-2"><?= $total_users_row['total_users'] ?></h4>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card dashboard-card shadow-sm p-3">
            <h6><i class="bi bi-clock me-2"></i>Pending Orders</h6>
            <h4 class="fw-bold mt-2"><?= $pending_orders_row['pending_orders'] ?></h4>
          </div>
      </div>
      </div>
      <!-- Recent Orders Section -->
      <h3 class="mt-5 mb-4">Recent Orders</h3>
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Username</th>
              <th>Order Date</th>
             
            </tr>
          </thead>
          <tbody>
            <?php while ($order = mysqli_fetch_assoc($recent_orders_query)) { ?>
              <tr>
                <td><?= $order['order_id'] ?></td>
                <td><?= htmlspecialchars($order['username']) ?></td>
                <td><?= $order['order_date'] ?></td>
                
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>

      <!-- User Order History Section -->
      <h3 class="mt-5 mb-4">User Order History</h3>
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Order Date</th>
              <th>Product Name</th>
              <th>Quantity</th>
              <th>Price</th>
            
            </tr>
          </thead>
          <tbody>
            <?php while ($row = mysqli_fetch_assoc($user_order_result)) { ?>
              <tr>
                <td><?= $row['order_id'] ?></td>
                <td><?= $row['order_date'] ?></td>
                <td><?= htmlspecialchars($row['product_name']) ?></td>
                <td><?= $row['quantity'] ?></td>
                <td>₹<?= number_format($row['price'], 2) ?></td>
              
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>

    </div> <!-- End Main Content -->

  </div> <!-- End Row -->
</div> <!-- End Container -->

<?php include './admin-footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
