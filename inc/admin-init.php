<?php
// admin-init.php

// Show errors (remove in production!)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// DB connect
include_once __DIR__ . '/db_connect.php';
?>
