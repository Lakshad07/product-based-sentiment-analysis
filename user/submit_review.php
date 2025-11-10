<?php
session_start();
include '../inc/db_connect.php';  // Database connection

// Ensure user is logged in and has 'user' role
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login/login.php");
    exit();
}

// Process the form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id    = $_SESSION['user_id'];
    $product_id = (int) $_POST['product_id'];
    $rating     = (int) $_POST['rating'];
    $comment    = trim($_POST['comment']);
    $created_at = date('Y-m-d H:i:s');

    // Basic validation
    if (empty($comment) || empty($rating)) {
        echo "Please provide both a rating and a comment.";
        exit();
    }

    // Sanitize comment
    $comment = htmlspecialchars($comment, ENT_QUOTES, 'UTF-8');

    // ➕ Sentiment Analysis Integration
    $escaped_text = escapeshellarg($comment);
    $command = "python3 ../sentiment.py $escaped_text";
    exec($command, $output, $return_var);

    if ($return_var === 0 && !empty($output)) {
        $sentiment_data = json_decode($output[0], true);
        $sentiment = $sentiment_data['sentiment'];
        $polarity = $sentiment_data['polarity'];
    } else {
        $sentiment = "Unknown";
        $polarity = 0;
    }

    // Check if user already submitted a review for this product
    $check = $conn->prepare("SELECT id FROM reviews WHERE product_id = ? AND user_id = ?");
    $check->bind_param("ii", $product_id, $user_id);
    $check->execute();
    $checkResult = $check->get_result();

    if ($checkResult->num_rows > 0) {
        echo "You have already reviewed this product.";
        exit();
    }

    // ✅ Insert the new review with sentiment
    $stmt = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating_rate, comment, sentiment, polarity, created_at)
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiissss", $product_id, $user_id, $rating, $comment, $sentiment, $polarity, $created_at);

    if ($stmt->execute()) {
        header("Location: product.php?id=$product_id");
        exit();
    } else {
        echo "Error submitting review: " . $stmt->error;
    }

    $stmt->close();
    $check->close();
    $conn->close();
}
?>
