<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'customer';

if ($role === 'customer') {
    // કસ્ટમર માટે એના બધા જ ઓર્ડરના સ્ટેટસ લાવો
    $query = "SELECT id, order_status FROM orders WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $orders = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[$row['id']] = $row['order_status'];
    }
    echo json_encode(['success' => true, 'orders' => $orders]);
} 
else if ($role === 'staff' || $role === 'admin') {
    // સ્ટાફ માટે બધા જ એક્ટિવ ઓર્ડરના સ્ટેટસ લાવો
    $query = "SELECT id, order_status FROM orders ORDER BY id DESC LIMIT 20";
    $result = mysqli_query($conn, $query);
    
    $orders = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[$row['id']] = $row['order_status'];
    }
    echo json_encode(['success' => true, 'orders' => $orders]);
}
?>