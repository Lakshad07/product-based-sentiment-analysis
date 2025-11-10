<?php
session_start();
include '../inc/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access.");
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['order_id'] ?? 0;

if (!$order_id) {
    die("Invalid order ID.");
}

// Check order ownership and current status
$stmt = $conn->prepare("SELECT status FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Order not found or access denied.");
}

$order = $result->fetch_assoc();

if (!in_array($order['status'], ['Pending', 'Processing'])) {
    die("Order cannot be cancelled. Current status: " . htmlspecialchars($order['status']));
}

// Update status to 'Cancelled'
$update = $conn->prepare("UPDATE orders SET status = 'Cancelled' WHERE id = ? AND user_id = ?");
$update->bind_param("ii", $order_id, $user_id);
$update->execute();

if ($update->affected_rows > 0) {
    header("Location: my_orders.php?msg=Order+cancelled+successfully");
    exit;
} else {
    echo "Failed to cancel order.";
}
?>
