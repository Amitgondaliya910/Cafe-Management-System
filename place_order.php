<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'includes/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId        = intval($_SESSION['user_id'] ?? ($_SESSION['customer_id'] ?? 0));
    $customerName  = $_SESSION['first_name'] ?? 'Guest';

    $orderType      = $_POST['order_type']     ?? 'Dine-In';
    $tableNumber    = $_POST['table_number']   ?? '';
    $takeawayName   = $_POST['takeaway_name']  ?? '';
    $paymentMethod  = $_POST['payment_method'] ?? 'COD';
    $totalAmount    = floatval($_POST['total_amount'] ?? 0);
    $cartItemsJson  = $_POST['cart_items']     ?? '[]';
    $cartItems      = json_decode($cartItemsJson, true);

    // Whitelist allowed values to prevent injection
    $allowedOrderTypes = ['Dine-In', 'Takeaway'];
    
    // ✅ FIX: Allow both uppercase/lowercase variations to prevent "Invalid payment method" error
    $allowedPaymentMethods = ['COD', 'ONLINE', 'ONLINE PAYMENT', 'Online', 'Card', 'UPI', 'upi', 'cod', 'online', 'card'];

    if (!in_array($orderType, $allowedOrderTypes)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid order type.']);
        exit;
    }
    if (!in_array($paymentMethod, $allowedPaymentMethods)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid payment method.']);
        exit;
    }

    $tableOrNameTag = ($orderType === 'Dine-In') ? $tableNumber : $takeawayName;

    if ($totalAmount <= 0 || empty($cartItems)) {
        echo json_encode(['status' => 'error', 'message' => 'Cart is empty!']);
        exit;
    }

    // ✅ Use prepared statement for main order INSERT (prevents SQL injection)
    $stmt = mysqli_prepare($conn, "INSERT INTO orders (user_id, customer_name, order_type, table_or_name, payment_method, total_amount, order_status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'Pending', NOW())");
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'DB prepare error.']);
        exit;
    }
    mysqli_stmt_bind_param($stmt, "issssd", $userId, $customerName, $orderType, $tableOrNameTag, $paymentMethod, $totalAmount);

    if (mysqli_stmt_execute($stmt)) {
        $orderId = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);

        // ✅ Prepared statement for each order item INSERT
        $itemStmt = mysqli_prepare($conn, "INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
        if ($itemStmt) {
            foreach ($cartItems as $item) {
                $itemId   = intval($item['id']       ?? 0);
                $quantity = intval($item['quantity'] ?? 1);
                $price    = floatval($item['price']  ?? 0);

                if ($itemId > 0) {
                    mysqli_stmt_bind_param($itemStmt, "iiid", $orderId, $itemId, $quantity, $price);
                    mysqli_stmt_execute($itemStmt);
                }
            }
            mysqli_stmt_close($itemStmt);
        }

        // ✅ Use prepared statement for cafe_tables UPDATE (prevents table-name injection)
        if ($orderType === 'Dine-In' && !empty($tableNumber)) {
            $tblStmt = mysqli_prepare($conn, "UPDATE cafe_tables SET status='occupied' WHERE table_name=?");
            if ($tblStmt) {
                mysqli_stmt_bind_param($tblStmt, "s", $tableNumber);
                mysqli_stmt_execute($tblStmt);
                mysqli_stmt_close($tblStmt);
            }
        }

        // Check if this customer has already left a review
        $hasReviewed = false;
        if ($userId > 0) {
            $revCheckStmt = mysqli_prepare($conn, "SELECT id FROM customer_reviews WHERE user_id = ? LIMIT 1");
            if ($revCheckStmt) {
                mysqli_stmt_bind_param($revCheckStmt, "i", $userId);
                mysqli_stmt_execute($revCheckStmt);
                mysqli_stmt_store_result($revCheckStmt);
                $hasReviewed = (mysqli_stmt_num_rows($revCheckStmt) > 0);
                mysqli_stmt_close($revCheckStmt);
            }
        }

        $showReviewModal = !$hasReviewed;
        $_SESSION['show_review_modal'] = $showReviewModal;

        echo json_encode([
            'status'      => 'success',
            'message'     => 'Order placed successfully!',
            'show_review' => $showReviewModal
        ]);
    } else {
        mysqli_stmt_close($stmt);
        echo json_encode(['status' => 'error', 'message' => 'Database error. Please try again.']);
    }
}
?>