<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../login.php');
    exit();
}

include '../inc/db_connect.php';

if (isset($_GET['id'])) {
    $vendor_id = intval($_GET['id']);

    if ($vendor_id > 0) {
        // Check vendor existence first
        $check = mysqli_query($conn, "SELECT id FROM vendors WHERE id = '$vendor_id'");

        if (mysqli_num_rows($check) > 0) {
            // Delete vendor
            $delete = mysqli_query($conn, "DELETE FROM vendors WHERE id = '$vendor_id'");
            if ($delete) {
                header('Location: vendor-list.php?deleted=1');
                exit();
            } else {
                header('Location: vendor-list.php?deleted=0');
                exit();
            }
        } else {
            header('Location: vendor-list.php?deleted=0');
            exit();
        }
    } else {
        header('Location: vendor-list.php?deleted=0');
        exit();
    }
} else {
    header('Location: vendor-list.php');
    exit();
}
?>
