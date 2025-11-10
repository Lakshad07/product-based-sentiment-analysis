<?php
include '../inc/db_connect.php';

// Improved sentiment analysis with weighted scores and negation handling
function analyzeSentiment($text) {
    // Extended word list with more intensity and categories
    $positive = [
        'good' => 1, 'great' => 2, 'excellent' => 3, 'amazing' => 2.5, 'love' => 3, 
        'happy' => 2, 'awesome' => 2, 'fantastic' => 3, 'recommend' => 2.5, 'best' => 3,
        'nice' => 1.5, 'satisfied' => 2
    ];
    $negative = [
        'bad' => 1, 'poor' => 2, 'terrible' => 3, 'worst' => 3, 'awful' => 3, 
        'hate' => 3, 'boring' => 2, 'problem' => 2, 'damaged' => 3, 'slow' => 2,
        'not' => 1.5, 'disappointed' => 2, 'unsatisfied' => 2
    ];

    // Normalize and split text
    $text = strtolower($text);
    $words = preg_split('/\s+/', $text);

    $pos = $neg = 0;
    $negation = false;

    // Loop through words and handle negations
    foreach ($words as $word) {
        // Detect negation and flip sentiment
        if (in_array($word, ['not', 'never', 'no'], true)) {
            $negation = !$negation;
            continue;  // Skip the negation word itself
        }

        if (array_key_exists($word, $positive)) {
            $pos += $positive[$word];
            if ($negation) $pos = -$pos; // Negate sentiment if needed
        }

        if (array_key_exists($word, $negative)) {
            $neg += $negative[$word];
            if ($negation) $neg = -$neg; // Negate sentiment if needed
        }
    }

    // Reset negation for the next review
    $negation = false;

    // Classify sentiment based on scores
    if ($pos > $neg) return 'positive';
    elseif ($neg > $pos) return 'negative';
    else return 'neutral';
}

// Prepare statement for inserting sentiment analysis results
$insertStmt = $conn->prepare("
    INSERT INTO sentiment_analytics (product_id, sentiment_score, sentiment_label, created_at)
    VALUES (?, ?, ?, NOW())
");

if (!$insertStmt) {
    die("Prepare failed: " . $conn->error);
}

// Fetch reviews from `reviews` table
$reviews = $conn->query("SELECT id, product_id, comment FROM reviews");

$count = 0;
$errors = [];

while ($row = $reviews->fetch_assoc()) {
    $comment = $row['comment'];
    $product_id = $row['product_id'];
    $sentiment = analyzeSentiment($comment);
    $score = rand(30, 100) / 100.0; // Optional mock score

    // Bind parameters and execute insert statement
    $insertStmt->bind_param("ids", $product_id, $score, $sentiment);

    if ($insertStmt->execute()) {
        $count++;
    } else {
        $errors[] = "Failed to insert sentiment for product ID $product_id: " . $insertStmt->error;
    }
}

// Close prepared statement
$insertStmt->close();

// Output result
echo "$count sentiment records generated.";

if (!empty($errors)) {
    echo "<h5>Error log:</h5><ul>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
}
?>
