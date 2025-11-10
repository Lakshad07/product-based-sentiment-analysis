<?php
session_start();

// Check admin session
if ($_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Connect to database
$conn = new mysqli('localhost', 'swetha', 'password', 'pbsa');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query
$query = "SELECT o.id AS order_id, o.user_id, o.order_date, o.status, oi.product_id, oi.quantity, oi.price, oi.total_price, p.title AS product_name, p.image
          FROM orders o
          JOIN order_items oi ON o.id = oi.order_id
          JOIN mytable p ON oi.product_id = p.id
          ORDER BY o.order_date DESC";

// Prepare and execute
$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PBSA Admin - Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .container {
      margin-top: 20px;
    }
    .table thead {
      background-color: #343a40;
      color: white;
    }
    .table th, .table td {
      vertical-align: middle;
    }
    .table-responsive {
      max-height: 500px;
      overflow-y: auto;
    }
    .table-striped tbody tr:nth-child(odd) {
      background-color: #f2f2f2;
    }
    .product-info {
      display: flex;
      align-items: center;
    }
    .product-info img {
      width: 50px;
      height: 50px;
      object-fit: cover;
      border-radius: 50%;
      margin-right: 10px;
    }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Include Admin Header -->
<?php include '../admin-header.php'; ?>

<div class="container-fluid flex-grow-1">
  <div class="row">

    <!-- Main Content -->
    <div class="col-md-12 mt-4">
      <h3 class="mb-4">All Orders</h3>

      <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>User ID</th>
              <th>Order Date</th>
              <th>Product</th>
              <th>Quantity</th>
              <th>Price</th>
              <th>Total Price</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['order_id'] . "</td>";
                echo "<td>" . $row['user_id'] . "</td>";
                echo "<td>" . $row['order_date'] . "</td>";
                echo "<td class='product-info'>
                        <img src='" . htmlspecialchars($row['image']) . "' alt='" . htmlspecialchars($row['product_name']) . "'>
                        " . htmlspecialchars($row['product_name']) . "
                      </td>";
                echo "<td>" . $row['quantity'] . "</td>";
                echo "<td>₹" . number_format($row['price'], 2) . "</td>";
                echo "<td>₹" . number_format($row['total_price'], 2) . "</td>";
                echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                echo "<td><a href='update_order_status.php?order_id=" . $row['order_id'] . "' class='btn btn-sm btn-primary'>Update</a></td>";
                echo "</tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div> <!-- End Main Content -->

  </div> <!-- End Row -->
</div> <!-- End Container -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Close connection
$conn->close();
?>
