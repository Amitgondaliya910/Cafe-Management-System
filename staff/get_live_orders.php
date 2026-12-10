<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../includes/db.php';

// માત્ર સ્ટાફ માટે
if (!isset($_SESSION['staff_id'])) exit;

$ordersResult = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
$orders = [];

while ($row = mysqli_fetch_assoc($ordersResult)) {
    // દરેક ઓર્ડરની આઇટમ્સ પણ સાથે લાવો
    $order_id = $row['id'];
    $itemsQuery = "SELECT oi.quantity, m.title FROM order_items oi JOIN menu_items m ON oi.menu_item_id = m.id WHERE oi.order_id = '$order_id'";
    $itemsRes = mysqli_query($conn, $itemsQuery);
    $items = [];
    while ($item = mysqli_fetch_assoc($itemsRes)) { $items[] = $item; }
    $row['items'] = $items;
    $orders[] = $row;
}
header('Content-Type: application/json');
echo json_encode($orders);
?>