<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🔐 એડમિન સિક્યુરિટી ચેક
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_role']) || $_SESSION['admin_role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../includes/db.php';

// જો લોગઆઉટ કરવું હોય
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: ../auth/login.php");
    exit;
}

// 📅 Date Filter Handling (જો એડમિન ડેટ ફિલ્ટર સબમિટ કરે તો)
$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
$to_date = isset($_GET['to_date']) ? $_GET['to_date'] : '';

$date_condition = "";
if (!empty($from_date) && !empty($to_date)) {
    $fromDateSafe = mysqli_real_escape_string($conn, $from_date);
    $toDateSafe = mysqli_real_escape_string($conn, $to_date);
    $date_condition = " AND DATE(created_at) BETWEEN '$fromDateSafe' AND '$toDateSafe'";
    $date_condition_orders = " WHERE DATE(created_at) BETWEEN '$fromDateSafe' AND '$toDateSafe'";
    $date_condition_orders_and = " AND DATE(created_at) BETWEEN '$fromDateSafe' AND '$toDateSafe'";
} else {
    $date_condition_orders = "";
    $date_condition_orders_and = "";
}

// 📊 Analytics Metrics Queries (Filtered by Date if selected)
$total_revenue_res = mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE order_status != 'Cancelled' " . $date_condition_orders_and);
$total_revenue = mysqli_fetch_assoc($total_revenue_res)['total'] ?? 0;

$total_orders_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders" . $date_condition_orders);
$total_orders = mysqli_fetch_assoc($total_orders_res)['count'] ?? 0;

$completed_orders_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE (order_status = 'Completed' OR order_status = 'Paid')" . $date_condition_orders_and);
$completed_orders = mysqli_fetch_assoc($completed_orders_res)['count'] ?? 0;

$pending_orders_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE order_status = 'Pending'" . $date_condition_orders_and);
$pending_orders = mysqli_fetch_assoc($pending_orders_res)['count'] ?? 0;

$preparing_orders_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE order_status = 'Preparing'" . $date_condition_orders_and);
$preparing_orders = mysqli_fetch_assoc($preparing_orders_res)['count'] ?? 0;

$cancelled_orders_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE order_status = 'Cancelled'" . $date_condition_orders_and);
$cancelled_orders = mysqli_fetch_assoc($cancelled_orders_res)['count'] ?? 0;

// 📅 ડેટા ગ્રાફ માટે ફેચ કરવાની લોજિક (જો ફિલ્ટર હોય તો તે રેન્જ મુજબ, બાકી છેલ્લા ૭ દિવસ)
$chart_labels = [];
$chart_data = [];

if (!empty($from_date) && !empty($to_date)) {
    // જો ડેટ રેન્જ સિલેક્ટ કરી હોય તો તે તારીખો વચ્ચેનો ડેટા લાવો
    $period = new DatePeriod(
        new DateTime($from_date),
        new DateInterval('P1D'),
        (new DateTime($to_date))->modify('+1 day')
    );
    
    foreach ($period as $dateObj) {
        $date = $dateObj->format('Y-m-d');
        $label_name = $dateObj->format('d M'); // જેમ કે 24 Aug
        
        $sql_day = "SELECT SUM(total_amount) as daily_total FROM orders WHERE DATE(created_at) = '$date' AND order_status != 'Cancelled'";
        $res_day = mysqli_query($conn, $sql_day);
        $row_day = mysqli_fetch_assoc($res_day);
        
        $chart_labels[] = $label_name;
        $chart_data[] = $row_day['daily_total'] ?? 0;
    }
} else {
    // બાય ડિફોલ્ટ છેલ્લા ૭ દિવસ
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $day_name = date('D', strtotime($date)); // Mon, Tue વગેરે
        
        $sql_day = "SELECT SUM(total_amount) as daily_total FROM orders WHERE DATE(created_at) = '$date' AND order_status != 'Cancelled'";
        $res_day = mysqli_query($conn, $sql_day);
        $row_day = mysqli_fetch_assoc($res_day);
        
        $chart_labels[] = $day_name;
        $chart_data[] = $row_day['daily_total'] ?? 0;
    }
}

// તાજેતરના ઓર્ડર્સનો રિપોર્ટ ડેટા (ફિલ્ટર મુજબ)
$recent_orders = mysqli_query($conn, "SELECT * FROM orders" . $date_condition_orders . " ORDER BY id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Analytics & Reports</title>
  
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
      --bg-sidebar: #ECE3D9;
      --accent-brown: #2C221E;
      --accent-olive: #3D4D3A;
      --accent-green-bg: #E3EDE0;
      --accent-green-text: #2E6B34;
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

    /* Main Workspace */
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
      margin-bottom: 0.5rem;
    }

    .metric-card {
      background-color: var(--bg-card);
      border: 1px solid var(--border-subtle);
      border-radius: 20px;
      padding: 1.2rem;
      box-shadow: var(--shadow-soft);
      display: flex;
      align-items: center;
      justify-content: space-between;
      transition: transform 0.2s ease;
    }

    .metric-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(70, 50, 35, 0.08);
    }

    .metric-label { font-size: 0.78rem; color: var(--accent-muted); font-weight: 600; margin-bottom: 0.3rem; text-transform: uppercase; }
    .metric-val { font-size: 1.5rem; font-weight: 800; color: var(--accent-brown); }
    
    .stat-icon {
      width: 45px;
      height: 45px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
    }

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
      transition: transform 0.2s;
    }

    .table-custom tbody tr:hover {
      transform: scale(1.005);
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
  <?php $admin_page_title = 'Analytics & Reports'; include 'admin_header.php'; ?>

  <!-- Dashboard Body -->
  <div class="dashboard-layout">
    <?php include 'admin_sidebar.php'; ?>

    <!-- Main Workspace -->
    <main class="main-workspace">
      
      <!-- 🌟 Date Range Filter Card -->
      <div class="organic-card mb-3 py-3">
        <form method="GET" action="analytics.php" class="row g-3 align-items-center">
          <div class="col-md-4">
            <label class="form-label small fw-bold text-muted mb-1">From Date</label>
            <input type="date" name="from_date" value="<?php echo htmlspecialchars($from_date); ?>" class="form-control" style="background: #EFE8DF; border: 1px solid var(--border-subtle); border-radius: 12px;">
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-bold text-muted mb-1">To Date</label>
            <input type="date" name="to_date" value="<?php echo htmlspecialchars($to_date); ?>" class="form-control" style="background: #EFE8DF; border: 1px solid var(--border-subtle); border-radius: 12px;">
          </div>
          <div class="col-md-4 d-flex align-items-end gap-2 pt-1">
            <button type="submit" class="btn btn-dark w-50 rounded-pill py-2" style="background-color: var(--accent-brown); border: none; font-weight: 600;">
              <i class="bi bi-filter me-1"></i> Filter
            </button>
            <a href="analytics.php" class="btn btn-outline-secondary w-50 rounded-pill py-2" style="font-weight: 600;">
              Reset
            </a>
          </div>
        </form>
      </div>

      <!-- Metric Cards Grid -->
      <div class="metric-grid">
        <div class="metric-card">
          <div>
            <div class="metric-label">Total Revenue</div>
            <div class="metric-val text-success">₹<?php echo number_format($total_revenue, 2); ?></div>
          </div>
          <div class="stat-icon" style="background: #E3EDE0; color: #2E6B34;">
            <i class="bi bi-currency-rupee"></i>
          </div>
        </div>
        <div class="metric-card">
          <div>
            <div class="metric-label">Total Orders</div>
            <div class="metric-val"><?php echo $total_orders; ?></div>
          </div>
          <div class="stat-icon" style="background: #EFE8DF; color: var(--accent-brown);">
            <i class="bi bi-cart-check"></i>
          </div>
        </div>
        <div class="metric-card">
          <div>
            <div class="metric-label">Completed Orders</div>
            <div class="metric-val text-primary"><?php echo $completed_orders; ?></div>
          </div>
          <div class="stat-icon" style="background: #E1F5FE; color: #0288D1;">
            <i class="bi bi-check-circle"></i>
          </div>
        </div>
        <div class="metric-card">
          <div>
            <div class="metric-label">Cancelled Orders</div>
            <div class="metric-val text-danger"><?php echo $cancelled_orders; ?></div>
          </div>
          <div class="stat-icon" style="background: #FDE8E8; color: #C94A4A;">
            <i class="bi bi-x-circle"></i>
          </div>
        </div>
      </div>

      <!-- Real-Data Chart Analytics Section -->
      <div class="row g-4 mb-4">
        <div class="col-lg-8">
          <div class="organic-card h-100">
            <h5 class="font-serif fw-bold mb-3">
              <?php echo (!empty($from_date) && !empty($to_date)) ? 'Sales Performance (Custom Range)' : 'Last 7 Days Sales Performance'; ?>
            </h5>
            <div style="position: relative; height: 280px; width: 100%;">
              <canvas id="salesAnalyticsChart"></canvas>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="organic-card h-100">
            <h5 class="font-serif fw-bold mb-3">Orders Status Distribution</h5>
            <div style="position: relative; height: 280px; width: 100%;">
              <canvas id="statusDoughnutChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Financial Performance & Recent Sales Report -->
      <div class="organic-card">
        <h3 class="font-serif fw-bold mb-3 fs-5">Recent Sales & Performance Report</h3>
        
        <div class="table-responsive">
          <table class="table table-custom align-middle">
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Payment Method</th>
                <th>Amount</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              if ($recent_orders && mysqli_num_rows($recent_orders) > 0) {
                  while($row = mysqli_fetch_assoc($recent_orders)) {
                      $status = $row['order_status'] ?? 'Pending';
              ?>
              <tr>
                <td class="fw-bold text-muted">#<?php echo $row['id']; ?></td>
                <td class="fw-bold"><?php echo htmlspecialchars($row['customer_name'] ?? 'Guest'); ?></td>
                <td class="text-muted"><?php echo htmlspecialchars($row['payment_method'] ?? 'Cash'); ?></td>
                <td class="fw-bold text-success">₹<?php echo number_format($row['total_amount'], 2); ?></td>
                <td>
                  <span class="badge px-3 py-2 
                    <?php 
                        if($status == 'Completed' || $status == 'Paid') echo 'bg-success';
                        else if($status == 'Preparing') echo 'bg-primary';
                        else if($status == 'Pending') echo 'bg-warning text-dark';
                        else echo 'bg-danger';
                    ?>">
                    <?php echo ucfirst($status); ?>
                  </span>
                </td>
              </tr>
              <?php 
                  }
              } else {
                  echo '<tr><td colspan="5" class="text-center text-muted py-4">No sales records found for the selected date range!</td></tr>';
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
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  // Real Data Sales Line Chart
  const ctxSales = document.getElementById('salesAnalyticsChart').getContext('2d');
  new Chart(ctxSales, {
    type: 'line',
    data: {
      labels: <?php echo json_encode($chart_labels); ?>,
      datasets: [{
        label: 'Revenue (₹)',
        data: <?php echo json_encode($chart_data); ?>,
        borderColor: '#C5A059',
        backgroundColor: 'rgba(197, 160, 89, 0.1)',
        borderWidth: 3,
        fill: true,
        tension: 0.4
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        y: { grid: { color: 'rgba(185, 170, 155, 0.15)' } },
        x: { grid: { display: false } }
      }
    }
  });

  // Real Data Status Doughnut Chart
  const ctxStatus = document.getElementById('statusDoughnutChart').getContext('2d');
  new Chart(ctxStatus, {
    type: 'doughnut',
    data: {
      labels: ['Completed', 'Pending', 'Preparing', 'Cancelled'],
      datasets: [{
        data: [
          <?php echo $completed_orders; ?>, 
          <?php echo $pending_orders; ?>, 
          <?php echo $preparing_orders; ?>, 
          <?php echo $cancelled_orders; ?>
        ],
        backgroundColor: ['#2E6B34', '#C5A059', '#0288D1', '#C94A4A'],
        borderWidth: 0
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'bottom', labels: { boxWidth: 12, font: { family: 'Plus Jakarta Sans', size: 11 } } }
      }
    }
  });
</script>

</body>
</html>