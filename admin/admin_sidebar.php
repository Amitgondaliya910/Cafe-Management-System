<?php
$admin_current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Shared Admin Sidebar -->
<aside class="sidebar">
  <ul class="nav-list">
    <li><a href="dashboard.php" class="nav-item-link <?php echo ($admin_current_page === 'dashboard.php') ? 'active' : ''; ?>"><i class="bi bi-grid-fill"></i><span>Dashboard</span></a></li>
    <li><a href="orders.php" class="nav-item-link <?php echo ($admin_current_page === 'orders.php') ? 'active' : ''; ?>"><i class="bi bi-bag"></i><span>Orders</span></a></li>
    <li><a href="catalog.php" class="nav-item-link <?php echo ($admin_current_page === 'catalog.php') ? 'active' : ''; ?>"><i class="bi bi-journal-text"></i><span>Catalog</span></a></li>
    <li><a href="categories.php" class="nav-item-link <?php echo ($admin_current_page === 'categories.php') ? 'active' : ''; ?>"><i class="bi bi-tags"></i><span>Categories</span></a></li>
    <li><a href="customers.php" class="nav-item-link <?php echo ($admin_current_page === 'customers.php') ? 'active' : ''; ?>"><i class="bi bi-people"></i><span>Customers</span></a></li>
    <li><a href="gallery.php" class="nav-item-link <?php echo ($admin_current_page === 'gallery.php') ? 'active' : ''; ?>"><i class="bi bi-images"></i><span>Gallery</span></a></li>
    <li><a href="analytics.php" class="nav-item-link <?php echo ($admin_current_page === 'analytics.php') ? 'active' : ''; ?>"><i class="bi bi-bar-chart-line"></i><span>Analytics</span></a></li>
  </ul>
  <ul class="nav-list mt-auto">
    <li><a href="#" class="nav-item-link"><i class="bi bi-question-circle"></i></a></li>
    <li><a href="#" class="nav-item-link"><i class="bi bi-gear"></i></a></li>
  </ul>
</aside>
