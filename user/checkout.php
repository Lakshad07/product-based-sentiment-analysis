<?php
session_start();
include '../inc/db_connect.php';

$userId = $_POST['user_id'] ?? null;
if (!$userId) {
    header("Location: cart.php");
    exit;
}

// Fetch cart items
$stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$cartResult = $stmt->get_result();

if ($cartResult->num_rows === 0) {
    header("Location: cart.php");
    exit;
}

// Create new order
$conn->query("START TRANSACTION");
$orderStmt = $conn->prepare("INSERT INTO orders (user_id, created_at) VALUES (?, NOW())");
$orderStmt->bind_param("i", $userId);
$orderStmt->execute();
$orderId = $conn->insert_id;

// Insert order items
$itemStmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");

include '../inc/price_config.php';

while ($row = $cartResult->fetch_assoc()) {
    $productId = $row['product_id'];
    $quantity = $row['quantity'];

    $productQuery = $conn->prepare("SELECT price FROM mytable WHERE id = ?");
    $productQuery->bind_param("i", $productId);
    $productQuery->execute();
    $productResult = $productQuery->get_result();
    $product = $productResult->fetch_assoc();

    $price = round($product['price'] * DISCOUNT_PRICE_MULTIPLIER, 2);

    $itemStmt->bind_param("iiid", $orderId, $productId, $quantity, $price);
    $itemStmt->execute();
}

// Clear cart
$clearCart = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
$clearCart->bind_param("i", $userId);
$clearCart->execute();

$conn->query("COMMIT");

// Redirect to order success
header("Location: order-success.php?order_id=$orderId");
exit;
?>
