<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

// 🟢 જો સ્ટાફ તરીકે લૉગિન ન થયા હોય તો લૉગિન પેજ પર રીડાયરેક્ટ કરો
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

// 📋 ટેબલ સ્ટેટસ અપડેટ કરવાની લૉજિક
$successMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_table'])) {
    $tableId = intval($_POST['table_id']);
    $newStatus = mysqli_real_escape_string($conn, $_POST['status']);
    
    $updateQuery = "UPDATE cafe_tables SET status='$newStatus' WHERE id='$tableId'";
    if (mysqli_query($conn, $updateQuery)) {
        $successMsg = "Table status updated successfully! ☕";
    }
}

$tablesResult = mysqli_query($conn, "SELECT * FROM cafe_tables ORDER BY id ASC");

// 📊 Status Overview Counters
$tables = [];
$totalCount = 0;
$availCount = 0;
$occupiedCount = 0;
$reservedCount = 0;

if ($tablesResult && mysqli_num_rows($tablesResult) > 0) {
    while ($row = mysqli_fetch_assoc($tablesResult)) {
        $tables[] = $row;
        $totalCount++;
        if ($row['status'] === 'available') {
            $availCount++;
        } elseif ($row['status'] === 'occupied') {
            $occupiedCount++;
        } elseif ($row['status'] === 'reserved') {
            $reservedCount++;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - Cafe Premium</title>
    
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
        /* Stats Cards */
        .stat-pill-card {
          background: var(--bg-card);
          border: 1px solid var(--border-subtle);
          border-radius: 20px;
          padding: 1.2rem;
          display: flex;
          align-items: center;
          justify-content: space-between;
          box-shadow: var(--shadow-soft);
          transition: all 0.25s ease;
        }

        .stat-pill-card:hover {
          transform: translateY(-2px);
          border-color: var(--accent-gold);
        }

        .stat-icon {
          width: 45px;
          height: 45px;
          border-radius: 14px;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 1.2rem;
        }

        /* Table Card Layout */
        .table-management-card {
          background: var(--bg-card-inner);
          border: 1px solid var(--border-subtle);
          border-radius: 20px;
          padding: 1.5rem;
          box-shadow: 0 2px 5px rgba(0,0,0,0.02);
          transition: transform 0.2s;
        }
        .table-management-card:hover {
          transform: scale(1.01);
        }

        .table-title {
          font-family: var(--font-serif);
          font-size: 1.25rem;
          font-weight: 700;
          color: var(--accent-brown);
        }

        .seat-badge {
          background-color: #EFE8DF;
          color: var(--accent-brown);
          border: 1px solid var(--border-subtle);
          padding: 0.3rem 0.7rem;
          border-radius: 10px;
          font-size: 0.78rem;
          font-weight: 600;
        }

        /* Status Badges */
        .status-badge-custom {
          padding: 0.35rem 0.8rem;
          border-radius: 30px;
          font-size: 0.72rem;
          font-weight: 700;
          letter-spacing: 0.5px;
          text-transform: uppercase;
          display: inline-flex;
          align-items: center;
          gap: 6px;
        }

        .badge-avail { background-color: #E3EDE0; color: #2E6B34; border: 1px solid rgba(46, 107, 52, 0.2); }
        .badge-occ { background-color: #FDE8E8; color: #C94A4A; border: 1px solid rgba(201, 74, 74, 0.2); }
        .badge-res { background-color: #FEF3E2; color: #B45309; border: 1px solid rgba(180, 83, 9, 0.2); }

        .status-dot { width: 7px; height: 7px; border-radius: 50%; display: inline-block; }
        .dot-avail { background-color: #2E6B34; }
        .dot-occ { background-color: #C94A4A; }
        .dot-res { background-color: #B45309; }

        /* Custom Form Controls */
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

        .btn-update-gold {
          background-color: var(--accent-brown);
          color: #FAF6F0;
          font-weight: 600;
          font-size: 0.83rem;
          border-radius: 0 14px 14px 0 !important;
          padding: 0.6rem 1.2rem;
          border: none;
          transition: all 0.25s ease;
        }

        .btn-update-gold:hover {
          background-color: #3D302B;
          color: #FFF;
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
          margin-left: 15px;
        }
        .btn-logout-custom:hover {
          background-color: #C94A4A;
          color: #FFF;
        }

        .custom-dropdown-option {
    cursor: pointer;
    font-size: 0.85rem;
    transition: background 0.2s;
  }
  .custom-dropdown-option:hover {
    background-color: #EFE7DD !important;
  }
    </style>
</head>
<body>

<div class="dashboard-wrapper">
    <?php $staff_page_title = 'Staff Dashboard'; include 'staff_header.php'; ?>

    <!-- Dashboard Body -->
    <div class="dashboard-layout">
        <?php include 'staff_sidebar.php'; ?>

        <!-- Main Workspace -->
        <main class="main-workspace">

            <!-- Alert Notification -->
            <?php if (!empty($successMsg)): ?>
                <div class="alert alert-success py-2 rounded-4 border-0 mb-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?php echo $successMsg; ?>
                </div>
            <?php endif; ?>

            <!-- Stats Overview Counters -->
            <div class="row g-3 mb-2">
                <div class="col-lg-3 col-6">
                    <div class="stat-pill-card">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase">Total Tables</div>
                            <div class="fs-4 fw-bold" style="color: var(--accent-brown);"><?php echo $totalCount; ?></div>
                        </div>
                        <div class="stat-icon" style="background: #EFE8DF; color: var(--accent-brown);">
                            <i class="fa-solid fa-chair"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="stat-pill-card">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase">Available</div>
                            <div class="fs-4 fw-bold" style="color: #2E6B34;"><?php echo $availCount; ?></div>
                        </div>
                        <div class="stat-icon" style="background: #E3EDE0; color: #2E6B34;">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="stat-pill-card">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase">Occupied</div>
                            <div class="fs-4 fw-bold" style="color: #C94A4A;"><?php echo $occupiedCount; ?></div>
                        </div>
                        <div class="stat-icon" style="background: #FDE8E8; color: #C94A4A;">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="stat-pill-card">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase">Reserved</div>
                            <div class="fs-4 fw-bold" style="color: #B45309;"><?php echo $reservedCount; ?></div>
                        </div>
                        <div class="stat-icon" style="background: #FEF3E2; color: #B45309;">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tables Grid Section -->
            <div class="organic-card">
                <h3 class="font-serif fw-bold mb-4 fs-5">Cafe Tables Management</h3>

                <div class="row g-3">
                    <?php if (!empty($tables)): ?>
                        <?php foreach ($tables as $tbl): ?>
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="table-management-card">
                                    
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h4 class="table-title mb-1"><?php echo htmlspecialchars($tbl['table_name']); ?></h4>
                                            <span class="seat-badge">
                                                <i class="fa-solid fa-user-group me-1"></i> <?php echo $tbl['seats']; ?> Seats
                                            </span>
                                        </div>
                                        <?php 
                                            $status = strtolower($tbl['status']);
                                            if ($status === 'available') {
                                                $badgeClass = 'badge-avail';
                                                $dotClass = 'dot-avail';
                                            } elseif ($status === 'reserved') {
                                                $badgeClass = 'badge-res';
                                                $dotClass = 'dot-res';
                                            } else {
                                                $badgeClass = 'badge-occ';
                                                $dotClass = 'dot-occ';
                                            }
                                        ?>
                                        <span class="status-badge-custom <?php echo $badgeClass; ?>">
                                            <span class="status-dot <?php echo $dotClass; ?>"></span>
                                            <?php echo htmlspecialchars($status); ?>
                                        </span>
                                    </div>

                                    <!-- Custom Table Status Dropdown Form -->
                                    <form action="" method="POST" class="mt-3">
                                        <input type="hidden" name="table_id" value="<?php echo $tbl['id']; ?>">
                                        <input type="hidden" name="status" id="tableStatusVal_<?php echo $tbl['id']; ?>" value="<?php echo htmlspecialchars($status); ?>">
                                        
                                        <div class="d-flex gap-2">
                                            <div class="custom-dropdown-wrapper flex-grow-1 position-relative">
                                                <div class="custom-dropdown-selected form-select select-dark-custom d-flex justify-content-between align-items-center" onclick="toggleTableDropdown(event, 'tableList_<?php echo $tbl['id']; ?>')">
                                                    <span id="tableStatusText_<?php echo $tbl['id']; ?>">
                                                        <?php 
                                                            if($status === 'available') echo '🟢 Available';
                                                            elseif($status === 'occupied') echo '🔴 Occupied';
                                                            elseif($status === 'reserved') echo '🟡 Reserved';
                                                            else echo ucfirst($status);
                                                        ?>
                                                    </span>
                                                    <i class="bi bi-chevron-down small"></i>
                                                </div>
                                                <div class="custom-dropdown-list shadow-lg" id="tableList_<?php echo $tbl['id']; ?>" style="display: none; position: absolute; top: 105%; left: 0; right: 0; background-color: #FAF6F0; border: 1px solid var(--border-subtle); border-radius: 14px; z-index: 99; padding: 5px;">
                                                    <div class="custom-dropdown-option px-3 py-2 rounded-3 text-dark" onclick="selectTableStatus(<?php echo $tbl['id']; ?>, 'available', '🟢 Available')">🟢 Available</div>
                                                    <div class="custom-dropdown-option px-3 py-2 rounded-3 text-dark" onclick="selectTableStatus(<?php echo $tbl['id']; ?>, 'occupied', '🔴 Occupied')">🔴 Occupied</div>
                                                    <div class="custom-dropdown-option px-3 py-2 rounded-3 text-dark" onclick="selectTableStatus(<?php echo $tbl['id']; ?>, 'reserved', '🟡 Reserved')">🟡 Reserved</div>
                                                </div>
                                            </div>
                                            <button type="submit" name="update_table" class="btn btn-update-gold px-3">
                                                <i class="fa-solid fa-rotate me-1"></i> Update
                                            </button>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center py-5">
                            <div class="p-5 rounded-4" style="background: var(--bg-card-inner); border: 1px dashed var(--border-subtle);">
                                <i class="fa-solid fa-chair text-muted fs-1 mb-3"></i>
                                <h5 class="fw-bold">No Tables Found</h5>
                                <p class="text-muted m-0">No tables were found in the database.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </main>
    </div>
</div>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Auto-Dismiss Alert Script -->
<script>
    setTimeout(function() {
        let alertBox = document.querySelector('.alert');
        if (alertBox) {
            alertBox.style.transition = "opacity 0.5s ease";
            alertBox.style.opacity = "0";
            setTimeout(function() { alertBox.remove(); }, 500); 
        }
    }, 3000);

    // drop down script
  function toggleTableDropdown(e, listId) {
    e.stopPropagation();
   
    document.querySelectorAll('[id^="tableList_"]').forEach(el => {
      if(el.id !== listId) el.style.display = 'none';
    });
    const list = document.getElementById(listId);
    list.style.display = list.style.display === 'block' ? 'none' : 'block';
  }

  function selectTableStatus(tableId, val, text) {
    document.getElementById('tableStatusVal_' + tableId).value = val;
    document.getElementById('tableStatusText_' + tableId).innerText = text;
    document.getElementById('tableList_' + tableId).style.display = 'none';
  }

  
  window.addEventListener('click', function() {
    document.querySelectorAll('[id^="tableList_"]').forEach(el => {
      el.style.display = 'none';
    });
  });

</script>
</body>
</html>