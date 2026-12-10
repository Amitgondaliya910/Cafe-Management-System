<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Require database
require_once '../includes/db.php';

// 🟢 Check if customer is logged in (સપોર્ટેડ સેશન કી સાથે)
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 🔌 ૧. ડેટાબેઝમાંથી લોગિન થયેલા કસ્ટમરની પ્રોફાઈલ વિગતો લાવો
$customer_name = "Customer";
$profile_incomplete = false;

$stmt = mysqli_prepare($conn, "SELECT first_name, last_name, mobile, gender, date_of_birth, address, city, state, pincode FROM users WHERE id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $db_fname, $db_lname, $db_mobile, $db_gender, $db_dob, $db_address, $db_city, $db_state, $db_pincode);
    if (mysqli_stmt_fetch($stmt)) {
        $customer_name = trim($db_fname . ' ' . $db_lname);
        if (empty($db_mobile) || empty($db_address) || empty($db_city) || empty($db_state) || empty($db_pincode) || empty($db_gender) || empty($db_dob)) {
            $profile_incomplete = true;
        }
    }
    mysqli_stmt_close($stmt);
}

// 📊 ૨. ડેટાબેઝમાંથી સ્ટેટિસ્ટિક્સ (Stats) ગણો
$total_orders = 0;
$total_spent = 0;
$stmtSpent = mysqli_prepare($conn, "SELECT COUNT(id), IFNULL(SUM(total_amount), 0) FROM orders WHERE user_id = ?");
if ($stmtSpent) {
    mysqli_stmt_bind_param($stmtSpent, "i", $user_id);
    mysqli_stmt_execute($stmtSpent);
    mysqli_stmt_bind_result($stmtSpent, $total_orders, $total_spent);
    mysqli_stmt_fetch($stmtSpent);
    mysqli_stmt_close($stmtSpent);
}

// Active Orders
$active_orders = 0;
$stmtActive = mysqli_prepare($conn, "SELECT COUNT(id) FROM orders WHERE user_id = ? AND order_status IN ('Pending', 'Accepted', 'Preparing', 'Ready')");
if ($stmtActive) {
    mysqli_stmt_bind_param($stmtActive, "i", $user_id);
    mysqli_stmt_execute($stmtActive);
    mysqli_stmt_bind_result($stmtActive, $active_orders);
    mysqli_stmt_fetch($stmtActive);
    mysqli_stmt_close($stmtActive);
}

// 📝 ૩. ડેટાબેઝમાંથી તાજેતરના ઓર્ડર્સ લાવો
$recent_orders = [];
$stmtOrders = mysqli_prepare($conn, "SELECT id as order_number, total_amount, order_status, created_at as order_date FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT 5");
if ($stmtOrders) {
    mysqli_stmt_bind_param($stmtOrders, "i", $user_id);
    mysqli_stmt_execute($stmtOrders);
    $res = mysqli_stmt_get_result($stmtOrders);
    while ($row = mysqli_fetch_assoc($res)) {
        $recent_orders[] = $row;
    }
    mysqli_stmt_close($stmtOrders);
}

// ☕ ૪. ડેટાબેઝમાંથી Recommended Menu Items લાવો
$recommended_items = [];
$recQuery = "SELECT * FROM menu_items WHERE availability = 'available' ORDER BY id DESC LIMIT 3";
$recRes = mysqli_query($conn, $recQuery);
if ($recRes && mysqli_num_rows($recRes) > 0) {
    while ($r = mysqli_fetch_assoc($recRes)) {
        $recommended_items[] = $r;
    }
}

// 🔌 ડેટાબેઝમાંથી profile_photo સાથે વિગતો લાવો
$db_photo = '';
$stmtUser = mysqli_prepare($conn, "SELECT first_name, last_name, profile_photo FROM users WHERE id = ?");
if ($stmtUser) {
    mysqli_stmt_bind_param($stmtUser, "i", $user_id);
    mysqli_stmt_execute($stmtUser);
    mysqli_stmt_bind_result($stmtUser, $db_fname, $db_lname, $db_photo);
    mysqli_stmt_fetch($stmtUser);
    mysqli_stmt_close($stmtUser);
}

$full_name = trim(($db_fname ?? 'Customer') . ' ' . ($db_lname ?? ''));
$initials = strtoupper(substr($db_fname ?? 'C', 0, 1) . substr($db_lname ?? 'U', 0, 1));

// 🔍 ઈમેજ પાથ
$display_photo_url = '';
if (!empty($db_photo)) {
    if (file_exists('../' . $db_photo)) {
        $display_photo_url = '../' . $db_photo;
    } elseif (file_exists($db_photo)) {
        $display_photo_url = $db_photo;
    }
}

$base_dir = isset($base_dir) ? $base_dir : '../';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - Cafe Premium</title>
    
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

        /* Recent Orders Status Badges */
        .order-status-badge {
            display: inline-block;
            border-radius: 50rem;
            padding: 0.42rem 0.9rem;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.2px;
            line-height: 1.2;
        }
        .status-badge-pending {
            background-color: #FEF3C7;
            color: #B45309;
            border: 1px solid #FDE68A;
        }
        .status-badge-accepted {
            background-color: #EDE9FE;
            color: #6D28D9;
            border: 1px solid #DDD6FE;
        }
        .status-badge-preparing {
            background-color: #E0F2FE;
            color: #0369A1;
            border: 1px solid #BAE6FD;
        }
        .status-badge-ready {
            background-color: #CCFBF1;
            color: #0F766E;
            border: 1px solid #99F6E4;
        }
        .status-badge-completed {
            background-color: #D1FAE5;
            color: #15803D;
            border: 1px solid #A7F3D0;
        }
        .status-badge-cancelled {
            background-color: #FEE2E2;
            color: #DC2626;
            border: 1px solid #FECACA;
        }
        .status-badge-default {
            background-color: #F1F5F9;
            color: #475569;
            border: 1px solid #E2E8F0;
        }
    </style>
</head>
<body>
    <?php include 'customer_navbar.php'; ?>

<div class="dashboard-page" style="padding-top: 100px;">
    <div class="container">

        <!-- Profile Success Alert Container -->
        <div id="alert-wrapper">
            <?php if (isset($_SESSION['profile_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mt-4 mb-1" role="alert" id="successAlert" style="background-color: #f0f9f0; border: 1px solid #c3e6cb; color: #155724; border-radius: 12px; transition: all 0.5s ease;">
                <i class="fa-solid fa-circle-check fs-4 me-3"></i>
                <div>
                    <strong>Success!</strong> <?php echo $_SESSION['profile_success']; ?>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['profile_success']); ?>
            <?php elseif ($profile_incomplete): ?>
            <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center mt-4 mb-1" role="alert" style="background-color: #fff8e6; border: 1px solid #ffd8a8; color: #b05c00; border-radius: 12px;">
                <i class="fa-solid fa-circle-exclamation fs-4 me-3"></i>
                <div>
                    <strong>Your profile is incomplete!</strong> Please complete your profile to enjoy a seamless ordering experience.
                </div>
                <a href="profile.php" class="btn btn-sm ms-auto fw-bold" style="background-color: #b05c00; color: white; border-radius: 6px; padding: 0.4rem 1rem;">Complete Profile</a>
                <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>
        </div>

        <!-- ===== Welcome Banner ===== -->
        <div class="welcome-banner mb-5 mt-4">
            <div class="welcome-content position-relative z-1">
                <div class="dash-badge-pill">Premium Member</div>
                <h1>Welcome back, <?php echo htmlspecialchars($db_fname ?? 'Alex'); ?>!</h1>
                <p>Great to see you again. Your favourite table is ready — what would you like today?</p>
                <a href="customer_menu.php" class="btn-welcome-menu">
                    Browse Menu <i class="fa-solid fa-arrow-right fa-sm"></i>
                </a>
            </div>
        </div>

        <!-- ===== Stats Row ===== -->
        <div class="mb-3">
            <span class="dash-section-label fw-bold text-uppercase text-muted" style="letter-spacing:1px; font-size:0.85rem;">Your Activity</span>
        </div>
        <div class="row g-3 mb-5">
            <div class="col-6 col-lg-4">
                <div class="stat-card p-3 rounded-4 bg-white shadow-sm border">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon-circle p-3 rounded-circle bg-light text-warning"><i class="fa-solid fa-bag-shopping fs-4"></i></div>
                        <div>
                            <p class="stat-label text-muted mb-0 small fw-semibold">Total Orders</p>
                            <p class="stat-value fs-4 fw-bold mb-0" style="color:#2D2A26;"><?php echo $total_orders; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="stat-card p-3 rounded-4 bg-white shadow-sm border">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon-circle p-3 rounded-circle bg-light text-primary"><i class="fa-regular fa-clock fs-4"></i></div>
                        <div>
                            <p class="stat-label text-muted mb-0 small fw-semibold">Active Orders</p>
                            <p class="stat-value fs-4 fw-bold mb-0" style="color:#2D2A26;"><?php echo $active_orders; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="stat-card p-3 rounded-4 bg-white shadow-sm border">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon-circle p-3 rounded-circle bg-light text-success"><i class="fa-solid fa-wallet fs-4"></i></div>
                        <div>
                            <p class="stat-label text-muted mb-0 small fw-semibold">Total Spent</p>
                            <p class="stat-value fs-4 fw-bold mb-0" style="color:#2D2A26;">₹<?php echo number_format($total_spent, 2); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== Main Content Row ===== -->
        <div class="row g-4">
            <!-- LEFT COLUMN: Recent Orders -->
            <div class="col-lg-7 d-flex flex-column gap-4">
                <div class="dash-card p-4 rounded-4 bg-white shadow-sm border">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <span class="dash-section-label text-muted small fw-bold text-uppercase">History</span>
                            <h4 class="dash-section-title mb-0 fw-bold" style="color:#2D2A26;">Recent Orders</h4>
                        </div>
                        <a href="my_orders.php" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-semibold">View All <i class="fa-solid fa-arrow-right fa-xs ms-1"></i></a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr class="text-muted small">
                                    <th>Order #</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recent_orders)): ?>
                                    <?php foreach ($recent_orders as $ord): ?>
                                        <tr>
                                            <td class="fw-bold text-dark">#<?php echo htmlspecialchars($ord['order_number']); ?></td>
                                            <td class="text-muted small"><?php echo date('M d, Y', strtotime($ord['order_date'])); ?></td>
                                            <td class="fw-bold" style="color:#2D2A26;">₹<?php echo number_format($ord['total_amount'], 2); ?></td>
                                            <td>
                                                <?php 
                                                    $st = trim($ord['order_status'] ?? 'Pending');
                                                    $stLower = strtolower($st);
                                                    $displayStatus = ucwords(str_replace('_', ' ', $st));

                                                    if ($stLower === 'pending') {
                                                        $badgeClass = 'status-badge-pending';
                                                    } elseif ($stLower === 'accepted') {
                                                        $badgeClass = 'status-badge-accepted';
                                                    } elseif ($stLower === 'preparing') {
                                                        $badgeClass = 'status-badge-preparing';
                                                    } elseif ($stLower === 'ready') {
                                                        $badgeClass = 'status-badge-ready';
                                                    } elseif (in_array($stLower, ['completed', 'served', 'paid'], true)) {
                                                        $badgeClass = 'status-badge-completed';
                                                    } elseif ($stLower === 'cancelled' || $stLower === 'cancelled_by_staff' || strpos($stLower, 'cancel') !== false) {
                                                        $badgeClass = 'status-badge-cancelled';
                                                        if ($stLower === 'cancelled_by_staff') {
                                                            $displayStatus = 'Cancelled (by Staff)';
                                                        }
                                                    } else {
                                                        $badgeClass = 'status-badge-default';
                                                    }
                                                ?>
                                                <span class="order-status-badge <?php echo $badgeClass; ?>">
                                                    <?php echo htmlspecialchars($displayStatus); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            Explore our delicious menu and place your first order today. 🍕☕🍔🍰
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="dash-card p-4 rounded-4 bg-white shadow-sm border">
                    <div class="mb-3">
                        <span class="dash-section-label text-muted small fw-bold text-uppercase">Shortcuts</span>
                        <h4 class="dash-section-title mb-0 fw-bold" style="color:#2D2A26;">Quick Actions</h4>
                    </div>
                    <div class="row g-2">
                        <div class="col-6 col-md-4">
                            <a href="customer_menu.php" class="btn btn-light w-100 py-3 rounded-3 text-center border fw-bold text-dark d-block">
                                <i class="fa-solid fa-book-open d-block fs-4 mb-2 text-warning"></i> Browse Menu
                            </a>
                        </div>
                        <div class="col-6 col-md-4">
                            <a href="my_orders.php" class="btn btn-light w-100 py-3 rounded-3 text-center border fw-bold text-dark d-block">
                                <i class="fa-solid fa-receipt d-block fs-4 mb-2 text-primary"></i> My Orders
                            </a>
                        </div>
                        <div class="col-12 col-md-4">
                            <a href="profile.php" class="btn btn-light w-100 py-3 rounded-3 text-center border fw-bold text-dark d-block">
                                <i class="fa-regular fa-user d-block fs-4 mb-2 text-success"></i> Edit Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Recommended Items -->
            <div class="col-lg-5 d-flex flex-column gap-4">
                <div class="dash-card p-4 rounded-4 bg-white shadow-sm border">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <span class="dash-section-label text-muted small fw-bold text-uppercase">Picks For You</span>
                            <h4 class="dash-section-title mb-0 fw-bold" style="color:#2D2A26;">Recommended</h4>
                        </div>
                        <a href="customer_menu.php" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-semibold">View Menu <i class="fa-solid fa-arrow-right fa-xs ms-1"></i></a>
                    </div>
                    
                    <div class="row g-3">
                        <?php if(!empty($recommended_items)): ?>
                            <?php foreach($recommended_items as $rec): ?>
                                <div class="col-4">
                                    <a href="customer_menu.php?highlight=<?php echo urlencode($rec['title']); ?>" class="text-decoration-none d-block text-center p-2 rounded-3 border rec-card-item">
                                        <?php 
                                            $imgName = trim($rec['image_url'] ?? '');
                                            if (!empty($imgName) && file_exists('../uploads/' . $imgName)) {
                                                $recImg = '../uploads/' . $imgName;
                                            } elseif (!empty($imgName) && (strpos($imgName, 'http') === 0 || file_exists('../' . $imgName))) {
                                                $recImg = $imgName;
                                            } else {
                                                $recImg = 'https://placehold.co/600x400/5c3e35/ffffff?text=' . urlencode($rec['title']);
                                            }
                                        ?>
                                        <div class="rec-img-wrapper mb-2">
                                            <img src="<?php echo htmlspecialchars($recImg); ?>" alt="<?php echo htmlspecialchars($rec['title']); ?>" class="img-fluid rounded-3" style="height:70px; object-fit:cover; width:100%;">
                                        </div>
                                        <h6 class="fw-bold mb-1 text-truncate" style="font-size:0.8rem; color:#2D2A26;"><?php echo htmlspecialchars($rec['title']); ?></h6>
                                        <p class="text-warning-emphasis fw-bold mb-0 small">₹<?php echo number_format($rec['price'], 0); ?></p>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">No recommendations available right now.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<!-- Success Alert Auto-Hide JS -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Success Alert Auto-Hide after 3 Seconds (3000ms)
    const successAlert = document.getElementById('successAlert');
    if (successAlert) {
        setTimeout(function() {
            successAlert.style.opacity = '0'; 
            setTimeout(function() {
                successAlert.remove();
            }, 500);
        }, 3000);
    }
});
</script>

</body>
</html>