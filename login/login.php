<?php
session_start();
require_once '../inc/db_connect.php';

$error = "";

// CSRF Token generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Log login attempts
function log_login_attempt($identifier, $role, $success) {
    $logfile = 'login_attempts.log';
    $status = $success ? 'SUCCESS' : 'FAILURE';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
    $time = date('Y-m-d H:i:s');
    $log_entry = "[$time] - $ip - $identifier - $role - $status\n";
    file_put_contents($logfile, $log_entry, FILE_APPEND);
}

// Process login
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = "Invalid CSRF token.";
    } else {
        $identifier = trim($_POST['identifier'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';

        if (empty($identifier) || empty($password)) {
            $error = "Username and Password are required.";
        } elseif (!in_array($role, ['admin', 'user'])) {
            $error = "Invalid role selected.";
        } else {
            $table = $role === 'admin' ? 'admins' : 'users';
            $stmt = $conn->prepare("SELECT id, username, password FROM $table WHERE username = ?");
            if ($stmt) {
                $stmt->bind_param("s", $identifier);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($row = $result->fetch_assoc()) {
                    if (password_verify($password, $row['password'])) {
                        $_SESSION['loggedin'] = true;
                        $_SESSION['user_id'] = $row['id'];
                        $_SESSION['username'] = $row['username'];
                        $_SESSION['role'] = $role;

                        if ($role === 'admin') {
                            $_SESSION['admin_logged_in'] = true;
                        }

                        log_login_attempt($identifier, $role, true);
                        header("Location: " . ($role === 'admin' ? "../admin/dashboard.php" : "../user/home.php"));
                        exit;
                    } else {
                        $error = "Incorrect password.";
                        log_login_attempt($identifier, $role, false);
                    }
                } else {
                    $error = "Account not found.";
                    log_login_attempt($identifier, $role, false);
                }
                $stmt->close();
            } else {
                $error = "Database error.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
  <div class="card shadow p-4" style="width: 100%; max-width: 420px;">
    <h4 class="text-center mb-3">Login</h4>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="identifier" class="form-control" placeholder="Enter username" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="role" class="form-select" required>
          <option value="" disabled selected>Select role</option>
          <option value="user">User</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
      <button type="submit" class="btn btn-dark w-100">Login</button>
      <div class="text-center mt-3">
        <a href="signup.php" class="btn btn-link">Don't have an account? Sign up</a><br>
        <a href="forgot-password.php" class="btn btn-link text-danger">Forgot Password?</a>
      </div>
    </form>
  </div>
</div>
</body>
</html>
