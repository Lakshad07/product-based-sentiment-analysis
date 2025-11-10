<?php
include '../inc/admin-session-check.php';
include '../inc/db_connect.php';
include 'admin-header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>PBSA Admin - SWOT Analysis</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    .sidebar { background-color: #343a40; min-height: 100vh; }
    .sidebar a { display: block; color: #adb5bd; padding: 10px 15px; text-decoration: none; }
    .sidebar a:hover, .sidebar a.active { background-color: #495057; color: #fff; }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">
  <div class="container-fluid flex-grow-1">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-md-2 sidebar py-4">
        <h6 class="text-light px-3">Navigation</h6>
        <a href="order/admin_orders.php"><i class="bi bi-bag-check me-2"></i>Orders</a>
        <a href="sentiment_reports.php"><i class="bi bi-file-earmark-bar-graph me-2"></i>Sentiment Reports</a>
        <a href="sentiment_section.php"><i class="bi bi-graph-up me-2"></i>Sentiment Analysis</a>
        <a href="swot_analysis.php" class="active"><i class="bi bi-lightbulb me-2"></i>SWOT Analysis</a>
      </div>

      <!-- Main Content -->
      <div class="col-md-10 mt-4">
        <h3 class="mb-4">SWOT Analysis – Sentiment Intelligence</h3>

        <div class="row">
          <!-- Strengths -->
          <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
              <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Strengths</h5>
              </div>
              <div class="card-body">
                <ul>
                  <li>Wide Product Coverage: Data covers multiple products (product_id from 1 to 25+), allowing comprehensive sentiment tracking.</li>
                  <li>Sentiment Labeling: Clear sentiment labels (Positive, Neutral, Negative) help in quick categorization and analysis.</li>
                  <li>Sentiment Scores: Quantitative sentiment scores provide granular insight beyond labels.</li>
                  <li>Timestamps: created_at and last_updated fields allow tracking changes over time.</li>
                  <li>Structured Metrics: Positive, neutral, negative counts are tracked (even though currently zero), ready for detailed sentiment breakdown.</li>
                  <li>Average Rating & Reviews: Fields for average rating and total reviews exist, useful for correlating sentiment with product rating.</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Weaknesses -->
          <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
              <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Weaknesses</h5>
              </div>
              <div class="card-body">
                <ul>
                  <li>Data Consistency: Counts for positive, neutral, negative, and total_reviews are all zero — indicates incomplete or missing data collection.</li>
                  <li>Negative Sentiment Scores: Some sentiment scores are negative, which may need clarification or normalization depending on scoring logic.</li>
                  <li>No Engagement Metrics: No direct link to user engagement data (e.g., number of comments, shares) to enrich sentiment context.</li>
                  <li>Potential Redundancy: Some sentiment scores (e.g., 0.5) and labels (Neutral) appear frequently, which may limit insights if not diversified.</li>
                  <li>Data Freshness: Last updated timestamps are the same for many rows, which may indicate batch updates rather than real-time analytics.</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Opportunities -->
          <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
              <div class="card-header bg-success text-white">
                <h5 class="mb-0">Opportunities</h5>
              </div>
              <div class="card-body">
                <ul>
                  <li>Improve Data Collection: Populate positive/neutral/negative counts and total_reviews for better granularity.</li>
                  <li>Trend Analysis: Use timestamps to analyze sentiment trends over time per product.</li>
                  <li>Correlation Studies: Correlate sentiment scores with average ratings and sales data for strategic decisions.</li>
                  <li>Expand Sentiment Metrics: Include more detailed sentiment categories or sentiment by review source.</li>
                  <li>Predictive Analytics: Use historical sentiment data to forecast product success or issues.</li>
                  <li>Customer Feedback Loop: Integrate with customer feedback systems to improve products dynamically based on sentiment analysis.</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Threats -->
          <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
              <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Threats</h5>
              </div>
              <div class="card-body">
                <ul>
                  <li>Data Quality Issues: Incomplete or inaccurate data could lead to misleading analysis and poor decision-making.</li>
                  <li>Sentiment Misclassification: Automated sentiment labeling can have errors, leading to incorrect insights.</li>
                  <li>Changing Customer Sentiment: Rapid shifts in sentiment due to external factors (e.g., competitor action) might not be captured timely.</li>
                  <li>Data Security & Privacy: Sensitive customer data related to sentiment must be handled securely to comply with regulations.</li>
                  <li>Dependency on Product Table: Foreign key constraints require product data to be accurate and up-to-date, or the sentiment analytics will fail.</li>
                </ul>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <?php include 'admin-footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
