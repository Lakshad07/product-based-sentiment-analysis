<?php
include '../../inc/admin-session-check.php';
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}
include '../db.php';

if (isset($_GET['id'])) {
    $purchase_id = intval($_GET['id']);

    // First delete related items
    $delete_items = mysqli_query($conn, "DELETE FROM purchase_items WHERE purchase_id = $purchase_id");

    // Then delete the purchase itself
    $delete_purchase = mysqli_query($conn, "DELETE FROM purchases WHERE id = $purchase_id");

    if ($delete_purchase) {
        $_SESSION['success'] = "Purchase deleted successfully.";
    } else {
        $_SESSION['error'] = "Failed to delete purchase.";
    }
}
header("Location: purchase-view.php");
exit();
?>
