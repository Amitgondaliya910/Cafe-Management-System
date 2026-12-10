<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

// 📅 Date Range Filter Logic (ડિફોલ્ટ આજની તારીખ અથવા સિલેક્ટ કરેલી રેન્જ)
$start_date = $_GET['start_date'] ?? date('Y-m-d');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

$safe_start = mysqli_real_escape_string($conn, $start_date);
$safe_end = mysqli_real_escape_string($conn, $end_date);

// મેટ્રિક્સ કાઉન્ટ ગણતરી (સિલેક્ટ કરેલી તારીખની રેન્જ માટે)
$total_orders_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE DATE(created_at) BETWEEN '$safe_start' AND '$safe_end'");
$total_orders = mysqli_fetch_assoc($total_orders_res)['count'] ?? 0;

$pending_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE order_status = 'Pending' AND DATE(created_at) BETWEEN '$safe_start' AND '$safe_end'");
$pending_orders = mysqli_fetch_assoc($pending_res)['count'] ?? 0;

$preparing_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE order_status = 'Preparing' AND DATE(created_at) BETWEEN '$safe_start' AND '$safe_end'");
$preparing_orders = mysqli_fetch_assoc($preparing_res)['count'] ?? 0;

$completed_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE (order_status = 'Completed' OR order_status = 'Paid') AND DATE(created_at) BETWEEN '$safe_start' AND '$safe_end'");
$completed_orders = mysqli_fetch_assoc($completed_res)['count'] ?? 0;

// સિલેક્ટ કરેલી ડેટ-રેન્જ મુજબ ઓર્ડર્સ ડેટાબેઝમાંથી લાવવા
$orders_query = "SELECT * FROM orders WHERE DATE(created_at) BETWEEN '$safe_start' AND '$safe_end' ORDER BY id DESC";
$orders_result = mysqli_query($conn, $orders_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Orders View</title>
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
      --accent-olive: #3D4D3A;
      --accent-green-bg: #E3EDE0;
      --accent-green-text: #2E6B34;
      --accent-orange-bg: #FDF2E9;
      --accent-orange-text: #D97706;
      --accent-muted: #8C827A;
      --accent-light: #BDB3AA;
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

    .dashboard-wrapper {
      max-width: 1440px;
      margin: 0 auto;
      background-color: var(--bg-canvas);
    }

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
    .dashboard-layout {
      display: flex;
      gap: 1.25rem;
    }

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

    /* Main Content */
    .main-workspace {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
    }

    .organic-card {
      background-color: var(--bg-card);
      border-radius: 26px;
      padding: 1.5rem;
      box-shadow: var(--shadow-soft);
      border: 1px solid var(--border-subtle);
    }

   .organic-card:hover {
    transform: none;
    box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    cursor: default;
}

#headercard:hover {
    transform: none !important;
    box-shadow: var(--shadow-soft) !important;
    cursor: default !important;
    background-color: var(--bg-card) !important;
    }

    /* Metric Cards Grid */
    .metric-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 1rem;
      margin-bottom: 1.25rem;
    }

    .metric-card {
      background-color: var(--bg-card);
      border: 1px solid var(--border-subtle);
      border-radius: 20px;
      padding: 1.2rem;
      box-shadow: var(--shadow-soft);
    }

    .metric-card:hover {
        transform: translateY(-4px);
        cursor:pointer; 
        box-shadow:0 4px 8px rgba(0,0,0,0.5);
    }

    .metric-label { font-size: 0.78rem; color: var(--accent-muted); font-weight: 600; margin-bottom: 0.3rem; }
    .metric-val { font-size: 1.6rem; font-weight: 800; color: var(--accent-brown); }

    /* Table Custom */
    .table-custom {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0 10px;
    }

    .table-custom th {
      color: var(--accent-muted);
      font-size: 0.78rem;
      text-transform: uppercase;
      font-weight: 600;
      padding: 0.5rem 1rem;
      border: none;
    }
     
    .table-custom tbody tr {
      background-color: var(--bg-card-inner);
      box-shadow: 0 2px 5px rgba(0,0,0,0.02);
      transition: all 0.25s ease-in-out;
    }

    .table-custom tbody tr:hover {
      background-color: #EFE2D5 !important; 
      transform: translateY(-2px); 
      box-shadow: 0 6px 15px rgba(70, 50, 35, 0.08);
    }

    .table-custom td {
      padding: 0.9rem 1rem;
      vertical-align: middle;
      border: none;
    }
     
    .table-custom td:first-child { border-top-left-radius: 14px; border-bottom-left-radius: 14px; }
    .table-custom td:last-child { border-top-right-radius: 14px; border-bottom-right-radius: 14px; }

    @media (max-width: 992px) {
      .metric-grid { grid-template-columns: repeat(2, 1fr); }
    }
  </style>
  <link rel="stylesheet" href="admin_layout.css?v=2.0">
</head>
<body>

<div class="dashboard-wrapper">
  <?php $admin_page_title = 'Orders Overview'; include 'admin_header.php'; ?>

  <!-- Dashboard Body -->
  <div class="dashboard-layout">
    <?php include 'admin_sidebar.php'; ?>

    <!-- Main Workspace -->
    <main class="main-workspace">
      
      <!-- Metric Cards Header & Date Range Filter Bar -->
      <div class="organic-card mb-3 py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div>
            <h5 class="font-serif fw-bold mb-0">Orders Range: <span class="text-primary"><?php echo date('d M Y', strtotime($start_date)); ?></span> to <span class="text-primary"><?php echo date('d M Y', strtotime($end_date)); ?></span></h5>
          </div>

          <!-- 📅 Date Range Filter Form (max attribute added to prevent advance dates) -->
          <form method="GET" action="orders.php" class="d-flex align-items-center gap-2 flex-wrap">
            <div class="d-flex align-items-center gap-1">
              <label class="small text-muted fw-bold">From:</label>
              <input type="date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>" max="<?php echo date('Y-m-d'); ?>" class="form-control form-control-sm rounded-3 bg-white border-subtle">
            </div>
            <div class="d-flex align-items-center gap-1">
              <label class="small text-muted fw-bold">To:</label>
              <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>" max="<?php echo date('Y-m-d'); ?>" class="form-control form-control-sm rounded-3 bg-white border-subtle">
            </div>
            <button type="submit" class="btn btn-sm btn-dark rounded-3 px-3">Filter</button>
            <a href="orders.php" class="btn btn-sm btn-outline-secondary rounded-3">Today</a>
          </form>
        </div>
      </div>

      <!-- Bootstrap Metric Cards -->
      <div class="metric-grid">
        <div class="metric-card">
          <div class="metric-label"><i class="bi bi-cart-check me-1"></i> Total Orders</div>
          <div class="metric-val"><?php echo $total_orders; ?></div>
        </div>
        <div class="metric-card">
          <div class="metric-label text-warning"><i class="bi bi-clock-history me-1"></i> Pending Orders</div>
          <div class="metric-val"><?php echo $pending_orders; ?></div>
        </div>
        <div class="metric-card">
          <div class="metric-label text-primary"><i class="bi bi-fire me-1"></i> Preparing Orders</div>
          <div class="metric-val"><?php echo $preparing_orders; ?></div>
        </div>
        <div class="metric-card">
          <div class="metric-label text-success"><i class="bi bi-check-circle me-1"></i> Completed Orders</div>
          <div class="metric-val"><?php echo $completed_orders; ?></div>
        </div>
      </div>

      <!-- Live Customer Orders Table (View Only) -->
      <div class="organic-card">
        <h3 class="font-serif fw-bold mb-3 fs-5">Customer Orders List</h3>
        
        <div class="table-responsive">
          <table class="table table-custom align-middle">
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Total Amount</th>
                <th>Current Status</th>
                <th>Order Time</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              if ($orders_result && mysqli_num_rows($orders_result) > 0) {
                  while($ord = mysqli_fetch_assoc($orders_result)) {
                      $status = $ord['order_status'] ?? 'Pending';
              ?>
              <tr>
                <td class="fw-bold text-muted">#<?php echo $ord['id']; ?></td>
                <td class="fw-bold"><?php echo htmlspecialchars($ord['customer_name'] ?? 'Guest User'); ?></td>
                <td class="fw-bold text-success">₹<?php echo number_format($ord['total_amount'], 2); ?></td>
                <td>
                  <span class="badge px-3 py-2 
                    <?php 
                        if($status == 'Completed' || $status == 'Paid') echo 'bg-success';
                        else if($status == 'Preparing') echo 'bg-primary';
                        else if($status == 'Pending') echo 'bg-warning text-dark';
                        else echo 'bg-secondary';
                    ?>">
                    <?php echo ucfirst($status); ?>
                  </span>
                </td>
                <td class="text-muted small"><i class="bi bi-clock me-1"></i><?php echo $ord['created_at']; ?></td>
              </tr>
              <?php 
                  }
              } else {
                  echo '<tr><td colspan="5" class="text-center text-muted py-4">No customer orders found for this date range!</td></tr>';
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>