<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$order_id = intval($_POST['order_id'] ?? 0);

if ($order_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Order ID.']);
    exit;
}

// Check if order belongs to user and is in Pending or Preparing state
$checkStmt = mysqli_prepare($conn, "SELECT order_status FROM orders WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($checkStmt, "ii", $order_id, $user_id);
mysqli_stmt_execute($checkStmt);
mysqli_stmt_bind_result($checkStmt, $order_status);

if (mysqli_stmt_fetch($checkStmt)) {
    mysqli_stmt_close($checkStmt);

    if ($order_status === 'Pending' || $order_status === 'Preparing') {
        $updateStmt = mysqli_prepare($conn, "UPDATE orders SET order_status = 'Cancelled' WHERE id = ?");
        mysqli_stmt_bind_param($updateStmt, "i", $order_id);
        if (mysqli_stmt_execute($updateStmt)) {
            echo json_encode(['status' => 'success', 'message' => 'Order cancelled successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database update failed.']);
        }
        mysqli_stmt_close($updateStmt);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'You cannot cancel this order once it is Ready or Completed.']);
    }
} else {
    mysqli_stmt_close($checkStmt);
    echo json_encode(['status' => 'error', 'message' => 'Order not found.']);
}
?>