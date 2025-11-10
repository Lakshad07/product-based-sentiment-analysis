<?php
function detect_sentiment($rating, $review_text) {
    $review_text = strtolower($review_text);

    // Basic keyword sentiment matching
    $positive_words = ['good', 'great', 'excellent', 'amazing', 'love', 'best', 'perfect', 'nice', 'wonderful', 'satisfied'];
    $negative_words = ['bad', 'poor', 'worst', 'terrible', 'disappointed', 'hate', 'awful', 'problem', 'broken', 'unsatisfied'];

    $pos_count = 0;
    $neg_count = 0;

    foreach ($positive_words as $word) {
        if (strpos($review_text, $word) !== false) $pos_count++;
    }

    foreach ($negative_words as $word) {
        if (strpos($review_text, $word) !== false) $neg_count++;
    }

    // Rule-based logic based on rating
    if ($rating >= 4) return 'Positive';
    if ($rating <= 2) return 'Negative';

    if ($pos_count > $neg_count) return 'Positive';
    if ($neg_count > $pos_count) return 'Negative';

    // Fallback to Python sentiment analysis
    $escaped_text = escapeshellarg($review_text);
    $command = "python sentiment.py $escaped_text"; // Adjust path if needed
    $output = shell_exec($command);

    $result = json_decode($output, true);
    if ($result && isset($result['sentiment'])) {
        return $result['sentiment'];
    }

    return 'Neutral'; // Default fallback
}

function detect_polarity($review_text) {
    $review_text = strtolower($review_text);

    // Keyword-based polarity scoring
    $positive_words = ['good', 'great', 'excellent', 'amazing', 'love', 'best', 'perfect', 'nice', 'wonderful', 'satisfied'];
    $negative_words = ['bad', 'poor', 'worst', 'terrible', 'disappointed', 'hate', 'awful', 'problem', 'broken', 'unsatisfied'];

    $score = 0;
    foreach ($positive_words as $word) {
        if (strpos($review_text, $word) !== false) $score++;
    }
    foreach ($negative_words as $word) {
        if (strpos($review_text, $word) !== false) $score--;
    }

    // Normalize score between -1 and 1
    $normalized = $score / 10.0;

    // If neutral, fallback to TextBlob
    if ($normalized === 0) {
        $escaped_text = escapeshellarg($review_text);
        $command = "python sentiment.py $escaped_text";
        $output = shell_exec($command);
        $result = json_decode($output, true);
        if ($result && isset($result['polarity'])) {
            return (float) $result['polarity'];
        }
    }

    return $normalized;
}
?>
