<?php
session_start();

function log_event($event) {
    $logfile = __DIR__ . '/login_attempts.log';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
    $time = date('Y-m-d H:i:s');
    $user = $_SESSION['username'] ?? 'UNKNOWN';
    $log_entry = "[$time] - $ip - $user - $event\n";
    file_put_contents($logfile, $log_entry, FILE_APPEND);
}

log_event('LOGOUT');

// Destroy all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Optional: Destroy cookies (for Remember Me or Login cookies)
if (isset($_COOKIE['rememberme'])) {
    // If the remember me cookie is set, expire it
    setcookie('rememberme', '', time() - 3600, '/');
}

// Redirect to login page after logout
header("Location: ../login/login.php?logout=success");
exit();
?>
