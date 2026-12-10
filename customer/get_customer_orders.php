<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    exit(json_encode(['error' => 'Unauthorized']));
}

$user_id = $_SESSION['user_id'];
$my_orders = [];

$query = "SELECT o.*, 
          GROUP_CONCAT(CONCAT(m.title, ' (x', oi.quantity, ')') SEPARATOR ', ') as items_summary
          FROM orders o
          LEFT JOIN order_items oi ON o.id = oi.order_id
          LEFT JOIN menu_items m ON oi.menu_item_id = m.id
          WHERE o.user_id = ?
          GROUP BY o.id
          ORDER BY o.id DESC";

$stmtOrders = mysqli_prepare($conn, $query);
if ($stmtOrders) {
    mysqli_stmt_bind_param($stmtOrders, "i", $user_id);
    mysqli_stmt_execute($stmtOrders);
    $res = mysqli_stmt_get_result($stmtOrders);
    while ($row = mysqli_fetch_assoc($res)) {
        $my_orders[] = $row;
    }
    mysqli_stmt_close($stmtOrders);
}

header('Content-Type: application/json');
echo json_encode($my_orders);
?>