<?php
session_start();
include '../inc/db_connect.php';  // Include the database connection

// Ensure the user is logged in before allowing review submission
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] != 'user') {
    header("Location: ../login/login.php");
    exit();
}

// Check if the review form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];  // Get the user ID from the session
    $product_id = $_POST['product_id'];  // Get the product ID from the form
    $rating_rate = $_POST['rating'];  // Get the rating from the form
    $comment = $_POST['comment'];  // Get the comment from the form
    $created_at = date('Y-m-d H:i:s');  // Get the current timestamp

    // Prepare the SQL query to insert the review into the database
    $stmt = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating_rate, comment, created_at) 
                            VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiss", $product_id, $user_id, $rating_rate, $comment, $created_at);
    
    // Execute the query
    if ($stmt->execute()) {
        echo "Review submitted successfully!";
    } else {
        echo "Error submitting review: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
