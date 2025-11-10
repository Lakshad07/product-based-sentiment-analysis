<?php
session_start();

// Session timeout security
$timeout_duration = 1800;
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: ../login/login.php?timeout=1");
    exit;
}
$_SESSION['LAST_ACTIVITY'] = time();

// Admin authentication
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login.php");
    exit;
}

// Secure include for DB connection
include $_SERVER['DOCUMENT_ROOT'] . '/product based sentiment analysis/inc/db_connect.php';

// Handle Order Status Update
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = $_POST['status'];

    // Prepare and execute the SQL query to update the order status
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $order_id);
    $stmt->execute();

    // Check if update was successful and prepare message
    if ($stmt->affected_rows > 0) {
        $message = ['type' => 'success', 'text' => 'Order status updated successfully.'];
        sendStatusUpdateEmail($order_id, $status); // Send email to user
    } else {
        $message = ['type' => 'danger', 'text' => 'Failed to update order status.'];
    }
    $stmt->close();
}

// Fetch order data if available via GET parameter for pre-filling the form
$order_id_prefill = '';
$status_prefill = '';

if (isset($_GET['order_id'])) {
    $order_id_prefill = intval($_GET['order_id']);

    $stmt = $conn->prepare("SELECT status FROM orders WHERE id = ?");
    $stmt->bind_param("i", $order_id_prefill);
    $stmt->execute();
    $stmt->bind_result($status_prefill);
    $stmt->fetch();
    $stmt->close();
}

// Function to send email notification
function sendStatusUpdateEmail($order_id, $status) {
    global $conn;

    // Get user's email from the order
    $stmt = $conn->prepare("SELECT users.email FROM orders INNER JOIN users ON orders.user_id = users.id WHERE orders.id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $stmt->bind_result($email);
    $stmt->fetch();
    $stmt->close();

    // Send email (example using PHP mail function)
    $subject = "Order Status Updated";
    $message = "Dear Customer,\n\nYour order #$order_id status has been updated to: $status.\n\nThank you for shopping with us!";
    $headers = "From: no-reply@yourwebsite.com";

    // Use mail() function for sending the email (ensure your server can send emails)
    mail($email, $subject, $message, $headers);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Order Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/product based sentiment analysis/admin/admin-header.php'; ?>

<div class="container mt-5 mb-5">
    <h3 class="text-primary mb-4">Update Order Status</h3>

    <?php if (isset($message)): ?>
        <div class="alert alert-<?= htmlspecialchars($message['type']) ?>">
            <?= htmlspecialchars($message['text']) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Order Status Form</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="update_order_status.php">
                <div class="mb-3">
                    <label for="order_id" class="form-label">Order ID</label>
                    <input type="number" id="order_id" name="order_id" class="form-control" required value="<?= htmlspecialchars($order_id_prefill) ?>">
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Order Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <?php
                        $statuses = ['Pending', 'Shipped', 'Delivered'];
                        foreach ($statuses as $s) {
                            $selected = ($s == $status_prefill) ? 'selected' : '';
                            echo "<option value='$s' $selected>$s</option>";
                        }
                        ?>
                    </select>
                </div>

                <button type="submit" name="update_status" class="btn btn-success">Update Status</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
