<?php
// submit_review.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get user details from session
    $email  = $_SESSION['user_email']    ?? $_SESSION['customer_email'] ?? $_SESSION['email'] ?? 'Guest';
    $userId = intval($_SESSION['user_id'] ?? $_SESSION['customer_id']  ?? 0);

    $rating  = intval($_POST['rating']  ?? 0);
    $tags    = trim($_POST['tags']    ?? '');
    $comment = trim($_POST['comment'] ?? '');

    if ($rating < 1 || $rating > 5) {
        echo json_encode(['status' => 'error', 'message' => 'Please select a rating!']);
        exit;
    }

    // ✅ FIX: Check for duplicate review before inserting (one review per logged-in user)
    if ($userId > 0) {
        $checkStmt = mysqli_prepare($conn, "SELECT id FROM customer_reviews WHERE user_id = ? LIMIT 1");
        if ($checkStmt) {
            mysqli_stmt_bind_param($checkStmt, "i", $userId);
            mysqli_stmt_execute($checkStmt);
            mysqli_stmt_store_result($checkStmt);
            if (mysqli_stmt_num_rows($checkStmt) > 0) {
                mysqli_stmt_close($checkStmt);
                echo json_encode(['status' => 'error', 'message' => 'You have already submitted a review. Thank you!']);
                exit;
            }
            mysqli_stmt_close($checkStmt);
        }
    }

    // ✅ FIX: Use prepared statement for INSERT (prevents SQL injection)
    $insertStmt = mysqli_prepare($conn, "INSERT INTO customer_reviews (user_id, email, rating, tags, comment) VALUES (?, ?, ?, ?, ?)");
    if (!$insertStmt) {
        echo json_encode(['status' => 'error', 'message' => 'Database prepare error.']);
        exit;
    }
    mysqli_stmt_bind_param($insertStmt, "isiss", $userId, $email, $rating, $tags, $comment);

    if (mysqli_stmt_execute($insertStmt)) {
        echo json_encode(['status' => 'success', 'message' => 'Review saved successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error. Please try again.']);
    }
    mysqli_stmt_close($insertStmt);
}
?>