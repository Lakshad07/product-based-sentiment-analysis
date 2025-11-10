<?php
include '../inc/admin-session-check.php';
session_start();
require_once '../inc/db_connect.php';

// Ensure the user is an admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location:login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and fetch inputs
    $title = trim($_POST['title']);
    $price = (float)$_POST['price'];
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $image = trim($_POST['image']);
    $rating_rate = (float)$_POST['rating_rate'];
    $rating_count = (int)$_POST['rating_count'];

// Prepare SQL Insert
$stmt = $conn->prepare("INSERT INTO mytable 
    (title, price, description, category, image, rating_rate, rating_count) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");

if ($stmt) {
    $stmt->bind_param("sdsssdi", $title, $price, $description, $category, $image, $rating_rate, $rating_count);
    $stmt->execute();
    $stmt->close();

// Redirect after successful insert
header("Location: dashboard.php?status=success");
exit;
} else {
    echo "Database error: " . $conn->error;
}
} else {
    echo "Invalid request.";
}
?>
