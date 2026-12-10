<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🔐 એડમિન સિક્યુરિટી ચેક: જો એડમિન લૉગિન ન હોય અથવા રોલ એડમિન ન હોય તો સીધું લૉગિન પેજ પર મોકલો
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

// 1. Total Sales
$total_sales = 0;
$salesQuery = "SELECT SUM(total_amount) AS revenue FROM orders WHERE order_status != 'Cancelled'";
$salesRes = mysqli_query($conn, $salesQuery);
if ($salesRes && $row = mysqli_fetch_assoc($salesRes)) {
    $total_sales = $row['revenue'] ?? 0;
}

// 2. Total Customers
$total_customers = 0;
$custQuery = "SELECT COUNT(DISTINCT user_id) AS count FROM orders"; 
$custRes = mysqli_query($conn, $custQuery);
if ($custRes && $row = mysqli_fetch_assoc($custRes)) {
    $total_customers = $row['count'] ?? 0;
}

// 3. Open Orders
$open_orders = 0;
$openQuery = "SELECT COUNT(*) AS count FROM orders WHERE order_status = 'Preparing'";
$openRes = mysqli_query($conn, $openQuery);
if ($openRes && $row = mysqli_fetch_assoc($openRes)) {
    $open_orders = $row['count'] ?? 0;
}

// 4. Recent Orders
$recent_orders_query = "SELECT o.*, u.profile_photo 
                        FROM orders o 
                        LEFT JOIN users u ON o.user_id = u.id 
                        ORDER BY o.id DESC LIMIT 3";
$recent_orders_res = mysqli_query($conn, $recent_orders_query);

// 5. Best Selling Items (Top 5 for Card)
$menu_query = "SELECT m.*, SUM(oi.quantity) as total_sold 
               FROM menu_items m 
               JOIN order_items oi ON m.id = oi.menu_item_id 
               GROUP BY m.id 
               HAVING total_sold >= 3 
               ORDER BY total_sold DESC 
               LIMIT 5";
$menu_res = mysqli_query($conn, $menu_query);

// 5.1 Best Selling Items (All for Bootstrap Modal)
$all_menu_res = mysqli_query($conn, "SELECT m.*, SUM(oi.quantity) as total_sold 
               FROM menu_items m 
               JOIN order_items oi ON m.id = oi.menu_item_id 
               GROUP BY m.id 
               ORDER BY total_sold DESC");

// 6. Last 7 days chart data
$dash_labels = [];
$dash_data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $day_name = date('D', strtotime($date));
    $sql_dash = "SELECT COUNT(*) as daily_orders FROM orders WHERE DATE(created_at) = '$date' AND order_status != 'Cancelled'";
    $res_dash = mysqli_query($conn, $sql_dash);
    $row_dash = mysqli_fetch_assoc($res_dash);
    $dash_labels[] = $day_name;
    $dash_data[] = $row_dash['daily_orders'] ?? 0;
}

// 7. Payment Methods
$payQuery = mysqli_query($conn, "SELECT payment_method, COUNT(*) as count FROM orders GROUP BY payment_method");
$totalOrdersCount = 0;
$paymentData = ['UPI' => 0, 'COD' => 0, 'Online' => 0];
if ($payQuery && mysqli_num_rows($payQuery) > 0) {
    while ($row = mysqli_fetch_assoc($payQuery)) {
        $method = strtoupper(trim($row['payment_method']));
        $cnt = intval($row['count']);
        $totalOrdersCount += $cnt;
        if (strpos($method, 'ONLINE') !== false || strpos($method, 'UPI') !== false) {
            $paymentData['UPI'] += $cnt;
        } else {
            $paymentData['COD'] += $cnt;
        }
    }
}
$upiPercent = $totalOrdersCount > 0 ? round(($paymentData['UPI'] / $totalOrdersCount) * 100) : 75;
$codPercent = $totalOrdersCount > 0 ? round(($paymentData['COD'] / $totalOrdersCount) * 100) : 25;

// 8. Unread Messages
$unread_msg_query = "SELECT * FROM contact_messages WHERE is_read = 0 ORDER BY created_at DESC";
$unread_msg_res = mysqli_query($conn, $unread_msg_query);
$unread_count = ($unread_msg_res) ? mysqli_num_rows($unread_msg_res) : 0;

// ===== NEW: ACTIVE OFFER for Dashboard Widget =====
$dash_offer = null;
$dash_offer_img = '';
$dash_current_day = date('l');

$dash_oq = "SELECT * FROM offers WHERE status = 'active' AND day_name = '$dash_current_day' LIMIT 1";
$dash_or = mysqli_query($conn, $dash_oq);
if ($dash_or && mysqli_num_rows($dash_or) > 0) {
    $dash_offer = mysqli_fetch_assoc($dash_or);
} else {
    $dash_fb = mysqli_query($conn, "SELECT * FROM offers WHERE status = 'active' ORDER BY id DESC LIMIT 1");
    if ($dash_fb && mysqli_num_rows($dash_fb) > 0) $dash_offer = mysqli_fetch_assoc($dash_fb);
}

if ($dash_offer) {
    $d_img_raw = trim($dash_offer['img_url'] ?? '');
    if (!empty($d_img_raw)) {
        if (strpos($d_img_raw, 'http') === 0) {
            $dash_offer_img = $d_img_raw;
        } else {
            $clean = ltrim($d_img_raw, '/');
            $dash_offer_img = (strpos($clean, 'uploads/') === 0) ? '../' . $clean : '../uploads/' . $clean;
        }
    }
    if (empty($dash_offer_img)) {
        $d_iq = mysqli_query($conn, "SELECT m.image_url FROM offer_items oi JOIN menu_items m ON oi.menu_item_id = m.id WHERE oi.offer_id = " . intval($dash_offer['id']) . " LIMIT 1");
        if ($d_iq && $d_ir = mysqli_fetch_assoc($d_iq)) {
            $ri = trim($d_ir['image_url'] ?? '');
            if (!empty($ri)) {
                $dash_offer_img = (strpos($ri, 'http') === 0) ? $ri : '../uploads/' . ltrim($ri, '/');
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Luxury Dashboard</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..800;1,400..800&family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
    
    .header-bar {
      background: var(--bg-card);
      padding: 1.5rem;
      border-radius: 26px;
      border: 1px solid rgba(185, 170, 155, 0.2);
      box-shadow: 0 4px 15px rgba(0,0,0,0.03);
      display: flex; 
      align-items: center; 
      justify-content: space-between; 
      gap: 1.5rem;
      margin-bottom: 2rem;
    }

    .brand-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background-color: #EFE7DD;
      padding: 0.4rem 1.2rem;
      border-radius: 50px;
      border: 1px solid var(--border-subtle);
      box-shadow: 0 2px 6px rgba(70, 50, 35, 0.04);
    }

    .brand-logo {
      font-family: var(--font-serif);
      font-weight: 800;
      letter-spacing: 0.08em;
      font-size: 1.05rem;
      text-transform: uppercase;
      color: var(--accent-brown);
    }

    .page-title {
      font-family: var(--font-serif);
      font-size: 1.5rem;
      font-weight: 700;
      margin-left: 1rem;
      color: var(--accent-brown);
      letter-spacing: -0.01em;
    }

    .search-box {
      background-color: #EFE8DF;
      border: 1px solid var(--border-subtle);
      border-radius: 30px;
      padding: 0.5rem 1.25rem;
      display: flex;
      align-items: center;
      width: 350px;
      transition: all 0.25s ease;
    }

    .search-box:focus-within {
      background-color: #FAF6F0;
      border-color: var(--accent-gold);
      box-shadow: 0 0 0 3px rgba(197, 160, 89, 0.22);
    }

    .search-box input {
      border: none;
      background: transparent;
      outline: none;
      width: 100%;
      font-size: 0.85rem;
      color: var(--accent-brown);
      margin-left: 0.5rem;
      font-weight: 500;
    }

    .search-box input::placeholder { color: #A59B93; }

    .header-actions {
      display: flex;
      align-items: center;
      gap: 1.1rem;
    }

    .icon-badge-btn {
      position: relative;
      background: var(--bg-canvas);
      border: 1px solid var(--border-subtle);
      border-radius: 50%;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.15rem;
      color: var(--accent-brown);
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    .icon-badge-btn:hover {
      background-color: var(--accent-gold) !important;
      color: #ffffff !important;
      transform: translateY(-3px) scale(1.08) !important;
      box-shadow: 0 6px 15px rgba(197, 160, 89, 0.35) !important;
    }

    .icon-badge-btn:hover i { color: #ffffff !important; }

    .icon-badge-btn .badge-pill {
      position: absolute;
      top: -2px;
      right: -2px;
      background-color: #C94A4A;
      color: white;
      font-size: 0.65rem;
      font-weight: 700;
      width: 17px;
      height: 17px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 2px 6px rgba(201, 74, 74, 0.3);
    }

    .avatar-sm {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--accent-gold);
      box-shadow: 0 2px 8px rgba(70, 50, 35, 0.1);
    }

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
    }
    .btn-logout-custom:hover { background-color: #C94A4A; color: #FFF; }
    
    .dashboard-layout {
      display: flex;
      gap: 1.25rem;
    }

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

    .nav-item-link i { font-size: 1.3rem; margin-bottom: 3px; }

    .nav-item-link.active {
      background-color: var(--bg-card-alt);
      color: var(--accent-brown);
      box-shadow: 0 4px 12px rgba(100, 80, 60, 0.08);
    }

    .nav-item-link:hover:not(.active) {
      color: var(--accent-brown);
      background-color: rgba(239, 231, 221, 0.5);
    }

    .main-workspace {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
    }

    .organic-card {
      background-color: var(--bg-card);
      border-radius: 26px;
      padding: 1.35rem;
      box-shadow: var(--shadow-soft);
      border: 1px solid var(--border-subtle);
      position: relative;
    }

    .top-grid {
      display: grid;
      grid-template-columns: 2fr 2.2fr 1.6fr;
      gap: 1.25rem;
      align-items: start !important;
    }

    .welcome-block {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1.2rem;
    }

    .welcome-user {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .welcome-user img {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      object-fit: cover;
    }

    .welcome-title {
      font-family: var(--font-serif);
      font-size: 1.35rem;
      font-weight: 700;
      margin: 0;
      line-height: 1.2;
    }

    .welcome-subtitle {
      font-size: 0.75rem;
      color: var(--accent-muted);
      margin: 0;
    }

    .time-badge {
      font-size: 0.8rem;
      color: var(--accent-brown);
      background: var(--bg-card-alt);
      padding: 0.3rem 0.75rem;
      border-radius: 20px;
      display: flex;
      align-items: center;
      gap: 0.4rem;
    }

    .stats-2x2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.9rem;
    }

    .stat-card-organic {
      background: var(--bg-card);
      border: 1px solid var(--border-subtle);
      box-shadow: var(--shadow-soft);
      padding: 1.1rem;
      transition: transform 0.2s ease;
    }

    .stat-card-organic:hover { transform: translateY(-2px); }

    .stat-card-1 { border-radius: 26px 14px 28px 18px; }
    .stat-card-2 { border-radius: 16px 28px 16px 26px; }
    .stat-card-3 { border-radius: 22px 16px 26px 14px; }
    .stat-card-4 { border-radius: 14px 24px 16px 28px; }

    .stat-label { font-size: 0.78rem; color: var(--accent-muted); margin-bottom: 0.4rem; }
    .stat-val { font-size: 1.55rem; font-weight: 800; line-height: 1.1; margin-bottom: 0.4rem; color: var(--accent-brown); }
    .stat-badge { font-size: 0.72rem; font-weight: 600; color: var(--accent-green-text); display: inline-flex; align-items: center; gap: 0.2rem; }

    .best-selling-card {
      height: 230px !important;
      max-height: 230px !important;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      margin-top: 60px !important;
    }

    .card-header-flex {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 0.6rem;
    }

    .card-header-flex h3 { font-family: var(--font-serif); font-size: 1.15rem; font-weight: 700; margin: 0; }
    .link-action { text-decoration: none; color: var(--accent-brown); font-size: 0.78rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.25rem; cursor: pointer; }

    .product-grid {
      display: flex !important;
      gap: 0.75rem;
      overflow-x: auto !important;
      scroll-behavior: smooth;
      padding-bottom: 8px;
      flex-wrap: nowrap !important;
      scrollbar-width: thin;
      scrollbar-color: var(--accent-gold) #EAE0D5;
    }

    .product-grid::-webkit-scrollbar { height: 5px; }
    .product-grid::-webkit-scrollbar-track { background: #EAE0D5; border-radius: 10px; }
    .product-grid::-webkit-scrollbar-thumb { background: var(--accent-gold); border-radius: 10px; }

    /* 🌟 Modal Custom Scrollbar Styling */
    .modal-body::-webkit-scrollbar { width: 6px; }
    .modal-body::-webkit-scrollbar-track { background: #EAE0D5; border-radius: 10px; }
    .modal-body::-webkit-scrollbar-thumb { background: var(--accent-gold); border-radius: 10px; }
    .modal-body { scrollbar-width: thin; scrollbar-color: var(--accent-gold) #EAE0D5; }

    .product-item { 
      min-width: 105px;
      max-width: 105px;
      flex-shrink: 0;
      display: flex; 
      flex-direction: column; 
    }
    .product-img-wrapper { width: 100%; height: 100px; border-radius: 14px; overflow: hidden; margin-bottom: 0.3rem; }
    .product-img-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease; }
    .product-item:hover img { transform: scale(1.05); }

    .product-name { font-weight: 700; font-size: 0.75rem; margin-bottom: 0.1rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .product-price { font-size: 0.72rem; color: var(--accent-brown); font-weight: 600; }
    .product-sales { font-size: 0.65rem; color: var(--accent-muted); display: flex; align-items: center; justify-content: space-between; margin-top: 0.1rem; }
    .spark-up { color: var(--accent-green-text); }

    .insights-card { 
      display: flex; 
      flex-direction: column; 
      gap: 1.1rem; 
      margin-top: 60px !important; 
    }

    .insight-section-title { font-size: 0.78rem; color: var(--accent-muted); font-weight: 600; margin-bottom: 0.5rem; }

    .bar-stat-group { display: flex; flex-direction: column; gap: 0.45rem; }
    .bar-stat-row { display: flex; align-items: center; gap: 0.5rem; font-size: 0.72rem; }
    .bar-stat-label { width: 70px; color: var(--accent-muted); }
    .bar-track { flex: 1; height: 5px; background-color: #E6DDD2; border-radius: 10px; overflow: hidden; }
    .bar-fill { height: 100%; background-color: var(--accent-brown); border-radius: 10px; }
    .bar-val { width: 32px; text-align: right; font-weight: 700; color: var(--accent-brown); }

    .bottom-grid {
      display: grid;
      grid-template-columns: 2.2fr 2.5fr 1.8fr;
      gap: 1.25rem;
    }

    .btn-dropdown-sm {
      background-color: var(--bg-card-alt); border: none; font-size: 0.72rem;
      font-weight: 600; padding: 0.25rem 0.7rem; border-radius: 12px; color: var(--accent-brown);
    }

    .order-list { display: flex; flex-direction: column; gap: 0.65rem; }
    .order-row { display: flex; align-items: center; justify-content: space-between; padding: 0.5rem 0.2rem; border-bottom: 1px solid rgba(185, 170, 155, 0.15); }
    .order-row:last-child { border-bottom: none; }

    .customer-info { display: flex; align-items: center; gap: 0.6rem; width: 110px; }
    .customer-info img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
    .customer-name { font-weight: 600; font-size: 0.78rem; }

    .order-product { display: flex; align-items: center; gap: 0.6rem; flex: 1; }
    .order-product img { width: 34px; height: 34px; border-radius: 8px; object-fit: cover; }
    .order-p-title { font-weight: 600; font-size: 0.78rem; }
    .order-p-sub { font-size: 0.68rem; color: var(--accent-muted); }

    .status-pill { font-size: 0.7rem; font-weight: 600; padding: 0.25rem 0.75rem; border-radius: 20px; text-align: center; }
    .status-paid, .status-shipped { background-color: var(--accent-green-bg); color: var(--accent-green-text); }
    .status-processing { background-color: var(--accent-orange-bg); color: var(--accent-orange-text); }

    .chart-box { position: relative; width: 100%; height: 160px; }

    @media (max-width: 1200px) {
      .top-grid { grid-template-columns: 1fr 1fr; }
      .insights-card { grid-column: span 2; margin-top: 0 !important; }
      .bottom-grid { grid-template-columns: 1fr 1fr; }
      .inventory-card { grid-column: span 2; }
    }
    @media (max-width: 768px) {
      .dashboard-layout { flex-direction: column; }
      .sidebar { width: 100%; flex-direction: row; height: auto; border-radius: 20px; padding: 0.5rem 1rem; }
      .nav-list { flex-direction: row; justify-content: space-around; }
      .top-grid, .bottom-grid { grid-template-columns: 1fr; }
      .insights-card, .inventory-card { grid-column: span 1; margin-top: 0 !important; }
    }

    .funnel-card {
      background: #ffffff;
      border: 1px solid #eef2f6;
      border-radius: 16px;
      padding: 1rem;
      box-shadow: 0 4px 16px rgba(0,0,0,0.04);
    }
    .funnel-steps { display: flex; flex-direction: column; gap: 5px; }
    .funnel-step {
      display: flex; justify-content: space-between; align-items: center;
      padding: 6px 10px; border-radius: 8px; color: white;
      font-size: 0.75rem; font-weight: 600;
    }
    .s1 { background: #3b82f6; width: 100%; }
    .s2 { background: #6366f1; width: 88%; margin: 0 auto; }
    .s3 { background: #10b981; width: 76%; margin: 0 auto; box-shadow: 0 4px 10px rgba(16,185,129,0.3); }
    .fs-7 { font-size: 0.9rem; }

    /* ===== ACTIVE OFFER WIDGET (FULL WIDTH & LUXURY CREAM THEME) ===== */
    .offer-widget {
      margin-top: 3rem;
      margin-bottom: 1.8rem;
      background: var(--bg-card);
      border-radius: 22px;
      padding: 0;
      overflow: hidden;
      border: 1px solid var(--accent-gold);
      box-shadow: var(--shadow-soft);
      display: flex;
      min-height: 155px;
      position: relative;
      width: 100%;
      transition: transform 0.2s ease;
    }
    .offer-widget:hover {
      transform: translateY(-2px);
    }
    .offer-widget-img {
      width: 140px;
      min-width: 140px;
      object-fit: cover;
      display: block;
      flex-shrink: 0;
    }
    .offer-widget-img-placeholder {
      width: 140px;
      min-width: 140px;
      background: var(--bg-card-alt);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
      flex-shrink: 0;
      color: var(--accent-brown);
    }
    .offer-widget-body {
      padding: 1rem 1.2rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      flex: 1;
      min-width: 0;
    }
    .offer-widget-tag {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      background: var(--bg-card-alt);
      border: 1px solid var(--border-subtle);
      border-radius: 30px;
      padding: 2px 10px;
      font-size: 0.65rem;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--accent-gold);
      margin-bottom: 6px;
      width: fit-content;
    }
    .offer-widget-tag .live-dot {
      width: 6px; height: 6px;
      background: var(--accent-gold);
      border-radius: 50%;
      animation: pulse-dot 1.4s ease-in-out infinite;
    }
    @keyframes pulse-dot {
      0%,100%{ transform:scale(1); opacity:1; }
      50%{ transform:scale(1.6); opacity:0.5; }
    }
    .offer-widget-title {
      font-family: var(--font-serif);
      font-size: 0.98rem;
      font-weight: 700;
      color: var(--accent-brown);
      line-height: 1.3;
      margin-bottom: 4px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .offer-widget-desc {
      font-size: 0.72rem;
      color: var(--accent-muted);
      line-height: 1.4;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      margin-bottom: 8px;
    }
    .offer-widget-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }
    .offer-widget-discount {
      background: var(--accent-gold);
      color: #ffffff;
      font-size: 0.78rem;
      font-weight: 800;
      padding: 3px 12px;
      border-radius: 20px;
      box-shadow: 0 2px 6px rgba(197,160,89,0.25);
    }
    .offer-widget-link {
      font-size: 0.75rem;
      font-weight: 700;
      color: var(--accent-brown);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 3px;
      transition: color 0.2s;
    }
    .offer-widget-link:hover { color: var(--accent-gold); }
    .offer-widget-day { font-size: 0.65rem; color: var(--accent-muted); font-weight: 600; }
  </style>
  <link rel="stylesheet" href="admin_layout.css?v=2.0">
</head>
<body>

<div class="dashboard-wrapper">
  <?php $admin_page_title = 'Overview'; $admin_show_search = true; include 'admin_header.php'; ?>

  <!-- Dashboard Body -->
  <div class="dashboard-layout">
    <?php include 'admin_sidebar.php'; ?>

    <!-- Main Content -->
    <main class="main-workspace">
      <!-- TOP GRID -->
      <div class="top-grid">
        
        <!-- COLUMN 1: Welcome + Stats + Offer Widget -->
        <div>
          <div class="welcome-block">
            <div class="welcome-user">
              <div class="admin-avatar-icon welcome-avatar-lg" title="Admin Profile">
                <i class="bi bi-person-fill"></i>
              </div>
              <div>
                <h1 class="welcome-title">Welcome back, Admin!</h1>
                <p class="welcome-subtitle">Cafe Admin</p>
              </div>
            </div>
            <div class="time-badge"><i class="bi bi-clock"></i><span id="live-time">1:33 PM</span></div>
          </div>

          <div class="stats-2x2">
            <div class="stat-card-organic stat-card-1">
              <div class="stat-label">Total Sales</div>
              <div class="stat-val">₹<?php echo number_format($total_sales, 2); ?></div>
              <div class="stat-badge"><i class="bi bi-arrow-up-short"></i> Live Data</div>
            </div>
            <div class="stat-card-organic stat-card-2">
              <div class="stat-label">Total Customers</div>
              <div class="stat-val"><?php echo $total_customers; ?></div>
              <div class="stat-badge"><i class="bi bi-arrow-up-short"></i> Active</div>
            </div>
            <div class="stat-card-organic stat-card-3">
              <div class="stat-label">Open Orders</div>
              <div class="stat-val"><?php echo $open_orders; ?></div>
            </div>
            <div class="stat-card-organic stat-card-4">
              <div class="stat-label">Conversion Rate</div>
              <div class="stat-val">3.5%</div>
            </div>
          </div>

          <!-- ===== ACTIVE OFFER WIDGET ===== -->
          <?php if ($dash_offer): ?>
          <div class="offer-widget">

            <?php if (!empty($dash_offer_img)): ?>
              <img src="<?php echo htmlspecialchars($dash_offer_img); ?>"
                   alt="Offer"
                   class="offer-widget-img"
                   onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
              <div class="offer-widget-img-placeholder" style="display:none;">☕</div>
            <?php else: ?>
              <div class="offer-widget-img-placeholder">☕</div>
            <?php endif; ?>

            <div class="offer-widget-body">
              <div>
                <div class="offer-widget-tag">
                  <span class="live-dot"></span>
                  Active Offer &nbsp;·&nbsp; <?php echo $dash_current_day; ?>
                </div>
                <div class="offer-widget-title">
                  <?php echo htmlspecialchars($dash_offer['offer_title'] ?? "Today's Special Deal"); ?>
                </div>
                <div class="offer-widget-desc">
                  <?php echo htmlspecialchars($dash_offer['description'] ?? ''); ?>
                </div>
              </div>
              <div class="offer-widget-footer">
                <?php if (!empty($dash_offer['discount'])): ?>
                  <span class="offer-widget-discount">-<?php echo intval($dash_offer['discount']); ?>% OFF</span>
                <?php endif; ?>
                <span class="offer-widget-day">Valid till midnight</span>
                <a href="catalog.php" class="offer-widget-link">
                  Manage <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>

          </div>
          <?php endif; ?>
          <!-- ===== END OFFER WIDGET ===== -->

        </div>

        <!-- COLUMN 2: Best-Selling Products -->
        <div class="organic-card best-selling-card">
          <div class="card-header-flex">
            <h3>Best-Selling Products</h3>
            <!-- Top 5 Link triggers Bootstrap Modal -->
            <a href="javascript:void(0);" class="link-action" data-bs-toggle="modal" data-bs-target="#allBestSellingModal">Top 5 <i class="bi bi-chevron-right"></i></a>
          </div>

          <div class="product-grid">
            <?php 
            if ($menu_res && mysqli_num_rows($menu_res) > 0) {
                while($item = mysqli_fetch_assoc($menu_res)) {
                    $img_field = !empty($item['image_url']) ? $item['image_url'] : (!empty($item['image']) ? $item['image'] : '');
                    if (!empty($img_field)) {
                        $img = (strpos($img_field, 'http') === 0) ? $img_field : "../uploads/" . $img_field;
                    } else {
                        $img = "https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=300&q=80";
                    }
            ?>
            <div class="product-item">
              <div class="product-img-wrapper"><img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($item['title'] ?? 'Product'); ?>"></div>
              <div class="product-name"><?php echo htmlspecialchars($item['title'] ?? 'Product'); ?></div>
              <div class="product-price">₹<?php echo number_format($item['price'], 2); ?></div>
              <div class="product-sales"><span>Active</span><i class="bi bi-graph-up-arrow spark-up"></i></div>
            </div>
            <?php 
                }
            } else {
                echo '<p class="text-muted small">No items found in catalog.</p>';
            }
            ?>
          </div>
        </div>

        <!-- COLUMN 3: Customer Insights -->
        <div class="organic-card insights-card">
          <div>
            <h3 class="font-serif fw-bold mb-3 fs-5">Customer Insights</h3>
            <div class="insight-section-title">Demographics</div>
            <div class="bar-stat-group mb-3">
              <div class="bar-stat-row">
                <span class="bar-stat-label">Male</span>
                <div class="bar-track"><div class="bar-fill" style="width: 55%;"></div></div>
                <span class="bar-val">55%</span>
              </div>
              <div class="bar-stat-row">
                <span class="bar-stat-label">Female</span>
                <div class="bar-track"><div class="bar-fill" style="width: 45%;"></div></div>
                <span class="bar-val">45%</span>
              </div>
            </div>
          </div>

          <div class="funnel-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="fw-bold text-dark fs-7">User Journey Funnel</span>
              <i class="bi bi-funnel text-muted fs-6"></i>
            </div>
            <div class="funnel-steps">
              <div class="funnel-step s1">
                <span class="step-title">New Users</span>
                <span class="step-val">100% (10k)</span>
              </div>
              <div class="funnel-step s2">
                <span class="step-title">Week 1 Active</span>
                <span class="step-val">82% (8.2k)</span>
              </div>
              <div class="funnel-step s3">
                <span class="step-title">Retained (30D)</span>
                <span class="step-val">68% (6.8k)</span>
              </div>
            </div>
          </div>

          <div class="position-relative mt-2">
              <div class="insight-section-title mb-2" style="font-size: 0.85rem; font-weight: 700; color: #8C827A; text-transform: uppercase;">Payment Methods</div>
              <div class="d-flex flex-column gap-2">
                  <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background: var(--bg-card-inner); border: 1px solid var(--border-subtle);">
                      <div class="d-flex align-items-center gap-2">
                          <i class="bi bi-phone-fill text-primary small"></i>
                          <span class="small fw-semibold text-dark" style="font-size: 0.82rem;">UPI / Online</span>
                      </div>
                      <span class="small fw-bold text-success" style="font-size: 0.82rem;"><?php echo $upiPercent; ?>%</span>
                  </div>
                  <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background: var(--bg-card-inner); border: 1px solid var(--border-subtle);">
                      <div class="d-flex align-items-center gap-2">
                          <i class="bi bi-cash-stack text-warning small"></i>
                          <span class="small fw-semibold text-dark" style="font-size: 0.82rem;">Cash (COD)</span>
                      </div>
                      <span class="small fw-bold text-warning" style="font-size: 0.82rem;"><?php echo $codPercent; ?>%</span>
                  </div>
              </div>
          </div>
        </div>

      </div>

      <!-- BOTTOM GRID -->
      <div class="bottom-grid">
        <!-- Order Overview Chart -->
        <div class="organic-card">
          <div class="card-header-flex">
            <div>
              <h3 class="font-serif">Order Overview</h3>
              <span class="text-muted fs-7">Weekly Trends</span>
            </div>
            <a href="analytics.php" class="btn-dropdown-sm text-decoration-none d-inline-flex align-items-center">
              View All <i class="bi bi-arrow-right ms-1"></i>
            </a>
          </div>
          <div class="chart-box">
            <canvas id="orderOverviewChart"></canvas>
          </div>
        </div>

        <!-- Recent Orders -->
        <div class="organic-card">
          <div class="card-header-flex">
            <h3 class="font-serif">Recent Orders</h3>
            <a href="orders.php" class="link-action">View all <i class="bi bi-chevron-right"></i></a>
          </div>

          <div class="d-flex text-muted fs-7 mb-2 px-1">
            <div style="width: 110px;">Customer</div>
            <div class="flex-grow-1">Order ID</div>
            <div style="width: 100px; text-align: center;">Status</div>
          </div>

          <div class="order-list">
            <?php 
            if ($recent_orders_res && mysqli_num_rows($recent_orders_res) > 0) {
                while($ord = mysqli_fetch_assoc($recent_orders_res)) {
                    $statusClass = 'status-processing';
                    $order_status = $ord['order_status'] ?? 'Processing';
                    if(strtolower($order_status) == 'completed' || strtolower($order_status) == 'paid') $statusClass = 'status-paid';
                    else if(strtolower($order_status) == 'shipped') $statusClass = 'status-shipped';

                    $photo = trim($ord['profile_photo'] ?? '');
                    $image_path = !empty($photo) ? ("../" . ltrim($photo, '/')) : '';
            ?>
            <div class="order-row">
              <div class="customer-info">
                <?php if (!empty($image_path)): ?>
                  <img src="<?php echo htmlspecialchars($image_path); ?>" alt="User" style="width:32px; height:32px; border-radius:50%; object-fit:cover;">
                <?php else: ?>
                  <span class="admin-avatar-icon" style="width:32px; height:32px; font-size:0.95rem;"><i class="bi bi-person-fill"></i></span>
                <?php endif; ?>
                <span class="customer-name ms-2"><?php echo htmlspecialchars($ord['customer_name'] ?? 'Guest'); ?></span>
              </div>
              <div class="order-product">
                <div>
                  <div class="order-p-title">Order #<?php echo $ord['id']; ?></div>
                  <div class="order-p-sub">₹<?php echo number_format($ord['total_amount'], 2); ?> Total</div>
                </div>
              </div>
              <div><span class="status-pill <?php echo $statusClass; ?>"><?php echo ucfirst($order_status); ?></span></div>
            </div>
            <?php 
                }
            } else {
                echo '<p class="text-muted small py-2">No recent orders found.</p>';
            }
            ?>
          </div>
        </div>

        <!-- Inventory Snapshot Chart -->
        <div class="organic-card inventory-card">
          <div class="card-header-flex">
            <div>
              <h3 class="font-serif">Inventory Snapshot</h3>
              <span class="text-muted fs-7">Active Stock Status</span>
            </div>
          </div>
          <div class="chart-box mt-auto">
            <canvas id="inventoryChart"></canvas>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>

<!-- ALL BEST-SELLING ITEMS BOOTSTRAP MODAL -->
<div class="modal fade" id="allBestSellingModal" tabindex="-1" aria-labelledby="allBestSellingModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; background-color: var(--bg-card);">
      <div class="modal-header border-0 pb-0 px-4 pt-4">
        <h5 class="modal-title font-serif fw-bold text-dark" id="allBestSellingModalLabel">
          <i class="bi bi-fire text-warning me-2"></i> All Best-Selling Products
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body px-4 py-3" style="max-height: 400px; overflow-y: auto;">
        <div class="table-responsive">
          <table class="table align-middle">
            <thead>
              <tr class="text-muted small uppercase">
                <th>Image</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th class="text-end">Total Sold</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              if ($all_menu_res && mysqli_num_rows($all_menu_res) > 0) {
                  while($row_all = mysqli_fetch_assoc($all_menu_res)) {
                      $img_f = !empty($row_all['image_url']) ? $row_all['image_url'] : (!empty($row_all['image']) ? $row_all['image'] : '');
                      if (!empty($img_f)) {
                          $img_path_modal = (strpos($img_f, 'http') === 0) ? $img_f : "../uploads/" . $img_f;
                      } else {
                          $img_path_modal = "https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=150&q=80";
                      }
              ?>
              <tr>
                <td><img src="<?php echo htmlspecialchars($img_path_modal); ?>" alt="" style="width: 42px; height: 42px; border-radius: 10px; object-fit: cover;"></td>
                <td class="fw-bold text-dark"><?php echo htmlspecialchars($row_all['title']); ?></td>
                <td><span class="badge bg-secondary-subtle text-dark"><?php echo htmlspecialchars($row_all['category']); ?></span></td>
                <td class="fw-bold text-success">₹<?php echo number_format($row_all['price'], 2); ?></td>
                <td class="text-end fw-bold text-primary"><?php echo $row_all['total_sold']; ?> Units</td>
              </tr>
              <?php 
                  }
              } else {
                  echo '<tr><td colspan="5" class="text-center text-muted py-3">No sales data available.</td></tr>';
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer border-0 px-4 pb-4 pt-0">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal" style="background-color: var(--accent-brown); color: #FAF6F0; border: none; font-weight: 600;">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
  function updateTime() {
    const now = new Date();
    let hours = now.getHours();
    const minutes = now.getMinutes().toString().padStart(2, '0');
    const ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12;
    hours = hours ? hours : 12;
    const timeEl = document.getElementById('live-time');
    if(timeEl) timeEl.innerText = `${hours}:${minutes} ${ampm}`;
  }
  setInterval(updateTime, 1000);
  updateTime();

  document.addEventListener("DOMContentLoaded", function () {
    const ctxOverview = document.getElementById('orderOverviewChart').getContext('2d');
    const gradient = ctxOverview.createLinearGradient(0, 0, 0, 160);
    gradient.addColorStop(0, 'rgba(180, 160, 140, 0.35)');
    gradient.addColorStop(1, 'rgba(244, 239, 234, 0.0)');

    new Chart(ctxOverview, {
      type: 'line',
      data: {
        labels: <?php echo json_encode($dash_labels); ?>,
        datasets: [{
          data: <?php echo json_encode($dash_data); ?>,
          borderColor: '#2C221E',
          borderWidth: 2.2,
          tension: 0.45,
          fill: true,
          backgroundColor: gradient,
          pointBackgroundColor: '#2C221E',
          pointRadius: 4
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          x: { grid: { display: false }, ticks: { color: '#8C827A', font: { size: 10 } } },
          y: { 
            beginAtZero: true, 
            ticks: { stepSize: 1, color: '#8C827A', font: { size: 10 } }, 
            grid: { color: 'rgba(185, 170, 155, 0.15)' } 
          }
        }
      }
    });

    const ctxInventory = document.getElementById('inventoryChart').getContext('2d');
    new Chart(ctxInventory, {
      type: 'bar',
      data: {
        labels: ['Coffee', 'Milk', 'Beans', 'Syrup', 'Pastry', 'Tea'],
        datasets: [
          { type: 'line', data: [40, 55, 45, 75, 40, 50], borderColor: '#C5A059', borderWidth: 2, tension: 0.4, pointRadius: 0 },
          { type: 'bar', data: [65, 80, 55, 95, 70, 60], backgroundColor: (ctx) => ctx.dataIndex === 3 ? '#2C221E' : '#E8DFD5', borderRadius: 12, barThickness: 16 }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { x: { display: false }, y: { display: false } }
      }
    });
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>