<?php
$staff_current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Shared Staff Sidebar Navigation (Single Logout inside Sidebar only) -->
<aside class="sidebar">
    <ul class="nav-list">
        <li>
            <a href="s_dashboard.php" class="nav-item-link <?php echo ($staff_current_page === 's_dashboard.php') ? 'active' : ''; ?>">
                <i class="bi bi-grid-fill"></i>
                <span>Tables</span>
            </a>
        </li>
        <li>
            <a href="manage_orders.php" class="nav-item-link <?php echo ($staff_current_page === 'manage_orders.php') ? 'active' : ''; ?>">
                <i class="bi bi-receipt"></i>
                <span>Orders</span>
            </a>
        </li>
        <li>
            <a href="order_history.php" class="nav-item-link <?php echo ($staff_current_page === 'order_history.php') ? 'active' : ''; ?>">
                <i class="bi bi-clock-history"></i>
                <span>History</span>
            </a>
        </li>
    </ul>
    <ul class="nav-list mt-auto">
        <li>
            <a href="../auth/logout.php?role=staff" class="nav-item-link text-danger">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</aside>
