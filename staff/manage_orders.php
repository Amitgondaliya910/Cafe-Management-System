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

// જો લોગઆઉટ કરવું હોય
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: ../auth/login.php");
    exit;
}

// 🕒 2. ઓટો-આર્કાઈવ (ઓટો-શિફ્ટ) લોજિક: જે ઓર્ડર Completed અથવા Cancelled થયાને 24 કલાક વીતી ગયા હોય તેને orders ટેબલમાંથી હટાવી order_history માં મોકલો
$checkOldOrders = mysqli_query($conn, "SELECT * FROM orders WHERE (order_status = 'Completed' AND completed_at IS NOT NULL AND completed_at < (NOW() - INTERVAL 24 HOUR)) OR (LOWER(order_status) IN ('cancelled', 'cancelled_by_staff') AND created_at < (NOW() - INTERVAL 24 HOUR))");

if ($checkOldOrders && mysqli_num_rows($checkOldOrders) > 0) {
    while ($oldOrd = mysqli_fetch_assoc($checkOldOrders)) {
        $o_id = $oldOrd['id'];
        $c_name = mysqli_real_escape_string($conn, $oldOrd['customer_name']);
        $t_name = mysqli_real_escape_string($conn, $oldOrd['table_or_name']);
        $o_type = mysqli_real_escape_string($conn, $oldOrd['order_type']);
        $t_amt = $oldOrd['total_amount'];
        $p_meth = mysqli_real_escape_string($conn, $oldOrd['payment_method']);
        $o_stat = mysqli_real_escape_string($conn, $oldOrd['order_status']);
        $cr_at = $oldOrd['created_at'];
        $co_at = $oldOrd['completed_at'] ? "'" . $oldOrd['completed_at'] . "'" : "NULL";

        // 1. History ટેબલમાં સેવ કરો
        mysqli_query($conn, "INSERT IGNORE INTO order_history (id, customer_name, table_or_name, order_type, total_amount, payment_method, order_status, created_at, completed_at) 
                             VALUES ('$o_id', '$c_name', '$t_name', '$o_type', '$t_amt', '$p_meth', '$o_stat', '$cr_at', $co_at)");
        
        // 2. લાઈવ orders ટેબલમાંથી ડિલીટ કરો
        mysqli_query($conn, "DELETE FROM orders WHERE id = '$o_id'");
    }
}

// ઓર્ડરનું સ્ટેટસ અપડેટ કરવા માટે
if (isset($_POST['update_order_status'])) {
    $orderId = intval($_POST['order_id']);
    $newStatus = mysqli_real_escape_string($conn, $_POST['status']);
    
    // સુરક્ષા માટે ચેક કરો કે ડેટાબેઝમાં ઓર્ડર પહેલેથી જ Cancelled તો નથી ને?
    $chkQ = mysqli_query($conn, "SELECT order_status FROM orders WHERE id = '$orderId' LIMIT 1");
    if($chkQ && $row = mysqli_fetch_assoc($chkQ)) {
        $currDbStatus = strtolower($row['order_status']);
        if($currDbStatus !== 'cancelled' && $currDbStatus !== 'cancelled_by_staff') {
            
            if ($newStatus === 'Completed') {
                mysqli_query($conn, "UPDATE orders SET order_status='$newStatus', completed_at=NOW() WHERE id='$orderId'");
            } else {
                // અહીં સ્ટાફ દ્વારા કેન્સલ કરવામાં આવે તો 'Cancelled_By_Staff' બરાબર સેવ થશે
                mysqli_query($conn, "UPDATE orders SET order_status='$newStatus', completed_at=NULL WHERE id='$orderId'");
            }
        }
    }
    
    header("Location: manage_orders.php");
    exit;
}

// Filter parameter from URL (default: 'all')
$filterStatus = $_GET['status'] ?? 'all';

// બધા લાઇવ ઓર્ડર મેળવો
$ordersResult = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");

// Categorize orders into separate arrays
$pendingOrders = [];
$preparingOrders = [];
$completedOrders = [];
$cancelledOrders = [];

$totalOrders = 0;

if ($ordersResult && mysqli_num_rows($ordersResult) > 0) {
    while ($row = mysqli_fetch_assoc($ordersResult)) {
        $totalOrders++;
        $st = strtolower(trim($row['order_status']));
        if ($st === 'pending') {
            $pendingOrders[] = $row;
        } elseif ($st === 'preparing') {
            $preparingOrders[] = $row;
        } elseif ($st === 'completed') {
            $completedOrders[] = $row;
        } elseif ($st === 'cancelled' || $st === 'cancelled_by_staff') {
            // અહીં બંને કેસ હેન્ડલ થઈ જશે (યુઝર કેન્સલ કરે કે સ્ટાફ કેન્સલ કરે)
            $cancelledOrders[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Staff Dashboard</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..800;1,400..800&family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="staff_layout.css?v=2.0">

    <style>
        /* Stats Counter Buttons */
        .stat-pill-card {
          background: var(--bg-card);
          border: 1px solid var(--border-subtle);
          border-radius: 20px;
          padding: 1rem 1.2rem;
          display: flex;
          align-items: center;
          justify-content: space-between;
          box-shadow: var(--shadow-soft);
          transition: all 0.25s ease;
          text-decoration: none !important;
          color: inherit;
        }

        .stat-pill-card:hover, .stat-pill-card.active {
          transform: translateY(-2px);
          border-color: var(--accent-gold);
          box-shadow: 0 6px 16px rgba(197, 160, 89, 0.15);
        }

        .stat-icon {
          width: 42px;
          height: 42px;
          border-radius: 14px;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 1.1rem;
        }

        /* Section Titles */
        .section-header {
          display: flex;
          align-items: center;
          gap: 10px;
          padding-bottom: 0.75rem;
          margin-bottom: 1.2rem;
          border-bottom: 2px solid var(--border-subtle);
        }

        .section-title {
          font-family: var(--font-serif);
          font-size: 1.2rem;
          font-weight: 700;
          margin: 0;
        }

        /* Order Cards */
        .order-card {
          background: var(--bg-card-inner);
          border: 1px solid var(--border-subtle);
          border-radius: 20px;
          padding: 1.3rem;
          box-shadow: 0 2px 5px rgba(0,0,0,0.02);
          transition: transform 0.2s, box-shadow 0.2s;
        }

        .order-card:hover {
          transform: translateY(-2px);
          box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        }

        .order-id-badge {
          background-color: #EFE8DF;
          color: var(--accent-brown);
          border: 1px solid var(--border-subtle);
          font-weight: 700;
          font-size: 0.78rem;
          padding: 0.3rem 0.7rem;
          border-radius: 10px;
        }

        .order-type-badge {
          background-color: var(--bg-card-alt);
          color: var(--accent-muted);
          border: 1px solid var(--border-subtle);
          font-size: 0.7rem;
          font-weight: 600;
          padding: 0.3rem 0.6rem;
          border-radius: 10px;
          text-transform: uppercase;
        }

        .customer-name {
          font-family: var(--font-serif);
          font-size: 1.15rem;
          font-weight: 700;
          color: var(--accent-brown);
        }

        .info-box {
          background: #EFE8DF;
          border: 1px solid var(--border-subtle);
          border-radius: 14px;
          padding: 0.75rem 0.9rem;
        }

        /* Status Badges */
        .status-pill {
          padding: 0.35rem 0.8rem;
          border-radius: 20px;
          font-size: 0.72rem;
          font-weight: 700;
          letter-spacing: 0.3px;
          text-transform: uppercase;
          display: inline-flex;
          align-items: center;
          gap: 5px;
        }

        .status-pending { background: #FEF3E2; color: #B45309; border: 1px solid rgba(180, 83, 9, 0.2); }
        .status-preparing { background: #E1F5FE; color: #0288D1; border: 1px solid rgba(2, 136, 209, 0.2); }
        .status-completed { background: #E3EDE0; color: #2E6B34; border: 1px solid rgba(46, 107, 52, 0.2); }
        .status-cancelled { background: #FDE8E8; color: #C94A4A; border: 1px solid rgba(201, 74, 74, 0.2); }

        /* Form Controls */
        .select-dark-custom {
          background-color: #EFE8DF !important;
          color: var(--accent-brown) !important;
          border: 1px solid var(--border-subtle) !important;
          border-radius: 14px 0 0 14px !important;
          font-size: 0.85rem !important;
          padding: 0.6rem 1rem !important;
          cursor: pointer;
        }

        .select-dark-custom:focus {
          border-color: var(--accent-gold) !important;
          box-shadow: 0 0 0 2px rgba(197, 160, 89, 0.2) !important;
          outline: none;
        }

        .btn-save-gold {
          background-color: var(--accent-brown);
          color: #FAF6F0;
          font-weight: 600;
          font-size: 0.83rem;
          border-radius: 0 14px 14px 0 !important;
          padding: 0.6rem 1.2rem;
          border: none;
          transition: all 0.25s ease;
        }

        .btn-save-gold:hover { background-color: #3D302B; color: #FFF; }

        .btn-logout-custom {
          background-color: rgba(201, 74, 74, 0.1);
          color: #C94A4A;
          border: 1px solid rgba(201, 74, 74, 0.2);
          font-weight: 600;
          border-radius: 14px;
          padding: 0.5rem 1rem;
          transition: all 0.25s ease;
          text-decoration: none;
          display: inline-flex;
          align-items: center;
          gap: 6px;
          font-size: 0.85rem;
          margin-left: 15px;
        }
        .btn-logout-custom:hover { background-color: #C94A4A; color: #FFF; }

        .custom-dropdown-option {
          cursor: pointer;
          font-size: 0.85rem;
          transition: background 0.2s;
        }
        .custom-dropdown-option:hover { background-color: #EFE7DD !important; }
    </style>
</head>
<body>

<div class="dashboard-wrapper">
    <?php $staff_page_title = 'Orders Management'; include 'staff_header.php'; ?>

    <!-- Dashboard Body -->
    <div class="dashboard-layout">
        <?php include 'staff_sidebar.php'; ?>

        <!-- Main Workspace -->
        <main class="main-workspace">

            <!-- Metrics Overview Bar (Clickable Filter Tabs) -->
            <div class="row g-3 mb-2">
                <div class="col-lg col-md-4 col-6">
                    <a href="manage_orders.php?status=all" class="stat-pill-card <?php echo ($filterStatus === 'all') ? 'active' : ''; ?>">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase">All Orders</div>
                            <div class="fs-4 fw-bold" style="color: var(--accent-brown);"><?php echo $totalOrders; ?></div>
                        </div>
                        <div class="stat-icon" style="background: #EFE8DF; color: var(--accent-brown);">
                            <i class="fa-solid fa-box-archive"></i>
                        </div>
                    </a>
                </div>
                <div class="col-lg col-md-4 col-6">
                    <a href="manage_orders.php?status=pending" class="stat-pill-card <?php echo ($filterStatus === 'pending') ? 'active' : ''; ?>">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase">Pending ⏳</div>
                            <div class="fs-4 fw-bold" style="color: #B45309;"><?php echo count($pendingOrders); ?></div>
                        </div>
                        <div class="stat-icon" style="background: #FEF3E2; color: #B45309;">
                            <i class="fa-solid fa-hourglass-half"></i>
                        </div>
                    </a>
                </div>
                <div class="col-lg col-md-4 col-6">
                    <a href="manage_orders.php?status=preparing" class="stat-pill-card <?php echo ($filterStatus === 'preparing') ? 'active' : ''; ?>">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase">Preparing ☕</div>
                            <div class="fs-4 fw-bold" style="color: #0288D1;"><?php echo count($preparingOrders); ?></div>
                        </div>
                        <div class="stat-icon" style="background: #E1F5FE; color: #0288D1;">
                            <i class="fa-solid fa-fire-burner"></i>
                        </div>
                    </a>
                </div>
                <div class="col-lg col-md-6 col-6">
                    <a href="manage_orders.php?status=completed" class="stat-pill-card <?php echo ($filterStatus === 'completed') ? 'active' : ''; ?>">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase">Completed ✅</div>
                            <div class="fs-4 fw-bold" style="color: #2E6B34;"><?php echo count($completedOrders); ?></div>
                        </div>
                        <div class="stat-icon" style="background: #E3EDE0; color: #2E6B34;">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </a>
                </div>
                <div class="col-lg col-md-6 col-6">
                    <a href="manage_orders.php?status=cancelled" class="stat-pill-card <?php echo ($filterStatus === 'cancelled') ? 'active' : ''; ?>">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase">Cancelled ❌</div>
                            <div class="fs-4 fw-bold" style="color: #C94A4A;"><?php echo count($cancelledOrders); ?></div>
                        </div>
                        <div class="stat-icon" style="background: #FDE8E8; color: #C94A4A;">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Orders Container -->
            <div class="organic-card">

                <?php 
                // Helper function to render an array of orders
                function renderOrderCards($orderList, $conn) {
                    if (empty($orderList)) {
                        echo '<div class="col-12"><div class="p-4 text-center text-muted rounded-4" style="background: var(--bg-card-inner); border: 1px dashed var(--border-subtle);">No orders in this category.</div></div>';
                        return;
                    }
                    foreach ($orderList as $ord) {
                        $order_id = $ord['id'];
                        $currStatus = $ord['order_status'];
                        $isAlreadyCancelled = (strtolower($currStatus) === 'cancelled' || strtolower($currStatus) === 'cancelled_by_staff');
                        
                        // ☕ આ ઓર્ડરની અંદર કઈ કઈ આઇટમ્સ છે તે ડેટાબેઝમાંથી લાવો
                        $itemsQuery = "SELECT oi.quantity, m.title 
                                       FROM order_items oi 
                                       JOIN menu_items m ON oi.menu_item_id = m.id 
                                       WHERE oi.order_id = '$order_id'";
                        $itemsRes = mysqli_query($conn, $itemsQuery);
                        ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="order-card h-100 d-flex flex-column justify-content-between">
                                <div class="order-card-top">
                                    <!-- Header & Type -->
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="order-id-badge">Order #<?php echo $ord['id']; ?></span>
                                        <span class="order-type-badge"><?php echo htmlspecialchars($ord['order_type'] ?? 'Dine-In'); ?></span>
                                    </div>

                                    <!-- Customer & Location -->
                                    <h5 class="customer-name mb-1 text-truncate"><?php echo htmlspecialchars($ord['customer_name']); ?></h5>
                                    <div class="text-muted small mb-3 text-truncate">
                                        <i class="fa-solid fa-location-dot me-1 text-danger"></i> Table / Tag: <b class="text-dark"><?php echo htmlspecialchars($ord['table_or_name']); ?></b>
                                    </div>

                                    <!-- Ordered Items List Box (Flexible & Uniform Height) -->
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
                                                <li class="text-muted fst-italic">No items found for this order.</li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </div>

                                <div class="order-card-bottom">
                                    <!-- Order Info Box -->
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

                                    <!-- Current Status Pill -->
                                    <div class="d-flex justify-content-between align-items-center small text-muted mb-3">
                                        <span>Status:</span>
                                        <?php
                                            $statusClass = 'status-pending';
                                            if ($currStatus === 'Preparing') $statusClass = 'status-preparing';
                                            elseif ($currStatus === 'Completed') $statusClass = 'status-completed';
                                            elseif ($isAlreadyCancelled) $statusClass = 'status-cancelled';
                                        ?>
                                        <span class="status-pill <?php echo $statusClass; ?>">
                                            <?php 
                                                if(strtolower($currStatus) === 'cancelled_by_staff') echo 'Cancelled (Staff)';
                                                else echo htmlspecialchars($currStatus); 
                                            ?>
                                        </span>
                                    </div>

                                    <div class="small text-muted mb-3" style="font-size: 0.78rem;">
                                        <i class="fa-regular fa-clock me-1"></i> <?php echo $ord['created_at']; ?>
                                    </div>

                                    <!-- Custom Status Dropdown Form -->
                                    <form action="" method="POST" class="mt-2">
                                    <input type="hidden" name="order_id" value="<?php echo $ord['id']; ?>">
                                    <input type="hidden" name="status" id="statusVal_<?php echo $ord['id']; ?>" value="<?php echo htmlspecialchars($ord['order_status']); ?>">
                                    
                                    <div class="d-flex gap-2">
                                        <div class="custom-dropdown-wrapper flex-grow-1 position-relative">
                                            <?php if ($isAlreadyCancelled): ?>
                                                <!-- જો ઓર્ડર પહેલેથી Cancelled હોય તો સ્ટાફ માટે ડ્રોપડાઉન બંધ રાખો -->
                                                <div class="form-select select-dark-custom text-muted d-flex justify-content-between align-items-center" style="cursor: not-allowed; opacity: 0.75;">
                                                    <span>Cancelled ❌ (Locked)</span>
                                                </div>
                                            <?php else: ?>
                                                <div class="custom-dropdown-selected form-select select-dark-custom d-flex justify-content-between align-items-center" onclick="toggleStatusDropdown(event, 'statusList_<?php echo $ord['id']; ?>')">
                                                    <span id="statusText_<?php echo $ord['id']; ?>">
                                                        <?php 
                                                            $lcStatus = strtolower($currStatus);
                                                            if($lcStatus === 'pending') echo 'Pending ⏳';
                                                            elseif($lcStatus === 'preparing') echo 'Preparing ☕';
                                                            elseif($lcStatus === 'completed') echo 'Completed ✅';
                                                            elseif($lcStatus === 'cancelled' || $lcStatus === 'cancelled_by_staff') echo 'Cancelled ❌';
                                                            else echo $currStatus;
                                                        ?>
                                                    </span>
                                                    <i class="bi bi-chevron-down small"></i>
                                                </div>
                                                <div class="custom-dropdown-list shadow-lg" id="statusList_<?php echo $ord['id']; ?>" style="display: none; position: absolute; top: 105%; left: 0; right: 0; background-color: #FAF6F0; border: 1px solid var(--border-subtle); border-radius: 14px; z-index: 99; padding: 5px;">
                                                    <div class="custom-dropdown-option px-3 py-2 rounded-3 text-dark" onclick="selectStatus(<?php echo $ord['id']; ?>, 'Pending', 'Pending ⏳')">Pending ⏳</div>
                                                    <div class="custom-dropdown-option px-3 py-2 rounded-3 text-dark" onclick="selectStatus(<?php echo $ord['id']; ?>, 'Preparing', 'Preparing ☕')">Preparing ☕</div>
                                                    <div class="custom-dropdown-option px-3 py-2 rounded-3 text-dark" onclick="selectStatus(<?php echo $ord['id']; ?>, 'Completed', 'Completed ✅')">Completed ✅</div>
                                                    <div class="custom-dropdown-option px-3 py-2 rounded-3 text-danger fw-bold" onclick="selectStatus(<?php echo $ord['id']; ?>, 'Cancelled_By_Staff', 'Cancelled ❌')">Cancelled ❌</div>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <?php if (!$isAlreadyCancelled): ?>
                                            <button type="submit" name="update_order_status" class="btn btn-save-gold px-3">
                                                <i class="fa-solid fa-floppy-disk me-1"></i> Save
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                    </form>
                                </div>

                            </div>
                        </div>
                        <?php
                    }
                }
                ?>

                <!-- 1️⃣ PENDING ORDERS SECTION -->
                <?php if ($filterStatus === 'all' || $filterStatus === 'pending'): ?>
                    <div class="mb-5">
                        <div class="section-header">
                            <i class="fa-solid fa-hourglass-half text-warning fs-5"></i>
                            <h4 class="section-title">Pending Orders</h4>
                            <span class="badge bg-warning text-dark rounded-pill px-2.5 ms-2"><?php echo count($pendingOrders); ?></span>
                        </div>
                        <div class="row g-4">
                            <?php renderOrderCards($pendingOrders, $conn); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- 2️⃣ PREPARING ORDERS SECTION -->
                <?php if ($filterStatus === 'all' || $filterStatus === 'preparing'): ?>
                    <div class="mb-5">
                        <div class="section-header">
                            <i class="fa-solid fa-fire-burner text-info fs-5"></i>
                            <h4 class="section-title">Preparing Orders</h4>
                            <span class="badge bg-info text-white rounded-pill px-2.5 ms-2"><?php echo count($preparingOrders); ?></span>
                        </div>
                        <div class="row g-4">
                            <?php renderOrderCards($preparingOrders, $conn); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- 3️⃣ COMPLETED ORDERS SECTION -->
                <?php if ($filterStatus === 'all' || $filterStatus === 'completed'): ?>
                    <div class="mb-5">
                        <div class="section-header">
                            <i class="fa-solid fa-circle-check text-success fs-5"></i>
                            <h4 class="section-title">Completed Orders</h4>
                            <span class="badge bg-success text-white rounded-pill px-2.5 ms-2"><?php echo count($completedOrders); ?></span>
                            <small class="text-muted ms-auto fs-7"><i class="bi bi-clock-history me-1"></i> Auto-archived after 24h to History</small>
                        </div>
                        <div class="row g-4">
                            <?php renderOrderCards($completedOrders, $conn); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- 4️⃣ CANCELLED ORDERS SECTION -->
                <?php if ($filterStatus === 'all' || $filterStatus === 'cancelled'): ?>
                    <div class="mb-2">
                        <div class="section-header">
                            <i class="fa-solid fa-circle-xmark text-danger fs-5"></i>
                            <h4 class="section-title">Cancelled Orders</h4>
                            <span class="badge bg-danger text-white rounded-pill px-2.5 ms-2"><?php echo count($cancelledOrders); ?></span>
                        </div>
                        <div class="row g-4">
                            <?php renderOrderCards($cancelledOrders, $conn); ?>
                        </div>
                    </div>
                <?php endif; ?>

            </div>

        </main>
    </div>
</div>

<script>
  function toggleStatusDropdown(e, listId) {
    e.stopPropagation();
    document.querySelectorAll('[id^="statusList_"]').forEach(el => {
      if(el.id !== listId) el.style.display = 'none';
    });
    const list = document.getElementById(listId);
    if(list) {
        list.style.display = list.style.display === 'block' ? 'none' : 'block';
    }
  }

  function selectStatus(orderId, val, text) {
    const valInput = document.getElementById('statusVal_' + orderId);
    const textSpan = document.getElementById('statusText_' + orderId);
    const listElem = document.getElementById('statusList_' + orderId);
    
    if(valInput) valInput.value = val;
    if(textSpan) textSpan.innerText = text;
    if(listElem) listElem.style.display = 'none';
  }

  window.addEventListener('click', function() {
    document.querySelectorAll('[id^="statusList_"]').forEach(el => {
      el.style.display = 'none';
    });
  });
</script>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>