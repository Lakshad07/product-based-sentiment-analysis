<?php
// Enable full error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once '../inc/db_connect.php';

// Check if DB connection exists
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($new_password) || empty($confirm_password)) {
        $error = "All fields are required.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if user exists
        $stmt_check = $conn->prepare("SELECT * FROM users WHERE username = ?");
        if (!$stmt_check) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt_check->bind_param("s", $username);
        $stmt_check->execute();
        $result = $stmt_check->get_result();

        if ($result->num_rows > 0) {
            // User found
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update password
            $stmt_update = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
            if (!$stmt_update) {
                $error = "Prepare failed: " . $conn->error;
            } else {
                $stmt_update->bind_param("ss", $hashed_password, $username);
                if ($stmt_update->execute()) {
                    if ($stmt_update->affected_rows > 0) {
                        $success = "Password successfully reset. You can now log in.";
                    } else {
                        $error = "Password not updated (same as old one or issue with username match).";
                    }
                } else {
                    $error = "Failed to update password: " . $stmt_update->error;
                }
                $stmt_update->close();
            }
        } else {
            $error = "Username not found.";
        }

        $stmt_check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
  <div class="card shadow p-4" style="width: 100%; max-width: 420px;">
    <h4 class="text-center mb-3">Reset Password</h4>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="forgot-password.php">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
      </div>
      <div class="mb-3">
        <label class="form-label">New Password</label>
        <input type="password" name="new_password" class="form-control" placeholder="New password" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="confirm_password" class="form-control" placeholder="Confirm password" required>
      </div>
      <button type="submit" class="btn btn-dark w-100">Reset Password</button>
      <div class="text-center mt-3">
        <a href="login.php" class="btn btn-link">Back to Login</a>
      </div>
    </form>
  </div>
</div>
</body>
</html>
