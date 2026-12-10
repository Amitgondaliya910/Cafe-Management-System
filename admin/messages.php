<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

// જો કોઈ મેસેજ પર ક્લિક કરીને 'Read' કર્યો હોય તો સ્ટેટસ અપડેટ કરો
if (isset($_GET['mark_read'])) {
    $msg_id = intval($_GET['mark_read']);
    mysqli_query($conn, "UPDATE contact_messages SET is_read = 1 WHERE id = $msg_id");
    header("Location: messages.php");
    exit();
}

// બધા મેસેજ ડેટાબેઝમાંથી ફેચ કરો
$messages_res = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Contact Messages</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..800;1,400..800&family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="admin_layout.css?v=2.0">
</head>
<body>
<div class="dashboard-wrapper">
  <?php $admin_page_title = 'Contact Messages'; include 'admin_header.php'; ?>

  <div class="dashboard-layout">
    <?php include 'admin_sidebar.php'; ?>

    <main class="main-workspace">
      <div class="organic-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h4 class="font-serif fw-bold mb-0">Customer Contact Messages</h4>
          <a href="dashboard.php" class="btn btn-sm btn-outline-dark rounded-pill px-4">Back to Dashboard</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted small">
                        <th>Status</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject / Message</th>
                        <th>Date</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($messages_res && mysqli_num_rows($messages_res) > 0): ?>
                        <?php while ($msg = mysqli_fetch_assoc($messages_res)): ?>
                            <tr class="<?php echo $msg['is_read'] == 0 ? 'fw-bold bg-white' : ''; ?>">
                                <td>
                                    <?php if ($msg['is_read'] == 0): ?>
                                        <span class="badge bg-danger rounded-pill">Unread</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary rounded-pill">Read</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                <td>
                                    <div class="text-dark"><?php echo htmlspecialchars($msg['subject']); ?></div>
                                    <small class="text-muted"><?php echo htmlspecialchars($msg['message']); ?></small>
                                </td>
                                <td><small><?php echo date('d M Y, H:i', strtotime($msg['created_at'])); ?></small></td>
                                <td class="text-end">
                                    <?php if ($msg['is_read'] == 0): ?>
                                        <a href="messages.php?mark_read=<?php echo $msg['id']; ?>" class="btn btn-sm btn-success rounded-pill px-3">Mark as Read</a>
                                    <?php else: ?>
                                        <span class="text-muted small">Processed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">No messages found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
      </div>
    </main>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>