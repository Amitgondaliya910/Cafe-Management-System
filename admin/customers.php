<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

// 🌟 AJAX રિક્વેસ્ટ: હોમપેજ ફીચર રિવ્યુ ટૉગલ કરવા માટે (Show on Home)
if (isset($_POST['toggle_review_id'])) {
    $r_id = intval($_POST['toggle_review_id']);
    $status = intval($_POST['status']);
    
    $up_q = "UPDATE customer_reviews SET show_on_home = $status WHERE id = $r_id";
    if (mysqli_query($conn, $up_q)) {
        echo "success";
    } else {
        echo "error";
    }
    exit();
}

// જો AJAX રિક્વેસ્ટ ગ્રાહક વિગતો માટે આવી હોય તો માત્ર ડેટા રિટર્ન કરીને એક્ઝિટ થઈ જવું
if (isset($_GET['get_customer_details'])) {
    $uid = intval($_GET['get_customer_details']);
    
    // ૧. ઓર્ડર અને એમાં રહેલી આઇટમ્સની વિગતો ખેંચો
    $ordQuery = "SELECT o.*, 
                 GROUP_CONCAT(CONCAT(m.title, ' (x', oi.quantity, ')') SEPARATOR ', ') as items_summary
                 FROM orders o
                 LEFT JOIN order_items oi ON o.id = oi.order_id
                 LEFT JOIN menu_items m ON oi.menu_item_id = m.id
                 WHERE o.user_id = $uid
                 GROUP BY o.id
                 ORDER BY o.id DESC";
    $ordRes = mysqli_query($conn, $ordQuery);

    // ૨. આ ગ્રાહકે આપેલા રિવ્યુઝ ખેંચો
    $revQuery = "SELECT * FROM customer_reviews WHERE email = (SELECT email FROM users WHERE id = $uid) ORDER BY id DESC";
    $revRes = mysqli_query($conn, $revQuery);
    
    echo '<div class="mb-4">';
    echo '<h6 class="fw-bold text-uppercase text-muted mb-3" style="font-size:0.75rem; letter-spacing:1px;"><i class="bi bi-bag-check-fill me-1"></i> Order History & Purchased Items</h6>';
    
    if ($ordRes && mysqli_num_rows($ordRes) > 0) {
        echo '<div class="d-flex flex-column gap-2">';
        while($ord = mysqli_fetch_assoc($ordRes)) {
            $statusBadge = 'bg-warning text-dark';
            if ($ord['order_status'] == 'Completed') $statusBadge = 'bg-success text-white';
            elseif ($ord['order_status'] == 'Cancelled') $statusBadge = 'bg-danger text-white';
            elseif ($ord['order_status'] == 'Preparing') $statusBadge = 'bg-info text-dark';
            
            echo '<div class="p-3 rounded-3 shadow-sm" style="background-color: var(--bg-card-inner); border: 1px solid var(--border-subtle);">';
            echo '<div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">';
            echo '<div><span class="fw-bold text-dark">Order #'.$ord['id'].'</span><span class="text-muted small ms-2"><i class="bi bi-clock me-1"></i>'.$ord['created_at'].'</span></div>';
            echo '<div class="d-flex align-items-center gap-2">';
            echo '<span class="badge bg-light text-dark border">Payment: '.$ord['payment_method'].'</span>';
            echo '<span class="fw-bold text-success">₹'.number_format($ord['total_amount'], 2).'</span>';
            echo '<span class="badge '.$statusBadge.'">'.$ord['order_status'].'</span>';
            echo '</div>';
            echo '</div>';
            echo '<div class="small text-muted border-top pt-2 mt-1">';
            echo '<strong>Items Purchased:</strong> '.(!empty($ord['items_summary']) ? htmlspecialchars($ord['items_summary']) : 'No items listed');
            echo '</div>';
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<div class="p-3 text-center rounded-3 text-muted" style="background: var(--bg-card-inner);">This customer has not placed any orders yet. ☕</div>';
    }
    echo '</div>';

    // ૩. Customer Reviews Section with Home Display Toggle
    echo '<div>';
    echo '<div class="d-flex justify-content-between align-items-center mb-3">';
    echo '<h6 class="fw-bold text-uppercase text-muted m-0" style="font-size:0.75rem; letter-spacing:1px;"><i class="bi bi-star-fill text-warning me-1"></i> Customer Feedback & Reviews</h6>';
    echo '<span class="text-muted" style="font-size:0.72rem;"><i class="bi bi-info-circle"></i> Toggle switch to display review on Homepage Testimonials</span>';
    echo '</div>';
    
    if ($revRes && mysqli_num_rows($revRes) > 0) {
        echo '<div class="d-flex flex-column gap-2">';
        while($rev = mysqli_fetch_assoc($revRes)) {
            $is_checked = (isset($rev['show_on_home']) && $rev['show_on_home'] == 1) ? 'checked' : '';
            $r_id = $rev['id'];

            echo '<div class="p-3 rounded-3 shadow-sm" style="background-color: var(--bg-card-inner); border: 1px solid var(--border-subtle);">';
            echo '<div class="d-flex justify-content-between align-items-center mb-1">';
            echo '<div class="text-warning small">';
            $rating = intval($rev['rating']);
            for($i=1; $i<=5; $i++) {
                echo $i <= $rating ? '★' : '<span class="text-muted">★</span>';
            }
            echo '</div>';
            
            // 🌟 Admin Feature Toggle Switch
            echo '<div class="form-check form-switch m-0">';
            echo '<input class="form-check-input home-toggle-switch" type="checkbox" role="switch" id="revToggle_'.$r_id.'" data-review-id="'.$r_id.'" '.$is_checked.' style="cursor: pointer;">';
            echo '<label class="form-check-label small fw-semibold text-success ms-1" for="revToggle_'.$r_id.'" style="font-size:0.75rem;">Show on Home</label>';
            echo '</div>';

            echo '</div>';
            if (!empty($rev['tags'])) {
                echo '<span class="badge bg-light text-dark border px-2 py-0.5 mb-1" style="font-size:0.7rem;">'.htmlspecialchars($rev['tags']).'</span>';
            }
            echo '<p class="small text-muted m-0 italic">"'.(!empty($rev['comment']) ? htmlspecialchars($rev['comment']) : 'No comment provided').'"</p>';
            echo '<div class="text-end mt-1"><span class="text-muted" style="font-size:0.7rem;">'.$rev['created_at'].'</span></div>';
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<div class="p-3 text-center rounded-3 text-muted" style="background: var(--bg-card-inner);">No reviews submitted by this customer yet. ⭐</div>';
    }
    echo '</div>';
    exit; 
}

// કુલ ગ્રાહકોની સંખ્યા મેળવવા માટે
$totalCustQuery = "SELECT COUNT(*) as total FROM users WHERE role = 'customer'";
$totalCustRes = mysqli_query($conn, $totalCustQuery);
$totalCustomers = 0;
if ($totalCustRes && $row = mysqli_fetch_assoc($totalCustRes)) {
    $totalCustomers = $row['total'];
}

// ગ્રાહકોનું લિસ્ટ અને એમના ઓર્ડરની વિગતો મેળવવા માટેની ક્વેરી
$customersQuery = "
    SELECT u.id, u.first_name, u.last_name, u.email, u.profile_photo, u.created_at,
           COUNT(o.id) as total_orders, 
           COALESCE(SUM(o.total_amount), 0) as total_spent 
    FROM users u 
    LEFT JOIN orders o ON u.id = o.user_id 
    WHERE u.role = 'customer' 
    GROUP BY u.id 
    ORDER BY u.id DESC
";
$customersRes = mysqli_query($conn, $customersQuery);
$customersList = [];
if ($customersRes && mysqli_num_rows($customersRes) > 0) {
    while ($c = mysqli_fetch_assoc($customersRes)) {
        $customersList[] = $c;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers Management - Cafe Admin</title>
    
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

    <style>
        :root {
          --bg-canvas: #F4EFEA;
          --bg-card: #FAF6F0;
          --bg-card-alt: #EFE7DD;
          --bg-card-inner: #F7F2EC;
          --accent-brown: #2C221E;
          --accent-muted: #8C827A;
          --accent-gold: #C5A059;
          --shadow-soft: 0 10px 30px rgba(70, 50, 35, 0.04), 0 2px 8px rgba(70, 50, 35, 0.03);
          --border-subtle: rgba(185, 170, 155, 0.25);
          --font-serif: 'Playfair Display', Georgia, serif;
          --font-sans: 'Plus Jakarta Sans', system-ui, sans-serif;
        }

        * { box-sizing: border-box; }

        body {
          background-color: var(--bg-canvas);
          color: var(--accent-brown);
          font-family: var(--font-sans);
          font-size: 0.88rem;
          min-height: 100vh;
          margin: 0;
          padding: 1rem 1.5rem 2rem 1.5rem;
        }

        .font-serif { font-family: var(--font-serif); }
        .dashboard-wrapper { max-width: 1440px; margin: 0 auto; }

        /* Header Bar Card */
    .header-bar {
      display: flex; 
      align-items: center; 
      justify-content: space-between; 
      padding: 0;
    }

    .brand-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background-color: var(--bg-card-alt);
      padding: 0.4rem 1rem;
      border-radius: 50px;
      border: 1px solid var(--border-subtle);
    }

    .brand-logo { 
      font-family: var(--font-serif); 
      font-weight: 800; 
      letter-spacing: 0.08em; 
      font-size: 1.1rem; 
      text-transform: uppercase;
      color: var(--accent-brown); 
    }

    .page-title { 
      font-family: var(--font-serif); 
      font-size: 1.55rem; 
      font-weight: 700; 
      margin-left: 1.25rem;
      color: var(--accent-brown);
      letter-spacing: -0.01em;
    }

        /* Dashboard Layout */
        .dashboard-layout { display: flex; gap: 1.25rem; }

        /* Sidebar Navigation */
        .sidebar {
          width: 90px;
          background-color: var(--bg-card);
          border-radius: 30px;
          padding: 1.5rem 0.5rem;
          display: flex;
          flex-direction: column;
          align-items: center;
          justify-content: space-between;
          box-shadow: var(--shadow-soft);
          border: 1px solid var(--border-subtle);
        }

        .nav-list {
          list-style: none;
          padding: 0;
          margin: 0;
          width: 100%;
          display: flex;
          flex-direction: column;
          align-items: center;
          gap: 1.2rem;
        }

        .nav-item-link {
          display: flex;
          flex-direction: column;
          align-items: center;
          justify-content: center;
          text-decoration: none;
          color: var(--accent-muted);
          font-size: 0.72rem;
          font-weight: 500;
          width: 68px;
          height: 64px;
          border-radius: 20px;
          transition: all 0.25s ease;
        }

        .nav-item-link i { font-size: 1.25rem; margin-bottom: 3px; }

        .nav-item-link.active {
          background-color: var(--bg-card-alt);
          color: var(--accent-brown);
          box-shadow: 0 4px 12px rgba(100, 80, 60, 0.08);
        }

        .nav-item-link:hover:not(.active) {
          color: var(--accent-brown);
          background-color: rgba(239, 231, 221, 0.5);
        }

        /* Main Workspace */
        .main-workspace { flex: 1; display: flex; flex-direction: column; gap: 1.25rem; }

        .organic-card {
          background-color: var(--bg-card);
          border-radius: 26px;
          padding: 1.5rem;
          box-shadow: var(--shadow-soft);
          border: 1px solid var(--border-subtle);
        }

        .organic-card:hover {
            transform: translateY(-2px);
          box-shadow: 0 6px 15px rgba(70, 50, 35, 0.08);
          cursor: pointer;
        }
        
        #headercard:hover {
    transform: none !important;
    box-shadow: var(--shadow-soft) !important;
    cursor: default !important;
    background-color: var(--bg-card) !important;
    }

        /* Customer Table Styling */
        .table-luxury {
          width: 100%;
          border-collapse: separate;
          border-spacing: 0 10px;
        }

        .table-luxury thead th {
          background-color: var(--bg-card-alt);
          color: var(--accent-brown);
          font-weight: 700;
          text-transform: uppercase;
          font-size: 0.75rem;
          letter-spacing: 0.05em;
          padding: 12px 16px;
          border: none;
        }

        .table-luxury tbody tr {
          background-color: var(--bg-card-inner);
          box-shadow: 0 2px 5px rgba(0,0,0,0.01);
          transition: transform 0.2s, background-color 0.2s;
          cursor: pointer;
        }

        .table-luxury tbody tr:hover {
          transform: scale(1.005);
          background-color: #efe8df;
        }

        .table-luxury tbody td {
          padding: 14px 16px;
          vertical-align: middle;
          border-top: 1px solid var(--border-subtle);
          border-bottom: 1px solid var(--border-subtle);
          font-size: 0.88rem;
        }

        .table-luxury tbody td:first-child { border-top-left-radius: 14px; border-bottom-left-radius: 14px; border-left: 1px solid var(--border-subtle); }
        .table-luxury tbody td:last-child { border-top-right-radius: 14px; border-bottom-right-radius: 14px; border-right: 1px solid var(--border-subtle); }

        .customer-avatar {
          width: 40px;
          height: 40px;
          border-radius: 50%;
          object-fit: cover;
          border: 2px solid var(--bg-card-alt);
        }

        .customer-initials {
          width: 40px;
          height: 40px;
          border-radius: 50%;
          background-color: var(--accent-brown);
          color: #FAF6F0;
          display: flex;
          align-items: center;
          justify-content: center;
          font-weight: 700;
          font-size: 0.9rem;
        }

        .search-box {
          background-color: #EFE8DF;
          border: 1px solid var(--border-subtle);
          border-radius: 20px;
          padding: 0.5rem 1rem;
          display: flex;
          align-items: center;
          width: 300px;
        }

        .search-box input {
          border: none;
          background: transparent;
          outline: none;
          width: 100%;
          font-size: 0.85rem;
          color: var(--accent-brown);
          margin-left: 0.5rem;
        }
    </style>
  <link rel="stylesheet" href="admin_layout.css?v=2.0">
</head>
<body>

<div class="dashboard-wrapper">
  <?php $admin_page_title = 'Customers Management'; include 'admin_header.php'; ?>

    <!-- Dashboard Body -->
    <div class="dashboard-layout">
        <?php include 'admin_sidebar.php'; ?>

        <!-- Main Workspace -->
        <main class="main-workspace">

            <!-- Metric Top Card -->
            <div class="row g-3 mb-2">
                <div class="col-md-4">
                    <div class="organic-card d-flex align-items-center justify-content-between p-3">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase">Total Registered Customers</div>
                            <div class="fs-3 fw-bold mt-1" style="color: var(--accent-brown);"><?php echo $totalCustomers; ?></div>
                        </div>
                        <div class="stat-icon p-3 rounded-4" style="background: #EFE8DF; color: var(--accent-brown); font-size: 1.5rem;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customers Table Card -->
            <div class="organic-card">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <h3 class="font-serif fw-bold m-0 fs-5">All Cafe Customers <small class="text-muted fs-7">(Click any customer to view details & reviews)</small></h3>
                    <div class="search-box">
                        <i class="bi bi-search text-muted"></i>
                        <input type="text" id="customerSearch" placeholder="Search customer name or email...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-luxury align-middle mb-0" id="customerTable">
                        <thead>
                            <tr>
                                <th>Customer Name</th>
                                <th>Email Address</th>
                                <th>Total Orders</th>
                                <th>Total Spent</th>
                                <th>Registered Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($customersList)): ?>
                                <?php foreach ($customersList as $cust): ?>
                                    <?php 
                                        $fullName = htmlspecialchars($cust['first_name'] . ' ' . $cust['last_name']);
                                        $email = htmlspecialchars($cust['email']);
                                        $photo = $cust['profile_photo'];
                                        $hasPhoto = !empty($photo) && (file_exists('../' . $photo) || file_exists($photo));
                                        $photoUrl = $hasPhoto ? (file_exists('../' . $photo) ? '../' . $photo : $photo) : '';
                                    ?>
                                    <tr onclick="fetchCustomerDetails(<?php echo $cust['id']; ?>, '<?php echo addslashes($fullName); ?>')" title="Click to view history">
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <?php if ($hasPhoto): ?>
                                                    <img src="<?php echo htmlspecialchars($photoUrl); ?>" alt="Avatar" class="customer-avatar">
                                                <?php else: ?>
                                                    <div class="customer-initials">
                                                        <?php echo strtoupper(substr($cust['first_name'], 0, 1) . substr($cust['last_name'], 0, 1)); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <div class="fw-bold" style="color: var(--accent-brown);"><?php echo $fullName; ?></div>
                                                    <div class="text-muted" style="font-size: 0.75rem;">ID #<?php echo $cust['id']; ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="text-muted"><?php echo $email; ?></span></td>
                                        <td>
                                            <span class="badge bg-secondary rounded-pill px-2.5 py-1" style="font-size: 0.75rem;">
                                                <?php echo $cust['total_orders']; ?> Orders
                                            </span>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-success">₹<?php echo number_format($cust['total_spent'], 2); ?></span>
                                        </td>
                                        <td>
                                            <span class="text-muted small">
                                                <i class="bi bi-calendar3 me-1"></i> <?php echo date('d M Y', strtotime($cust['created_at'])); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        No registered customers found yet! ☕
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</div>

<!-- 📦 Customer Details & Order History Modal -->
<div class="modal fade" id="customerModal" tabindex="-1" aria-labelledby="customerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow-lg" style="background-color: var(--bg-card);">
      <div class="modal-header border-bottom border-secondary-subtle px-4 py-3">
        <h5 class="modal-title font-serif fw-bold" id="customerModalLabel">Customer Details & History</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4" id="modalBodyContent">
        <div class="text-center py-4">
            <div class="spinner-border text-dark" role="status"></div>
            <p class="text-muted mt-2">Loading details...</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- AJAX Script & Live Search -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('customerSearch');
    const tableRows = document.querySelectorAll('#customerTable tbody tr');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            tableRows.forEach(row => {
                const text = row.innerText.toLowerCase();
                if (text.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});

// ગ્રાહક પર ક્લિક કરવાથી માત્ર AJAX દ્વારા મૉડલમાં ડેટા લાવવા માટે
function fetchCustomerDetails(userId, customerName) {
    const modalTitle = document.getElementById('customerModalLabel');
    const modalBody = document.getElementById('modalBodyContent');
    
    modalTitle.innerText = customerName + " - Complete Profile & History";
    modalBody.innerHTML = `<div class="text-center py-4"><div class="spinner-border text-dark" role="status"></div><p class="text-muted mt-2">Loading details...</p></div>`;

    const myModal = new bootstrap.Modal(document.getElementById('customerModal'));
    myModal.show();

    // પોતાની જ ફાઇલને ગેટ રિક્વેસ્ટ મોકલીને ડેટા ફેચ કરવો
    fetch('customers.php?get_customer_details=' + userId)
        .then(response => response.text())
        .then(html => {
            modalBody.innerHTML = html;
            attachToggleListeners(); // Attach event listener to switches after content load
        })
        .catch(error => {
            modalBody.innerHTML = `<p class="text-danger text-center">Failed to load customer details.</p>`;
        });
}

// 🌟 AJAX Toggle Function for Review Home Feature
function attachToggleListeners() {
    document.querySelectorAll('.home-toggle-switch').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const reviewId = this.getAttribute('data-review-id');
            const status = this.checked ? 1 : 0;

            const formData = new URLSearchParams();
            formData.append('toggle_review_id', reviewId);
            formData.append('status', status);

            fetch('customers.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(res => {
                if (res.trim() === 'success') {
                    // Optional: subtle indicator or silent success
                } else {
                    alert('Failed to update status.');
                }
            })
            .catch(err => {
                console.error(err);
            });
        });
    });
}
</script>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>