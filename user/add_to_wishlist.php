<?php
// Include session check and database connection
include '../inc/user-session-check.php'; 
include '../inc/db_connect.php';

// Ensure the session has started, it’s already handled in the session-check file
// session_start(); ← This is already in the user-session-check.php

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the product details from the POST request
    $id    = (int)($_POST['id'] ?? 0);       // Product ID
    $title = $_POST['title'] ?? '';           // Product title
    $price = $_POST['price'] ?? 0;            // Product price
    $image = $_POST['image'] ?? '';           // Product image URL

    // Get user ID from the session (if not available, redirect to login page)
    $userId = $_SESSION['user_id'] ?? null;
    if (!$userId) {
        // Redirect to login page if user is not logged in
        header("Location: login.php");
        exit;
    }

    // Check if the product is already in the user's wishlist
    $stmt = $conn->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $userId, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    if ($result->num_rows === 0) {
        // If the product is not in the wishlist, insert it
        $insertStmt = $conn->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
        $insertStmt->bind_param("ii", $userId, $id);
        $insertStmt->execute();
        $insertStmt->close();
    }
}

// Redirect back to the wishlist page after the operation
header("Location: wishlist.php");
exit;
?>
