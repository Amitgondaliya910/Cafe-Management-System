<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

// સ્ટાફ ઓથોરિટી ચેક
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'staff') {
    header("Location: ../auth/login.php");
    exit;
}

// જો લોગઆઉટ કરવું હોય
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: ../auth/login.php");
    exit;
}

// Staff details from session
$staffName = $_SESSION['username'] ?? ($_SESSION['name'] ?? 'Barista Staff');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Profile & Help - Cafe Premium</title>
    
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

        /* Header Bar */
        .header-bar {
          display: flex;
          align-items: center;
          justify-content: space-between;
          padding: 0.5rem 0.5rem 1.25rem 0.5rem;
        }

        .brand-logo {
          font-family: var(--font-serif);
          font-weight: 800;
          letter-spacing: 0.08em;
          font-size: 1.15rem;
          text-transform: uppercase;
          color: var(--accent-brown);
        }

        .page-title {
          font-family: var(--font-serif);
          font-size: 1.5rem;
          font-weight: 700;
          margin-left: 2rem;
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
          padding: 1.8rem;
          box-shadow: var(--shadow-soft);
          border: 1px solid var(--border-subtle);
        }

        /* Staff Avatar & Profile */
        .profile-avatar-container {
            position: relative;
            display: inline-block;
        }

        .profile-avatar {
            width: 90px;
            height: 90px;
            background: #EFE8DF;
            color: var(--accent-brown);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            border: 2px solid var(--accent-gold);
            box-shadow: 0 4px 15px rgba(197, 160, 89, 0.15);
        }

        .online-status-dot {
            width: 14px;
            height: 14px;
            background-color: #2E6B34;
            border: 2px solid var(--bg-card);
            border-radius: 50%;
            position: absolute;
            bottom: 4px;
            right: 4px;
        }

        /* Help Accordion */
        .accordion-item {
            background-color: var(--bg-card-inner);
            border: 1px solid var(--border-subtle);
            border-radius: 14px !important;
            margin-bottom: 0.8rem;
            overflow: hidden;
        }

        .accordion-button {
            background-color: var(--bg-card-inner);
            color: var(--accent-brown);
            font-weight: 600;
            font-size: 0.92rem;
            box-shadow: none !important;
            padding: 1rem 1.2rem;
        }

        .accordion-button:not(.collapsed) {
            background-color: var(--bg-card-alt);
            color: var(--accent-brown);
        }

        .accordion-button::after {
            filter: none;
        }

        .accordion-body {
            color: var(--accent-muted);
            font-size: 0.88rem;
            line-height: 1.6;
        }

        /* Emergency Cards */
        .support-contact-card {
            background: #EFE8DF;
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            padding: 1.2rem;
        }

        /* Logout Button */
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
        .btn-logout-custom:hover {
          background-color: #C94A4A;
          color: #FFF;
        }
    </style>
</head>
<body>

<div class="dashboard-wrapper">
    <!-- Header Bar -->
    <header class="header-bar">
        <div class="d-flex align-items-center">
            <div class="brand-logo">Cafe Premium</div>
            <div class="page-title">Staff Profile & Help Hub</div>
        </div>
        <div>
            <a href="help.php?action=logout" class="btn-logout-custom">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </header>

    <!-- Dashboard Layout -->
    <div class="dashboard-layout">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <ul class="nav-list">
                <li><a href="s_dashboard.php" class="nav-item-link"><i class="bi bi-grid-fill"></i><span>Tables</span></a></li>
                <li><a href="manage_orders.php" class="nav-item-link"><i class="bi bi-receipt"></i><span>Orders</span></a></li>
            </ul>
            <ul class="nav-list mt-auto">
                <li><a href="help.php" class="nav-item-link active"><i class="bi bi-question-circle"></i><span>Help</span></a></li>
                <li><a href="help.php?action=logout" class="nav-item-link text-danger"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a></li>
            </ul>
        </aside>

        <!-- Main Workspace -->
        <main class="main-workspace">
            <div class="row g-4">
                
                <!-- Staff Profile Identity Card -->
                <div class="col-lg-4">
                    <div class="organic-card text-center h-100">
                        <div class="profile-avatar-container mb-3">
                            <div class="profile-avatar mx-auto">
                                <i class="bi bi-person-circle"></i>
                            </div>
                            <span class="online-status-dot" title="Active Staff Session"></span>
                        </div>

                        <h4 class="fw-bold mb-1" style="font-family: var(--font-serif); color: var(--accent-brown);"><?php echo htmlspecialchars($staffName); ?></h4>
                        <span class="badge px-3 py-2 rounded-pill fw-bold text-uppercase mb-3" style="background: #EFE8DF; color: var(--accent-brown); border: 1px solid var(--border-subtle); font-size: 0.72rem;">
                            <i class="bi bi-shield-check me-1"></i> Staff Member
                        </span>

                        <hr style="border-color: var(--border-subtle);" class="my-3">

                        <div class="text-start small">
                            <div class="d-flex justify-content-between py-2 border-bottom border-secondary border-opacity-10">
                                <span class="text-muted">Access Level:</span>
                                <span class="fw-semibold text-dark">Floor & Order Ops</span>
                            </div>
                            <div class="d-flex justify-content-between py-2 border-bottom border-secondary border-opacity-10">
                                <span class="text-muted">Shift Status:</span>
                                <span class="fw-semibold" style="color: #2E6B34;"><i class="bi bi-check-circle-fill me-1"></i> Active Shift</span>
                            </div>
                            <div class="d-flex justify-content-between py-2">
                                <span class="text-muted">Portal System:</span>
                                <span class="fw-semibold text-warning" style="color: var(--accent-gold) !important;">Cafe Premium v2.4</span>
                            </div>
                        </div>

                        <div class="support-contact-card mt-4 text-start">
                            <h6 class="fw-bold mb-2" style="color: var(--accent-brown);"><i class="bi bi-telephone-outbound me-2 text-warning"></i>Emergency Assistance</h6>
                            <p class="text-muted small mb-1">Kitchen Hotline: <b>Ext. 104</b></p>
                            <p class="text-muted small m-0">Floor Manager: <b>Ext. 101</b></p>
                        </div>
                    </div>
                </div>

                <!-- Staff Help & Operations Guide -->
                <div class="col-lg-8">
                    <div class="organic-card">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-question-circle-fill fs-4 text-warning" style="color: var(--accent-gold) !important;"></i>
                            <h4 class="fw-bold m-0" style="font-family: var(--font-serif); color: var(--accent-brown);">Staff Operational Guide & FAQ</h4>
                        </div>
                        <p class="text-muted small mb-4">Quick instructions for staff members on managing cafe table seating and live customer orders.</p>

                        <div class="accordion" id="staffHelpAccordion">
                            
                            <!-- FAQ 1 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#helpOne">
                                        <i class="fa-solid fa-chair me-2.5 text-warning" style="color: var(--accent-gold) !important;"></i> How do I update Table Status?
                                    </button>
                                </h2>
                                <div id="helpOne" class="accordion-collapse collapse show" data-bs-parent="#staffHelpAccordion">
                                    <div class="accordion-body">
                                        Go to <a href="s_dashboard.php" class="text-decoration-none fw-bold" style="color: var(--accent-gold);">Manage Tables</a>. Find the table card, choose the updated status (🟢 <b>Available</b>, 🔴 <b>Occupied</b>, or 🟡 <b>Reserved</b>) from the dropdown select list, and click <b>Update</b> to instantly sync table availability across the cafe.
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ 2 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#helpTwo">
                                        <i class="fa-solid fa-receipt me-2.5 text-warning" style="color: var(--accent-gold) !important;"></i> How do I process Live Orders?
                                    </button>
                                </h2>
                                <div id="helpTwo" class="accordion-collapse collapse" data-bs-parent="#staffHelpAccordion">
                                    <div class="accordion-body">
                                        Navigate to <a href="manage_orders.php" class="text-decoration-none fw-bold" style="color: var(--accent-gold);">Live Orders</a>. New customer orders start as <b>Pending</b>. When the kitchen begins preparation, change status to <b>Preparing ☕</b>. Once served to the customer table/tag, select <b>Completed ✅</b> and hit <b>Save</b>.
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ 3 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#helpThree">
                                        <i class="fa-solid fa-triangle-exclamation me-2.5 text-warning" style="color: var(--accent-gold) !important;"></i> What to do if an order is cancelled?
                                    </button>
                                </h2>
                                <div id="helpThree" class="accordion-collapse collapse" data-bs-parent="#staffHelpAccordion">
                                    <div class="accordion-body">
                                        If a customer requests cancellation before preparation starts, select <b>Cancelled ❌</b> in the status dropdown under <a href="manage_orders.php" class="text-decoration-none fw-bold" style="color: var(--accent-gold);">Live Orders</a> and inform the kitchen staff immediately.
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ 4 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#helpFour">
                                        <i class="fa-solid fa-lock me-2.5 text-warning" style="color: var(--accent-gold) !important;"></i> Security & Shift Handover
                                    </button>
                                </h2>
                                <div id="helpFour" class="accordion-collapse collapse" data-bs-parent="#staffHelpAccordion">
                                    <div class="accordion-body">
                                        Always log out of your staff account at the end of your shift by clicking the <b>Logout</b> button. Do not share your staff credentials with unauthorized personnel.
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>