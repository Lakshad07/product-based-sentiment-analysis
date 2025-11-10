<?php
// Set header to return JSON response
header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['reply' => 'Invalid request method.']);
    exit;
}

// Get the raw POST data and decode it as JSON
$data = json_decode(file_get_contents('php://input'), true);

// Check if the message field is present and not empty
if (!isset($data['message']) || empty(trim($data['message']))) {
    echo json_encode(['reply' => 'Please enter a question.']);
    exit;
}

$message = strtolower(trim($data['message']));

// Database credentials
$host = 'localhost';
$user = 'swetha';       // your DB username
$pass = 'password';     // your DB password
$db   = 'pbsa';         // your DB name

// Create database connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    echo json_encode(['reply' => 'Failed to connect to the database.']);
    exit;
}

// Prepare and execute SQL to match the user message
$stmt = $conn->prepare("SELECT answer FROM chatbot_faqs WHERE LOWER(question) LIKE CONCAT('%', ?, '%') LIMIT 1");
$stmt->bind_param("s", $message);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $reply = $row['answer'];
} else {
    $reply = "Sorry, I couldn't find an answer to that. Please try asking something else.";
}

$stmt->close();
$conn->close();

// Return the reply in JSON format
echo json_encode(['reply' => nl2br($reply)]);
?>
