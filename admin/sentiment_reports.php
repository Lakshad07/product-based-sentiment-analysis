<?php
include '../inc/admin-session-check.php';
include '../inc/db_connect.php'; 
include 'admin-header.php';

// 1. Fetch 30-day sentiment trends
$sentiment_trends_query = mysqli_query($conn, "
  SELECT DATE(created_at) AS date, AVG(sentiment_score) AS avg_sentiment_score 
  FROM sentiment_analytics 
  GROUP BY DATE(created_at)
  ORDER BY date DESC 
  LIMIT 30
");
$sentiment_report_data = [];
while ($r = mysqli_fetch_assoc($sentiment_trends_query)) {
    $sentiment_report_data[] = $r;
}

// 2. Fetch per-product sentiment summary, computing top_sentiment from the counts
$product_sentiment_query = mysqli_query($conn, "
  SELECT 
    p.title,
    sa.total_reviews,
    sa.positive_count,
    sa.neutral_count,
    sa.negative_count,
    sa.sentiment_score AS average_score,
    CASE
      WHEN sa.positive_count >= GREATEST(sa.neutral_count, sa.negative_count) THEN 'positive'
      WHEN sa.neutral_count >= GREATEST(sa.positive_count, sa.negative_count) THEN 'neutral'
      ELSE 'negative'
    END AS top_sentiment
  FROM sentiment_analytics sa
  JOIN mytable p ON sa.product_id = p.id
  ORDER BY sa.sentiment_score DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PBSA Admin - Sentiment Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    .sentiment-table th,
    .sentiment-table td { text-align: center; }
    .sidebar { background-color: #343a40; min-height: 100vh; }
    .sidebar a { display: block; color: #adb5bd; padding: 10px 15px; text-decoration: none; }
    .sidebar a:hover,
    .sidebar a.active { background-color: #495057; color: #fff; }
  </style>
</head>

<body class="d-flex flex-column min-vh-100">
  <div class="container-fluid flex-grow-1">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-md-2 sidebar py-4">
        <h6 class="text-light px-3">Navigation</h6>
        <a href="order/admin_orders.php"><i class="bi bi-bag-check me-2"></i>Orders</a>
      
        <a href="sentiment_reports.php" class="active">
          <i class="bi bi-file-earmark-bar-graph me-2"></i>Sentiment Reports
        </a>
        <a href="sentiment_section.php"><i class="bi bi-graph-up me-2"></i>Sentiment Analysis</a>
      </div>

      <!-- Main Content -->
      <div class="col-md-10 mt-4">
        <h3 class="mb-4">Sentiment Reports</h3>

        <div class="row mb-5">
          <!-- Line Chart -->
          <div class="col-md-8">
            <h5>Sentiment Trend (Last 30 Days)</h5>
            <canvas id="sentimentTrendChart"></canvas>
          </div>

          <!-- Table of Sentiment by Date -->
          <div class="col-md-4">
            <h5>Daily Averages</h5>
            <div class="table-responsive">
              <table class="table table-sm sentiment-table">
                <thead>
                  <tr><th>Date</th><th>Avg Score</th></tr>
                </thead>
                <tbody>
                  <?php foreach ($sentiment_report_data as $d): ?>
                    <tr>
                      <td><?= htmlspecialchars($d['date']) ?></td>
                      <td><?= number_format($d['avg_sentiment_score'], 2) ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Per-Product Sentiment Summary with S.No -->
        <h5>Per-Product Sentiment Summary</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-striped sentiment-table">
            <thead class="table-dark">
              <tr>
                <th>S. No.</th>
                <th>Product</th>
                <th>Total Reviews</th>
                <th>Positive</th>
                <th>Neutral</th>
                <th>Negative</th>
                <th>Avg Score</th>
                <th>Top Sentiment</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $serial_no = 1; // Start serial number at 1
              while ($p = mysqli_fetch_assoc($product_sentiment_query)): ?>
                <tr>
                  <td><?= $serial_no++ ?></td> <!-- Display S. No. -->
                  <td><?= htmlspecialchars($p['title']) ?></td>
                  <td><?= $p['total_reviews'] ?></td>
                  <td><?= $p['positive_count'] ?></td>
                  <td><?= $p['neutral_count'] ?></td>
                  <td><?= $p['negative_count'] ?></td>
                  <td><?= number_format($p['average_score'], 2) ?></td>
                  <td><?= ucfirst($p['top_sentiment']) ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>

  <!-- Chart.js Script -->
  <script>
    const data = <?= json_encode($sentiment_report_data) ?>;
    const labels = data.map(d => d.date).reverse();
    const scores = data.map(d => parseFloat(d.avg_sentiment_score)).reverse();

    new Chart(document.getElementById('sentimentTrendChart'), {
      type: 'line',
      data: {
        labels: labels,
        datasets: [{
          label: 'Avg Sentiment Score',
          data: scores,
          borderColor: '#0d6efd',
          fill: false,
          tension: 0.2
        }]
      },
      options: {
        responsive: true,
        scales: {
          x: { title: { display: true, text: 'Date' } },
          y: { title: { display: true, text: 'Avg Score' }, beginAtZero: true }
        }
      }
    });
  </script>

  <?php include 'admin-footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
