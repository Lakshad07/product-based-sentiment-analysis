<?php
// Check if a session is already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function log_event($event) {
    $logfile = __DIR__ . '/../login/login_attempts.log';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
    $time = date('Y-m-d H:i:s');
    $user = $_SESSION['username'] ?? 'UNKNOWN';
    $log_entry = "[$time] - $ip - $user - $event\n";
    file_put_contents($logfile, $log_entry, FILE_APPEND);
}

// Set timeout duration (seconds)
$timeout_duration = 1800; // 30 minutes

// If last activity is set and timeout exceeded
if (isset($_SESSION['LAST_ACTIVITY']) && 
    (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
    
    log_event('SESSION TIMEOUT - ADMIN');

    // Destroy session and redirect to login page with timeout message
    session_unset();
    session_destroy();
    header("Location: ../login/login.php?timeout=1");
    exit();
}

// Update last activity time
$_SESSION['LAST_ACTIVITY'] = time();

// Check if user is logged in and is admin
if (!isset($_SESSION['loggedin']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login.php");
    exit();
}
?>
