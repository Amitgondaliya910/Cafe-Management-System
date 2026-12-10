<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$base_dir = isset($base_dir) ? $base_dir : '../';

// 🗑️ Handle Hide/Clear Order Request via AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'hide_order') {
    header('Content-Type: application/json');
    $orderId = intval($_POST['order_id'] ?? 0);

    if ($orderId > 0) {
        $update = mysqli_query($conn, "UPDATE orders SET hidden_by_user = 1 WHERE id = $orderId AND user_id = $user_id");
        if ($update) {
            echo json_encode(['status' => 'success', 'message' => 'Order cleared successfully!']);
            exit;
        }
    }
    echo json_encode(['status' => 'error', 'message' => 'Failed to clear order!']);
    exit;
}

// 🔌 ૧. ડેટાબેઝમાંથી કસ્ટમરનું નામ અને પ્રોફાઇલ ફોટો ખેંચો
$first_name = $_SESSION['first_name'] ?? 'Customer';
$db_photo = '';
$stmtUser = mysqli_prepare($conn, "SELECT first_name, last_name, profile_photo FROM users WHERE id = ?");
if ($stmtUser) {
    mysqli_stmt_bind_param($stmtUser, "i", $user_id);
    mysqli_stmt_execute($stmtUser);
    mysqli_stmt_bind_result($stmtUser, $db_fname, $db_lname, $db_photo);
    if (mysqli_stmt_fetch($stmtUser)) {
        $first_name = $db_fname;
    }
    mysqli_stmt_close($stmtUser);
}

$full_name = trim(($db_fname ?? 'Customer') . ' ' . ($db_lname ?? ''));
$initials = strtoupper(substr($db_fname ?? 'C', 0, 1) . substr($db_lname ?? 'U', 0, 1));

// 🔍 ઈમેજ પાથ ચકાસણી
$display_photo_url = '';
if (!empty($db_photo)) {
    if (file_exists('../' . $db_photo)) {
        $display_photo_url = '../' . $db_photo;
    } elseif (file_exists($db_photo)) {
        $display_photo_url = $db_photo;
    }
}

// 📊 ૨. ડેટાબેઝમાંથી સ્ટેટસ વાઈઝ સાચા ઓર્ડર ગણો (ફક્ત જે હાઈડ નથી કર્યા તે જ)
$counts = ['All' => 0, 'Preparing' => 0, 'Completed' => 0, 'Served' => 0, 'Cancelled' => 0];
$stmtCnt = mysqli_prepare($conn, "SELECT order_status, COUNT(id) FROM orders WHERE user_id = ? AND hidden_by_user = 0 GROUP BY order_status");
if ($stmtCnt) {
    mysqli_stmt_bind_param($stmtCnt, "i", $user_id);
    mysqli_stmt_execute($stmtCnt);
    $resCnt = mysqli_stmt_get_result($stmtCnt);
    while ($row = mysqli_fetch_assoc($resCnt)) {
        $st = $row['order_status'];
        $cnt = (int)$row['COUNT(id)'];
        $counts['All'] += $cnt;
        if ($st === 'Cancelled_By_Staff') {
            $counts['Cancelled'] += $cnt;
        } elseif ($st === 'Completed') {
            $counts['Completed'] += $cnt;
            $counts['Served'] += $cnt;
        } elseif ($st === 'Ready' || $st === 'Served') {
            $counts['Served'] += $cnt;
        } elseif (isset($counts[$st])) {
            $counts[$st] = $cnt;
        }
    }
    mysqli_stmt_close($stmtCnt);
}

// 🛍️ ૩. ડેટાબેઝમાંથી ઓર્ડર્સ ફેચ કરો (ફક્ત hidden_by_user = 0 વાળા જ)
$my_orders = [];
$query = "SELECT o.*, 
          GROUP_CONCAT(CONCAT(m.title, ' (x', oi.quantity, ')') SEPARATOR ', ') as items_summary
          FROM orders o
          LEFT JOIN order_items oi ON o.id = oi.order_id
          LEFT JOIN menu_items m ON oi.menu_item_id = m.id
          WHERE o.user_id = ? AND o.hidden_by_user = 0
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Cafe Premium</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $base_dir; ?>assets/css/style.css">
    <link rel="stylesheet" href="customer.css?v=2.1">

    <style>
        :root {
            --primary: #D4A373;
            --primary-hover: #c49a6c;
            --bg-body: #f5f0e6;
            --text-dark: #1a1815;
            --text-gray: #6c757d;
            --card-bg: rgba(255, 255, 255, 0.85);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-dark);
        }
    </style>    
</head>
<body>

    <?php include 'customer_navbar.php'; ?>

    <!-- Main Content Layout -->
    <main class="container dashboard-page py-4 pb-5">
        
        <!-- Toast Notification Container -->
        <div id="toast-container" class="position-fixed bottom-0 end-0 p-3" style="z-index: 1055;"></div>

        <div class="orders-page-header">
            <h1 class="orders-page-title"><i class="fa-solid fa-bag-shopping me-3" style="color: var(--primary);"></i>My Orders</h1>
        </div>

        <div class="row g-4">
            
            <!-- 🎯 SIDEBAR WIDGET -->
            <div class="col-12 col-lg-3">
                <div class="orders-sidebar-widget">
                    
                    <!-- Search Orders -->
                    <h5 class="sidebar-heading">Search Orders</h5>
                    <div class="sidebar-search-box mb-4">
                        <i class="fa-solid fa-magnifying-glass search-icon"></i>
                        <input type="text" id="orderSearchInput" class="form-control sidebar-input" placeholder="Search by item...">
                    </div>
                    
                    <!-- Filter by Status -->
                    <h5 class="sidebar-heading">Filter by Status</h5>
                    <div class="orders-filter-nav mb-4">
                        <button class="filter-pill active" data-filter="All">
                            <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-layer-group"></i> All</span>
                            <span class="filter-badge" id="badge-all"><?php echo $counts['All']; ?></span>
                        </button>
                        <button class="filter-pill" data-filter="Preparing">
                            <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-fire-burner"></i> Preparing</span>
                            <span class="filter-badge" id="badge-preparing"><?php echo $counts['Preparing']; ?></span>
                        </button>
                        <button class="filter-pill" data-filter="Completed">
                            <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-check"></i> Completed</span>
                            <span class="filter-badge" id="badge-completed"><?php echo $counts['Completed']; ?></span>
                        </button>
                        <button class="filter-pill" data-filter="Served">
                            <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-bell-concierge"></i> Served</span>
                            <span class="filter-badge" id="badge-served"><?php echo $counts['Served']; ?></span>
                        </button>
                        <button class="filter-pill" data-filter="Cancelled">
                            <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-ban"></i> Cancelled</span>
                            <span class="filter-badge" id="badge-cancelled"><?php echo $counts['Cancelled']; ?></span>
                        </button>
                    </div>

                    <!-- Time Period -->
                    <h5 class="sidebar-heading">Time Period</h5>
                    <div class="orders-filter-nav mb-4">
                        <button class="filter-pill active">
                            <span class="d-flex align-items-center gap-2"><i class="fa-regular fa-calendar"></i> Last 30 Days</span>
                        </button>
                        <button class="filter-pill">
                            <span class="d-flex align-items-center gap-2"><i class="fa-regular fa-calendar-days"></i> Last 6 Months</span>
                        </button>
                    </div>

                    <!-- Sort By -->
                    <h5 class="sidebar-heading">Sort By</h5>
                    <div class="dropdown custom-sort-dropdown">
                        <button class="btn sidebar-select-btn w-100 d-flex align-items-center justify-content-between" type="button" id="sortByDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span id="selectedSort">Newest</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <ul class="dropdown-menu custom-sort-menu w-100 shadow-sm border-0 mt-2" aria-labelledby="sortByDropdown">
                            <li><a class="dropdown-item custom-sort-item active" href="#" onclick="selectSortOption(this, 'Newest')">Newest</a></li>
                            <li><a class="dropdown-item custom-sort-item" href="#" onclick="selectSortOption(this, 'Oldest')">Oldest</a></li>
                            <li><a class="dropdown-item custom-sort-item" href="#" onclick="selectSortOption(this, 'Highest Price')">Highest Price</a></li>
                            <li><a class="dropdown-item custom-sort-item" href="#" onclick="selectSortOption(this, 'Lowest Price')">Lowest Price</a></li>
                        </ul>
                    </div>

                </div>
            </div>

            <!-- 🎯 DYNAMIC ORDERS FEED CONTAINER -->
            <div class="col-12 col-lg-9" id="orders-feed-container">
                
                <?php if (!empty($my_orders)): ?>
                    <?php foreach ($my_orders as $ord): ?>
                        <?php 
                            $status = $ord['order_status'];
                            $isCancelled = ($status === 'Cancelled' || $status === 'Cancelled_By_Staff');
                            $itemsText = !empty($ord['items_summary']) ? $ord['items_summary'] : 'Cafe Delicious Item';
                            
                            $canCancel = ($status === 'Pending' || $status === 'Preparing');
                        ?>

                        <div class="premium-order-card <?php echo $isCancelled ? 'cancelled' : ''; ?>" 
                             data-status="<?php echo ($status === 'Cancelled_By_Staff') ? 'Cancelled' : (($status === 'Ready' || $status === 'Served') ? 'Served' : $status); ?>" 
                             data-served="<?php echo in_array($status, ['Completed', 'Served', 'Ready']) ? '1' : '0'; ?>"
                             data-search="<?php echo strtolower($ord['id'] . ' ' . $itemsText . ' ' . $status); ?>">
                            
                            <!-- Header -->
                            <div class="poc-header">
                                <div>
                                    <h3 class="poc-id">Order #<?php echo htmlspecialchars($ord['id']); ?></h3>
                                    <div class="poc-date">
                                        <i class="fa-regular fa-calendar me-1"></i> 
                                        <?php echo date('d M Y, H:i', strtotime($ord['created_at'])); ?> 
                                        
                                        <?php if(!$isCancelled): ?>
                                            <span class="ms-3 live-pulse">
                                                <span class="pulse-dot"></span> <span class="order-status-text"><?php echo htmlspecialchars($status); ?></span>
                                            </span>
                                        <?php elseif($status === 'Cancelled_By_Staff'): ?>
                                            <span class="ms-3 text-danger fw-bold"><i class="fa-solid fa-circle-xmark"></i> Cancelled (by Staff)</span>
                                        <?php else: ?>
                                            <span class="ms-3 text-danger fw-bold"><i class="fa-solid fa-circle-xmark"></i> Cancelled</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="poc-amount-container text-end">
                                        <div class="poc-amount" style="<?php echo $isCancelled ? 'text-decoration: line-through; opacity:0.6;' : ''; ?>">
                                            ₹<?php echo number_format($ord['total_amount'], 2); ?>
                                        </div>
                                        <div class="poc-amount-label">Total Amount</div>
                                    </div>
                                    <!-- 🗑️ Dustbin Icon Button -->
                                    <button onclick="openHideModal(<?php echo $ord['id']; ?>)" class="btn btn-outline-danger btn-sm rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" title="Clear from history">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Tracker Bar -->
                            <div class="poc-tracker">
                                <div class="tracker-line">
                                    <?php 
                                        $width = '25%';
                                        if ($status == 'Preparing') $width = '50%';
                                        if ($status == 'Ready') $width = '75%';
                                        if ($status == 'Completed' || $status == 'Served') $width = '100%';
                                        if ($isCancelled) $width = '0%';
                                    ?>
                                    <div class="tracker-line-fill" style="width: <?php echo $width; ?>; <?php echo $isCancelled ? 'background:#e74c3c;' : ''; ?>"></div>
                                </div>
                                
                                <div class="tracker-step completed">
                                    <div class="step-icon-wrap"><i class="fa-solid fa-receipt"></i></div>
                                    <div class="step-label">Ordered</div>
                                </div>
                                
                                <div class="tracker-step <?php echo in_array($status, ['Preparing', 'Ready', 'Completed', 'Served']) ? 'completed' : ($status == 'Pending' ? 'active' : ''); ?>">
                                    <div class="step-icon-wrap"><i class="fa-solid fa-fire-burner"></i></div>
                                    <div class="step-label">Preparing</div>
                                </div>
                                
                                <div class="tracker-step <?php echo in_array($status, ['Ready', 'Completed', 'Served']) ? 'completed' : ($status == 'Preparing' ? 'active' : ''); ?>">
                                    <div class="step-icon-wrap"><i class="fa-solid fa-mug-hot"></i></div>
                                    <div class="step-label">Ready</div>
                                </div>
                                
                                <div class="tracker-step <?php echo ($status == 'Completed' || $status == 'Served') ? 'completed' : ''; ?>">
                                    <div class="step-icon-wrap"><i class="fa-solid fa-bell-concierge"></i></div>
                                    <div class="step-label">Served</div>
                                </div>
                            </div>
                            
                            <!-- Meta Details -->
                            <div class="poc-meta-row">
                                <div class="meta-item"><i class="fa-solid fa-wallet"></i> Payment: <?php echo htmlspecialchars($ord['payment_method']); ?></div>
                                <div class="meta-item">
                                    Type: 
                                    <span class="badge rounded-pill ms-1 bg-light text-dark border">
                                        <?php echo htmlspecialchars($ord['order_type']); ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Items Summary -->
                            <div class="poc-items">
                                <div class="item-summary-text">
                                    <strong>Items:</strong> <?php echo htmlspecialchars($itemsText); ?>
                                </div>
                            </div>
                            
                            <!-- Footer Action -->
                            <div class="poc-footer d-flex gap-2 justify-content-end">
                                <?php if ($canCancel): ?>
                                    <button onclick="openCancelModal(<?php echo $ord['id']; ?>)" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold">
                                        <i class="fa-solid fa-ban me-1"></i> Cancel Order
                                    </button>
                                <?php endif; ?>
                                <a href="customer_menu.php" class="btn-poc btn-poc-solid" style="width:auto;"><i class="fa-solid fa-rotate-right"></i> Reorder</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <!-- Empty State UI -->
                <div id="empty-state-ui" class="text-center py-5" style="<?php echo empty($my_orders) ? 'display: block;' : 'display: none;'; ?>">
                    <div class="mb-4">
                        <i class="fa-solid fa-receipt text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                    </div>
                    <h3 class="fw-bold text-dark" style="font-family: 'Playfair Display', serif;">No Orders Found</h3>
                    <p class="text-muted mb-4">You haven't placed any orders yet.</p>
                    <a href="customer_menu.php" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-dark d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-mug-hot"></i> Browse Menu
                    </a>
                </div>

            </div>
        </div>
    </main>

    <!-- 🌟 Bootstrap Custom Confirmation Modal for Cancel Order -->
    <div class="modal fade" id="cancelConfirmModal" tabindex="-1" aria-labelledby="cancelConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; background: #fff;">
                <div class="modal-body text-center p-4">
                    <div class="mb-3 text-danger" style="font-size: 3rem;">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <h4 class="fw-bold mb-2" style="font-family: 'Playfair Display', serif; color: #4e342e;">Cancel Order?</h4>
                    <p class="text-muted mb-4" id="cancelModalText">Are you sure you want to cancel this order? This action cannot be undone.</p>
                    <input type="hidden" id="modalTargetOrderId" value="">
                    <div class="d-flex justify-content-center gap-3">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold border" data-bs-dismiss="modal">No, Keep It</button>
                        <button type="button" class="btn btn-danger rounded-pill px-4 fw-bold" onclick="confirmCancelOrder()">Yes, Cancel Order</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 🌟 Bootstrap Custom Confirmation Modal for Clear / Hide Order -->
    <div class="modal fade" id="hideConfirmModal" tabindex="-1" aria-labelledby="hideConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; background: #fff;">
                <div class="modal-body text-center p-4">
                    <div class="mb-3 text-warning" style="font-size: 3rem;">
                        <i class="fa-solid fa-trash-can"></i>
                    </div>
                    <h4 class="fw-bold mb-2" style="font-family: 'Playfair Display', serif; color: #4e342e;">Clear from History?</h4>
                    <p class="text-muted mb-4">Are you sure you want to remove this order from your history list?</p>
                    <input type="hidden" id="modalTargetHideId" value="">
                    <div class="d-flex justify-content-center gap-3">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold border" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-warning rounded-pill px-4 fw-bold text-dark" onclick="confirmHideOrder()">Yes, Clear It</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔄 AJAX Auto-Refresh, Cancel Order & Live Filter Script -->
    <script>
    let cancelModalInstance = null;
    let hideModalInstance = null;

    function openCancelModal(orderId) {
        document.getElementById('modalTargetOrderId').value = orderId;
        document.getElementById('cancelModalText').innerText = "Are you sure you want to cancel Order #" + orderId + "? This action cannot be undone.";
        
        const modalElement = document.getElementById('cancelConfirmModal');
        if (modalElement) {
            cancelModalInstance = new bootstrap.Modal(modalElement);
            cancelModalInstance.show();
        }
    }

    function confirmCancelOrder() {
        const orderId = document.getElementById('modalTargetOrderId').value;
        if (!orderId) return;

        if (cancelModalInstance) {
            cancelModalInstance.hide();
        }

        fetch('cancel_order.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'order_id=' + orderId
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                showBootstrapToast("Order #" + orderId + " cancelled successfully!", "success");
                setTimeout(() => {
                    location.reload();
                }, 1200);
            } else {
                showBootstrapToast(data.message || "Failed to cancel order.", "danger");
            }
        })
        .catch(err => {
            console.error('Error:', err);
            showBootstrapToast("An error occurred while cancelling the order.", "danger");
        });
    }

    function openHideModal(orderId) {
        document.getElementById('modalTargetHideId').value = orderId;
        const modalElement = document.getElementById('hideConfirmModal');
        if (modalElement) {
            hideModalInstance = new bootstrap.Modal(modalElement);
            hideModalInstance.show();
        }
    }

    function confirmHideOrder() {
        const orderId = document.getElementById('modalTargetHideId').value;
        if (!orderId) return;

        if (hideModalInstance) {
            hideModalInstance.hide();
        }

        fetch('my_orders.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=hide_order&order_id=' + orderId
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                showBootstrapToast("Order cleared successfully!", "success");
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showBootstrapToast(data.message || "Failed to clear order.", "danger");
            }
        })
        .catch(err => {
            console.error('Error:', err);
            showBootstrapToast("An error occurred.", "danger");
        });
    }

    function showBootstrapToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toastId = 'toast-' + Date.now();
        const bgClass = type === 'success' ? 'bg-success text-white' : 'bg-danger text-white';
        
        const toastHtml = `
            <div id="${toastId}" class="toast align-items-center ${bgClass} border-0 shadow-lg rounded-4 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body fw-semibold px-4 py-3">
                        <i class="fa-solid ${type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'} me-2"></i> ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', toastHtml);
        const toastElement = document.getElementById(toastId);
        const bsToast = new bootstrap.Toast(toastElement, { delay: 3000 });
        bsToast.show();

        toastElement.addEventListener('hidden.bs.toast', () => {
            toastElement.remove();
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('orderSearchInput');
        const filterPills = document.querySelectorAll('.filter-pill');
        let currentFilter = 'All';

        window.filterOrders = function() {
            const searchTerm = searchInput ? searchInput.value.toLowerCase().trim() : '';
            const orderCards = document.querySelectorAll('.premium-order-card');
            const emptyState = document.getElementById('empty-state-ui');
            let visibleCount = 0;

            orderCards.forEach(card => {
                const cardStatus = card.getAttribute('data-status');
                const isServed = card.getAttribute('data-served') === '1';
                const cardSearchText = card.getAttribute('data-search') || '';

                const matchesFilter = (currentFilter === 'All' || cardStatus === currentFilter || (currentFilter === 'Served' && isServed));
                const matchesSearch = (searchTerm === '' || cardSearchText.includes(searchTerm));

                if (matchesFilter && matchesSearch) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (emptyState) {
                emptyState.style.display = (visibleCount === 0 && orderCards.length === 0) ? 'block' : (visibleCount === 0 ? 'block' : 'none');
            }
        };

        filterPills.forEach(pill => {
            pill.addEventListener('click', (e) => {
                e.preventDefault();
                filterPills.forEach(p => p.classList.remove('active'));
                pill.classList.add('active');
                currentFilter = pill.getAttribute('data-filter') || 'All';
                filterOrders();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', filterOrders);
        }
    });

    function selectSortOption(element, sortType) {
        const selectedSortElem = document.getElementById('selectedSort');
        if(selectedSortElem) {
            selectedSortElem.innerText = sortType;
        }
        document.querySelectorAll('.custom-sort-item').forEach(item => item.classList.remove('active'));
        element.classList.add('active');

        const dropdownElem = document.getElementById('sortByDropdown');
        if(dropdownElem && typeof bootstrap !== 'undefined') {
            const bsDropdown = bootstrap.Dropdown.getInstance(dropdownElem);
            if(bsDropdown) bsDropdown.hide();
        }
    }
    </script>

<?php include '../includes/footer.php'; ?>
</body>
</html>