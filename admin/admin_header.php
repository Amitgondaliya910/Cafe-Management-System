<?php
// Shared Admin Top Header Bar (Includes Notification Bell Dropdown, User Icon Avatar, Logout)
$admin_unread_msgs = [];
$admin_unread_count = 0;
if (isset($conn) && $conn) {
    $admin_unread_res = mysqli_query($conn, "SELECT * FROM contact_messages WHERE is_read = 0 ORDER BY created_at DESC");
    if ($admin_unread_res) {
        while ($row = mysqli_fetch_assoc($admin_unread_res)) {
            $admin_unread_msgs[] = $row;
        }
        $admin_unread_count = count($admin_unread_msgs);
    }
}
?>
<!-- Shared Admin Header Bar -->
<header class="header-bar">
  <div class="d-flex align-items-center">
    <div class="brand-badge">
      <i class="bi bi-cup-hot-fill text-warning"></i>
      <span class="brand-logo">Cafe Premium</span>
    </div>
    <div class="page-title"><?php echo htmlspecialchars($admin_page_title ?? 'Admin Panel'); ?></div>
  </div>

  <?php if (!empty($admin_show_search)): ?>
    <div class="search-box">
      <i class="bi bi-search text-muted"></i>
      <input type="text" placeholder="Search products, orders...">
    </div>
  <?php endif; ?>

  <div class="header-actions">
    <div class="dropdown">
      <div class="icon-badge-btn" data-bs-toggle="dropdown" aria-expanded="false" role="button" aria-label="Notifications" title="Contact Messages">
        <i class="bi bi-bell"></i>
        <?php if ($admin_unread_count > 0): ?>
          <span class="badge-pill"><?php echo $admin_unread_count; ?></span>
        <?php endif; ?>
      </div>
      <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2 p-2 rounded-4" style="width: 320px; background-color: var(--bg-card); z-index: 9999;">
        <li class="dropdown-header fw-bold text-dark border-bottom pb-2 d-flex justify-content-between align-items-center">
          <span>Contact Messages</span>
          <span class="badge bg-danger rounded-pill"><?php echo $admin_unread_count; ?> New</span>
        </li>
        <div style="max-height: 280px; overflow-y: auto;">
          <?php if ($admin_unread_count > 0): ?>
            <?php foreach ($admin_unread_msgs as $msg): ?>
              <li>
                <a class="dropdown-item py-2 px-3 rounded-3 text-wrap my-1 border-bottom" href="messages.php?id=<?php echo intval($msg['id']); ?>" style="background-color: #FAF6F0;">
                  <div class="d-flex justify-content-between">
                    <strong class="text-dark small"><?php echo htmlspecialchars($msg['name']); ?></strong>
                    <small class="text-muted" style="font-size: 0.7rem;"><?php echo date('M d, H:i', strtotime($msg['created_at'])); ?></small>
                  </div>
                  <div class="text-muted small text-truncate" style="max-width: 270px;"><?php echo htmlspecialchars($msg['subject'] ?: $msg['message']); ?></div>
                </a>
              </li>
            <?php endforeach; ?>
          <?php else: ?>
            <li class="text-center text-muted small py-3">No new messages</li>
          <?php endif; ?>
        </div>
        <li class="text-center border-top pt-2 mt-1">
          <a class="text-decoration-none fw-bold small text-primary" href="messages.php">View All Messages</a>
        </li>
      </ul>
    </div>

    <!-- Admin User Icon Avatar -->
    <div class="admin-avatar-icon" title="Admin Profile">
      <i class="bi bi-person-fill"></i>
    </div>

    <!-- Logout Button -->
    <a href="../auth/logout.php?role=admin" class="btn-logout-custom">
      <i class="bi bi-box-arrow-right"></i> Logout
    </a>
  </div>
</header>
