<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login.php");
    exit();
}

// Database connection
$conn = new mysqli('localhost', 'swetha', 'password', 'pbsa');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch sentiment counts
$sql = "
    SELECT 
      CASE
        WHEN rating_rate >= 4 THEN 'Positive'
        WHEN rating_rate >= 2.5 THEN 'Neutral'
        ELSE 'Negative'
      END AS sentiment,
      COUNT(*) AS total
    FROM mytable
    WHERE rating_rate IS NOT NULL
    GROUP BY sentiment;
";
$result = $conn->query($sql);
$sentiments = ["Positive" => 0, "Neutral" => 0, "Negative" => 0];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $sentiments[$row['sentiment']] = (int)$row['total'];
    }
}
$total_products = array_sum($sentiments);

// Top 5 Best & Worst Rated
$top5_result = $conn->query("SELECT id, title, rating_rate FROM mytable WHERE rating_rate IS NOT NULL ORDER BY rating_rate DESC LIMIT 5");
$worst5_result = $conn->query("SELECT id, title, rating_rate FROM mytable WHERE rating_rate IS NOT NULL ORDER BY rating_rate ASC LIMIT 5");

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sentiment Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      margin: 0;
      padding: 0;
    }
    .sidebar {
      position: sticky;
      top: 0;
      background-color: #343a40;
      min-height: 100vh;
      width: 250px;
      padding: 25px;
    }
    .sidebar a {
      display: block;
      color: #adb5bd;
      padding: 10px 15px;
      text-decoration: none;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: #495057;
      color: #fff;
    }
    .card h4 {
      font-size: 1.2rem;
    }
    .chart-container {
      min-height: 300px;
    }
  </style>
</head>
<body>

<div class="container-fluid g-0">
<?php include 'admin-header.php'; ?>
  <div class="row g-0">
    <!-- Sidebar -->
    <div class="col-md-2">
      <div class="sidebar p-2">
        <a href="order/admin_orders.php"><i class="bi bi-bag-check me-2"></i>Orders</a>
        <a href="sentiment_reports.php"><i class="bi bi-file-earmark-bar-graph me-2"></i>Sentiment Reports</a>
        <a href="sentiment_section.php"><i class="bi bi-graph-up-arrow me-2"></i>Sentiment Analysis</a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-md-10 p-3">
      <h2 class="mb-4">Sentiment Analysis Overview</h2>

      <!-- Stat Cards -->
      <div class="row g-3 mb-4">
        <div class="col-md-3">
          <div class="card text-center p-3 shadow-sm">
            <h4>Total Products</h4>
            <p class="fs-4 fw-bold text-primary"><?php echo $total_products; ?></p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center p-3 shadow-sm">
            <h4 class="text-success">Positive</h4>
            <p class="fs-4 fw-bold"><?php echo $sentiments['Positive']; ?></p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center p-3 shadow-sm">
            <h4 class="text-warning">Neutral</h4>
            <p class="fs-4 fw-bold"><?php echo $sentiments['Neutral']; ?></p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center p-3 shadow-sm">
            <h4 class="text-danger">Negative</h4>
            <p class="fs-4 fw-bold"><?php echo $sentiments['Negative']; ?></p>
          </div>
        </div>
      </div>

      <!-- Charts -->
      <div class="row g-4">
        <div class="col-md-6">
          <div class="card p-3 shadow-sm chart-container">
            <h5 class="text-center">Sentiment Distribution (Pie)</h5>
            <canvas id="sentimentPieChart"></canvas>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card p-3 shadow-sm chart-container">
            <h5 class="text-center">Sentiment Distribution (Bar)</h5>
            <canvas id="sentimentBarChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Tables -->
      <div class="row mt-5">
        <div class="col-md-6">
          <h5>Top 5 Best Rated Products</h5>
          <table class="table table-bordered table-striped">
            <thead class="table-dark"><tr><th>Title</th><th>Rating</th></tr></thead>
            <tbody>
              <?php while($row = $top5_result->fetch_assoc()): ?>
              <tr>
                <td><a href="product.php?id=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['title']); ?></a></td>
                <td><?php echo $row['rating_rate']; ?></td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
        <div class="col-md-6">
          <h5>Top 5 Worst Rated Products</h5>
          <table class="table table-bordered table-striped">
            <thead class="table-dark"><tr><th>Title</th><th>Rating</th></tr></thead>
            <tbody>
              <?php while($row = $worst5_result->fetch_assoc()): ?>
              <tr>
                <td><a href="product.php?id=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['title']); ?></a></td>
                <td><?php echo $row['rating_rate']; ?></td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Chart Scripts -->
<script>
const pieCtx = document.getElementById('sentimentPieChart').getContext('2d');
new Chart(pieCtx, {
    type: 'pie',
    data: {
        labels: ['Positive', 'Neutral', 'Negative'],
        datasets: [{
            label: 'Sentiment',
            data: [<?php echo $sentiments['Positive'] ?? 0; ?>, <?php echo $sentiments['Neutral'] ?? 0; ?>, <?php echo $sentiments['Negative'] ?? 0; ?>],
            backgroundColor: ['#4bc0c0', '#ffce56', '#ff6384']
        }]
    }
});

const barCtx = document.getElementById('sentimentBarChart').getContext('2d');
new Chart(barCtx, {
    type: 'bar',
    data: {
        labels: ['Positive', 'Neutral', 'Negative'],
        datasets: [{
            label: 'Sentiment Count',
            data: [<?php echo $sentiments['Positive'] ?? 0; ?>, <?php echo $sentiments['Neutral'] ?? 0; ?>, <?php echo $sentiments['Negative'] ?? 0; ?>],
            backgroundColor: ['#4bc0c0', '#ffce56', '#ff6384']
        }]
    },
    options: {
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
