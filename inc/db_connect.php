<?php
// db_connect.php

// Enable strict error reporting for mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Database credentials
$servername = "localhost";
$username = "swetha";
$password = "password";
$database = "pbsa";

try {
    // Establish database connection
    $conn = new mysqli($servername, $username, $password, $database);
    
    // Set character set to handle multibyte characters (e.g., emojis)
    $conn->set_charset("utf8mb4"); 
} catch (mysqli_sql_exception $e) {
    // Display styled error message (for dev purposes only)
    die("<h2 style='color:red; text-align:center; margin-top:50px;'>Database Connection Failed: " . $e->getMessage() . "</h2>");
}
?>
