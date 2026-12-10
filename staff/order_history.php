<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

// સ્ટાફ ઓથોરિટી ચેક
if (!isset($_SESSION['staff_id']) || $_SESSION['staff_role'] !== 'staff') {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: ../auth/login.php");
    exit;
}

// 📅 Date Range Filter Logic (From Date & To Date)
$start_date = $_GET['start_date'] ?? date('Y-m-d');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

$safe_start = mysqli_real_escape_string($conn, $start_date);
$safe_end = mysqli_real_escape_string($conn, $end_date);

// ડેટ-રેન્જ મુજબ હિસ્ટ્રી ફેચ કરવી
$historyRes = mysqli_query($conn, "SELECT * FROM order_history WHERE DATE(created_at) BETWEEN '$safe_start' AND '$safe_end' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History - Staff Dashboard</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..800;1,400..800&family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="staff_layout.css?v=2.0">

    <style>
        .order-card {
          background: var(--bg-card-inner); border: 1px solid var(--border-subtle); border-radius: 20px; padding: 1.3rem; box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }
        .order-id-badge { background-color: #EFE8DF; color: var(--accent-brown); border: 1px solid var(--border-subtle); font-weight: 700; font-size: 0.78rem; padding: 0.3rem 0.7rem; border-radius: 10px; }
        .order-type-badge { background-color: var(--bg-card-alt); color: var(--accent-muted); border: 1px solid var(--border-subtle); font-size: 0.7rem; font-weight: 600; padding: 0.3rem 0.6rem; border-radius: 10px; text-transform: uppercase; }
        .customer-name { font-family: var(--font-serif); font-size: 1.15rem; font-weight: 700; color: var(--accent-brown); }
        .info-box { background: #EFE8DF; border: 1px solid var(--border-subtle); border-radius: 14px; padding: 0.75rem 0.9rem; }
        .status-pill { padding: 0.35rem 0.8rem; border-radius: 20px; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; }
        .status-completed { background: #E3EDE0; color: #2E6B34; border: 1px solid rgba(46, 107, 52, 0.2); }
        .status-cancelled { background: #FDE8E8; color: #C94A4A; border: 1px solid rgba(201, 74, 74, 0.2); }
    </style>
</head>
<body>

<div class="dashboard-wrapper">
    <?php $staff_page_title = 'Order History Archive'; include 'staff_header.php'; ?>

    <div class="dashboard-layout">
        <?php include 'staff_sidebar.php'; ?>

        <main class="main-workspace">
            <div class="organic-card">
                
                <!-- Header & Date Range Filter Form -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 pb-3 border-bottom">
                    <div>
                        <h4 class="font-serif fw-bold mb-1">Archived Order History</h4>
                        <p class="text-muted small mb-0">Showing history from <span class="text-primary fw-bold"><?php echo date('d M Y', strtotime($start_date)); ?></span> to <span class="text-primary fw-bold"><?php echo date('d M Y', strtotime($end_date)); ?></span></p>
                    </div>

                    <!-- 📅 Date Range Filter Form (max attribute added) -->
                    <form method="GET" action="order_history.php" class="d-flex align-items-center gap-2 flex-wrap">
                        <div class="d-flex align-items-center gap-1">
                            <label class="small text-muted fw-bold">From:</label>
                            <input type="date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>" max="<?php echo date('Y-m-d'); ?>" class="form-control form-control-sm rounded-3 bg-white border-subtle">
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <label class="small text-muted fw-bold">To:</label>
                            <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>" max="<?php echo date('Y-m-d'); ?>" class="form-control form-control-sm rounded-3 bg-white border-subtle">
                        </div>
                        <button type="submit" class="btn btn-sm btn-dark rounded-3 px-3">Filter</button>
                        <a href="order_history.php" class="btn btn-sm btn-outline-secondary rounded-3">Reset</a>
                    </form>
                </div>

                <!-- History Orders Grid -->
                <div class="row g-4">
                    <?php 
                    if ($historyRes && mysqli_num_rows($historyRes) > 0) {
                        while ($ord = mysqli_fetch_assoc($historyRes)) {
                            $order_id = $ord['id'];
                            $currStatus = $ord['order_status'];
                            
                            // હિસ્ટ્રી ટેબલમાંથી આઇટમ્સ ફેચ કરવી
                            $itemsQuery = "SELECT oi.quantity, m.title 
                                           FROM order_items oi 
                                           JOIN menu_items m ON oi.menu_item_id = m.id 
                                           WHERE oi.order_id = '$order_id'";
                            $itemsRes = mysqli_query($conn, $itemsQuery);
                            ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="order-card h-100 d-flex flex-column justify-content-between">
                                    <div class="order-card-top">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="order-id-badge">Order #<?php echo $ord['id']; ?></span>
                                            <span class="order-type-badge"><?php echo htmlspecialchars($ord['order_type'] ?? 'Dine-In'); ?></span>
                                        </div>

                                        <h5 class="customer-name mb-1 text-truncate"><?php echo htmlspecialchars($ord['customer_name']); ?></h5>
                                        <div class="text-muted small mb-3 text-truncate">
                                            <i class="fa-solid fa-location-dot me-1 text-danger"></i> Table / Tag: <b class="text-dark"><?php echo htmlspecialchars($ord['table_or_name']); ?></b>
                                        </div>

                                        <div class="info-box order-card-items-box mb-3">
                                            <div class="fw-bold small mb-2 text-dark border-bottom pb-1">Ordered Items:</div>
                                            <ul class="list-unstyled mb-0 small">
                                                <?php if ($itemsRes && mysqli_num_rows($itemsRes) > 0): ?>
                                                    <?php while ($item = mysqli_fetch_assoc($itemsRes)): ?>
                                                        <li class="d-flex justify-content-between py-1 border-bottom border-light">
                                                            <span><i class="fa-solid fa-mug-hot me-1 text-warning small"></i> <?php echo htmlspecialchars($item['title']); ?></span>
                                                            <span class="badge bg-secondary-subtle text-dark fw-bold">x<?php echo $item['quantity']; ?></span>
                                                        </li>
                                                    <?php endwhile; ?>
                                                <?php else: ?>
                                                    <li class="text-muted fst-italic">No items found.</li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="order-card-bottom">
                                        <div class="info-box mb-3">
                                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                                <span class="text-muted">Payment:</span>
                                                <span class="fw-semibold text-dark"><?php echo htmlspecialchars($ord['payment_method']); ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center small">
                                                <span class="text-muted">Total Amount:</span>
                                                <span class="fw-bold text-success fs-6">₹<?php echo number_format($ord['total_amount'], 2); ?></span>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center small text-muted mb-3">
                                            <span>Status:</span>
                                            <?php 
                                                $stClass = (strtolower($currStatus) === 'completed') ? 'status-completed' : 'status-cancelled';
                                            ?>
                                            <span class="status-pill <?php echo $stClass; ?>">
                                                <?php echo htmlspecialchars($currStatus); ?>
                                            </span>
                                        </div>

                                        <div class="small text-muted mb-1" style="font-size: 0.78rem;">
                                            <i class="fa-regular fa-clock me-1"></i> Order Time: <?php echo $ord['created_at']; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<div class="col-12"><div class="p-5 text-center text-muted rounded-4" style="background: var(--bg-card-inner); border: 1px dashed var(--border-subtle);">No order history found for this date range.</div></div>';
                    }
                    ?>
                </div>

            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>