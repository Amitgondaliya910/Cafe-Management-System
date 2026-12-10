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

$success_msg = '';
$error_msg = '';

// જો લોગઆઉટ કરવું હોય
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: ../auth/login.php");
    exit;
}

// 🌟 નવી ગેલેરી આઇટમ ઉમેરવાની લોજિક
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_gallery'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    $cat = mysqli_real_escape_string($conn, $_POST['cat']);
    $type = mysqli_real_escape_string($conn, $_POST['type'] ?? 'item-standard');

    if (!empty($title) && !empty($image) && !empty($cat)) {
        $insert = mysqli_query($conn, "INSERT INTO gallery (title, image, cat, type) VALUES ('$title', '$image', '$cat', '$type')");
        if ($insert) {
            $success_msg = "Gallery item added successfully!";
        } else {
            $error_msg = "Error: " . mysqli_error($conn);
        }
    } else {
        $error_msg = "Title, Image path, and Category cannot be empty!";
    }
}

// 🌟 ગેલેરી આઇટમ અપડેટ (એડિટ) કરવાની લોજિક
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_gallery'])) {
    $gallery_id = intval($_POST['gallery_id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    $cat = mysqli_real_escape_string($conn, $_POST['cat']);
    $type = mysqli_real_escape_string($conn, $_POST['type'] ?? 'item-standard');

    if (!empty($gallery_id) && !empty($title) && !empty($image) && !empty($cat)) {
        $update_q = "UPDATE gallery SET title = '$title', image = '$image', cat = '$cat', type = '$type' WHERE id = $gallery_id";
        if (mysqli_query($conn, $update_q)) {
            $success_msg = "Gallery item updated successfully!";
        } else {
            $error_msg = "Error updating item: " . mysqli_error($conn);
        }
    } else {
        $error_msg = "All required fields must be filled for update!";
    }
}

// 🌟 ગેલેરી આઇટમ ડીલીટ કરવાની લોજિક
if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM gallery WHERE id = $del_id");
    $success_msg = "Gallery item deleted successfully!";
    header("Refresh: 1; URL=gallery.php");
}

// બધી ગેલેરી આઇટમ્સ ફેચ કરવી
$gallery_result = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Manage Gallery</title>
  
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
    .dashboard-wrapper { max-width: 1440px; margin: 0 auto; background-color: var(--bg-canvas); }

    /* Header Bar Card */
    .header-bar { display: flex; align-items: center; justify-content: space-between; padding: 0; }
    .brand-badge {
      display: inline-flex; align-items: center; gap: 0.5rem; background-color: var(--bg-card-alt); padding: 0.4rem 1rem; border-radius: 50px; border: 1px solid var(--border-subtle);
    }
    .brand-logo { font-family: var(--font-serif); font-weight: 800; letter-spacing: 0.08em; font-size: 1.1rem; text-transform: uppercase; color: var(--accent-brown); }
    .page-title { font-family: var(--font-serif); font-size: 1.55rem; font-weight: 700; margin-left: 1.25rem; color: var(--accent-brown); letter-spacing: -0.01em; }

    /* Dashboard Layout */
    .dashboard-layout { display: flex; gap: 1.25rem; }

    /* Sidebar Navigation */
    .sidebar {
      width: 90px; background-color: var(--bg-card); border-radius: 30px; padding: 1.5rem 0.5rem;
      display: flex; flex-direction: column; align-items: center; justify-content: space-between; box-shadow: var(--shadow-soft); border: 1px solid var(--border-subtle);
    }
    .nav-list { list-style: none; padding: 0; margin: 0; width: 100%; display: flex; flex-direction: column; align-items: center; gap: 1.2rem; }
    .nav-item-link {
      display: flex; flex-direction: column; align-items: center; justify-content: center; text-decoration: none;
      color: var(--accent-muted); font-size: 0.72rem; font-weight: 500; width: 68px; height: 64px; border-radius: 20px; transition: all 0.25s ease;
    }
    .nav-item-link i { font-size: 1.25rem; margin-bottom: 3px; }
    .nav-item-link.active { background-color: var(--bg-card-alt); color: var(--accent-brown); box-shadow: 0 4px 12px rgba(100, 80, 60, 0.08); }
    .nav-item-link:hover:not(.active) { color: var(--accent-brown); background-color: rgba(239, 231, 221, 0.5); }

    /* Main Content */
    .main-workspace { flex: 1; display: flex; flex-direction: column; gap: 1.25rem; }
    .organic-card { background-color: var(--bg-card); border-radius: 26px; padding: 1.5rem; box-shadow: var(--shadow-soft); border: 1px solid var(--border-subtle); }
    #headercard:hover { transform: none !important; box-shadow: var(--shadow-soft) !important; cursor: default !important; background-color: var(--bg-card) !important; }

    /* Form Controls */
    .form-control, .form-select {
      background-color: #EFE8DF; border: 1px solid var(--border-subtle); border-radius: 14px; padding: 0.6rem 1rem; color: var(--accent-brown); font-size: 0.85rem;
    }

    .form-select {
      width: 100%;
      padding: 0.6rem 2.2rem 0.6rem 1rem;
      font-size: 0.88rem;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .form-control:focus, .form-select:focus { background-color: #FAF6F0; border-color: var(--accent-gold); box-shadow: 0 0 0 2px rgba(197, 160, 89, 0.2); }

    /* Luxury Add Button */
    .btn-luxury {
      background-color: var(--accent-brown); color: #FAF6F0; border-radius: 14px; padding: 0.6rem 1.5rem; font-weight: 600; border: 1px solid transparent; transition: all 0.25s ease-in-out;
    }
    .btn-luxury:hover { background-color: #3D302B; color: #ffffff; box-shadow: 0 4px 12px rgba(44, 34, 30, 0.25); transform: translateY(-1px); }

    /* Custom Table */
    .table-custom { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
    .table-custom th { color: var(--accent-muted); font-size: 0.78rem; text-transform: uppercase; font-weight: 600; padding: 0.5rem 1rem; border: none; }
    .table-custom tbody tr { background-color: var(--bg-card-inner); box-shadow: 0 2px 5px rgba(0,0,0,0.02); transition: transform 0.2s; }
    .table-custom tbody tr:hover { transform: scale(1.005); }
    .table-custom td { padding: 0.8rem 1rem; vertical-align: middle; border: none; }
    .table-custom td:first-child { border-top-left-radius: 14px; border-bottom-left-radius: 14px; }
    .table-custom td:last-child { border-top-right-radius: 14px; border-bottom-right-radius: 14px; }
  </style>
  <link rel="stylesheet" href="admin_layout.css?v=2.0">
</head>
<body>

<div class="dashboard-wrapper">
  <?php $admin_page_title = 'Gallery Management'; include 'admin_header.php'; ?>

  <!-- Dashboard Body -->
  <div class="dashboard-layout">
    <?php include 'admin_sidebar.php'; ?>

    <!-- Main Workspace -->
    <main class="main-workspace">
      
      <!-- Alert Messages -->
      <?php if(!empty($success_msg)): ?>
        <div class="alert alert-success py-2 rounded-4" role="alert"><?php echo $success_msg; ?></div>
      <?php endif; ?>
      <?php if(!empty($error_msg)): ?>
        <div class="alert alert-danger py-2 rounded-4" role="alert"><?php echo $error_msg; ?></div>
      <?php endif; ?>

      <!-- Add New Gallery Item Form -->
      <div class="organic-card mb-4">
        <h3 class="font-serif fw-bold mb-3 fs-5">Add New Gallery Image</h3>
        <form action="" method="POST" class="row g-3">
          <div class="col-md-3">
            <label class="form-label small fw-bold">Title</label>
            <input type="text" name="title" class="form-control" placeholder="e.g. Modern Ambience" required>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-bold">Image Path or CDN Link</label>
            <input type="text" name="image" class="form-control" placeholder="assets/images/gallery/img3.jpg or https://..." required>
          </div>
          <div class="col-md-2">
            <label class="form-label small fw-bold">Category (cat)</label>
            <select name="cat" class="form-select" required>
                <option value="coffee">Coffee</option>
                <option value="food">Food</option>
                <option value="desserts">Desserts</option>
                <option value="interior">Interior</option>
                <option value="kitchen">Kitchen</option>
                <option value="events">Events</option>
            </select>
          </div>
          <div class="col-md-1">
            <label class="form-label small fw-bold">Grid Type</label>
            <select name="type" class="form-select">
                <option value="item-standard">Standard</option>
                <option value="item-tall">Tall</option>
                <option value="item-wide">Wide</option>
            </select>
          </div>
          <div class="col-md-2 d-flex align-items-end">
            <button type="submit" name="add_gallery" class="btn btn-luxury w-100"><i class="bi bi-plus-lg me-1"></i> Add</button>
          </div>
        </form>
      </div>

      <!-- Existing Gallery Items Table -->
      <div class="organic-card">
        <h3 class="font-serif fw-bold mb-3 fs-5">Manage Gallery Items</h3>
        
        <div class="table-responsive">
          <table class="table table-custom align-middle">
            <thead>
              <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Category</th>
                <th>Type</th>
                <th class="text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              if ($gallery_result && mysqli_num_rows($gallery_result) > 0) {
                  while($row = mysqli_fetch_assoc($gallery_result)) {
                      $img_raw = trim($row['image'] ?? '');
                      if (!empty($img_raw)) {
                          if (strpos($img_raw, 'http') === 0) {
                              $img_path = $img_raw;
                          } else {
                              $clean_img = ltrim($img_raw, '/');
                              if (strpos($clean_img, 'assets/') === 0) {
                                  $img_path = '../' . $clean_img;
                              } else {
                                  $img_path = '../assets/images/gallery/' . $clean_img;
                              }
                          }
                      } else {
                          $img_path = 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=100&q=80';
                      }
              ?>
              <tr>
                <td>
                    <img src="<?php echo htmlspecialchars($img_path); ?>" alt="" style="width: 50px; height: 50px; border-radius: 10px; object-fit: cover;">
                </td>
                <td class="fw-bold"><?php echo htmlspecialchars($row['title']); ?></td>
                <td><span class="badge bg-secondary-subtle text-dark"><?php echo htmlspecialchars($row['cat']); ?></span></td>
                <td><span class="badge bg-light text-muted border"><?php echo htmlspecialchars($row['type']); ?></span></td>
                <td class="text-end">
                  <!-- 🌟 Edit Button -->
                  <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 me-1 edit-gallery-btn"
                          data-id="<?php echo $row['id']; ?>"
                          data-title="<?php echo htmlspecialchars($row['title']); ?>"
                          data-image="<?php echo htmlspecialchars($row['image']); ?>"
                          data-cat="<?php echo htmlspecialchars($row['cat']); ?>"
                          data-type="<?php echo htmlspecialchars($row['type']); ?>">
                    <i class="bi bi-pencil"></i> Edit
                  </button>

                  <!-- Delete Button -->
                  <a href="gallery.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Are you sure you want to delete this gallery item?');">
                    <i class="bi bi-trash"></i> Delete
                  </a>
                </td>
              </tr>
              <?php 
                  }
              } else {
                  echo '<tr><td colspan="5" class="text-center text-muted py-4">No gallery items found. Add your first image above!</td></tr>';
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>
</div>

<!-- 🌟 Edit Gallery Modal -->
<div class="modal fade" id="editGalleryModal" tabindex="-1" aria-labelledby="editGalleryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow-lg" style="background-color: var(--bg-card); padding: 1rem;">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title font-serif fw-bold" id="editGalleryModalLabel"><i class="bi bi-pencil-square text-warning me-2"></i> Edit Gallery Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="gallery.php" method="POST">
          <div class="modal-body py-3">
              <input type="hidden" name="update_gallery" value="1">
              <input type="hidden" name="gallery_id" id="editGalleryId">

              <div class="mb-3">
                  <label class="form-label small fw-bold">Title</label>
                  <input type="text" name="title" id="editGalleryTitle" class="form-control" required>
              </div>

              <div class="mb-3">
                  <label class="form-label small fw-bold">Image Path or CDN Link</label>
                  <input type="text" name="image" id="editGalleryImage" class="form-control" required>
              </div>

              <div class="mb-3">
                  <label class="form-label small fw-bold">Category (cat)</label>
                  <select name="cat" id="editGalleryCat" class="form-select" required>
                      <option value="coffee">Coffee</option>
                      <option value="food">Food</option>
                      <option value="desserts">Desserts</option>
                      <option value="interior">Interior</option>
                      <option value="kitchen">Kitchen</option>
                      <option value="events">Events</option>
                  </select>
              </div>

              <div class="mb-3">
                  <label class="form-label small fw-bold">Grid Type</label>
                  <select name="type" id="editGalleryType" class="form-select">
                      <option value="item-standard">Standard</option>
                      <option value="item-tall">Tall</option>
                      <option value="item-wide">Wide</option>
                  </select>
              </div>
          </div>
          <div class="modal-footer border-0 pt-0 justify-content-between">
              <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-luxury rounded-pill px-4">Update Changes</button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // 🌟 Edit Modal Data Populating Logic
  const editModalElem = document.getElementById('editGalleryModal');
  const editGalleryModal = new bootstrap.Modal(editModalElem);

  document.querySelectorAll('.edit-gallery-btn').forEach(btn => {
      btn.addEventListener('click', function() {
          document.getElementById('editGalleryId').value = this.getAttribute('data-id');
          document.getElementById('editGalleryTitle').value = this.getAttribute('data-title');
          document.getElementById('editGalleryImage').value = this.getAttribute('data-image');
          document.getElementById('editGalleryCat').value = this.getAttribute('data-cat');
          document.getElementById('editGalleryType').value = this.getAttribute('data-type');

          editGalleryModal.show();
      });
  });

  // Alert message auto fade
  setTimeout(function() {
    let alertBox = document.querySelector('.alert');
    if (alertBox) {
      alertBox.style.transition = "opacity 0.5s ease";
      alertBox.style.opacity = "0";
      setTimeout(function() {
        alertBox.remove();
      }, 500); 
    }
  }, 3000); 
</script>

</body>
</html>