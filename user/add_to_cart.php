<?php
// Include session check and database connection
include '../inc/user-session-check.php'; 
include '../inc/db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id']; 
    $quantity = $_POST['quantity'] ?? 1;

    // Get user ID from session
    $userId = $_SESSION['user_id'] ?? null;
    if (!$userId) {
        header("Location: login.php");
        exit;
    }

    // Check if product already in cart
    $stmt = $conn->prepare("SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $userId, $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Update quantity
        $row = $result->fetch_assoc();
        $newQuantity = $row['quantity'] + $quantity;
        $updateStmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
        $updateStmt->bind_param("iii", $newQuantity, $userId, $id);
        $updateStmt->execute();
    } else {
        // Insert new cart item
        $insertStmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $insertStmt->bind_param("iii", $userId, $id, $quantity);
        $insertStmt->execute();
    }
}

header("Location: cart.php");
exit;
?>
