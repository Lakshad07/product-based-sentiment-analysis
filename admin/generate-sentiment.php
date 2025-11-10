<?php
include '../inc/db_connect.php';

function generateSentiment($score) {
  if ($score >= 0.66) return 'positive';
  if ($score >= 0.33) return 'neutral';
  return 'negative';
}

$result = mysqli_query($conn, "SELECT id FROM mytable");

$count = 0;
while ($row = mysqli_fetch_assoc($result)) {
  $product_id = $row['id'];
  $score = mt_rand(10, 100) / 100; // 0.10 to 1.00
  $label = generateSentiment($score);

  $insert = mysqli_query($conn, "
    INSERT INTO sentiment_analytics (product_id, sentiment_score, sentiment_label, created_at)
    VALUES ($product_id, $score, '$label', NOW())
  ");

  if ($insert) {
    $count++;
  }
}

echo "$count sentiment records inserted.";
?>
