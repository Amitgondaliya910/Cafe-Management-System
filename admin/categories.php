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

// જો લોગઆઉਟ કરવું હોય
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: ../auth/login.php");
    exit;
}

// 🌟 AJAX / POST: હોમપેજ ફીચર સ્ટેટસ (Show on Home) અને હોમ ડેટા અપડેટ કરવા માટે
if (isset($_POST['update_home_category'])) {
    $cat_id = intval($_POST['cat_id']);
    $show_on_home = intval($_POST['show_on_home']);
    $display_title = mysqli_real_escape_string($conn, $_POST['display_title']);
    $image_url = mysqli_real_escape_string($conn, $_POST['image_url']);

    $up_q = "UPDATE categories SET show_on_home = $show_on_home, display_title = '$display_title', image_url = '$image_url' WHERE id = $cat_id";
    if (mysqli_query($conn, $up_q)) {
        $success_msg = "Home category settings updated successfully!";
    } else {
        $error_msg = "Error updating settings: " . mysqli_error($conn);
    }
}

// 🌟 AJAX રિક્વેસ્ટ: માત્ર ટૉગલ સ્વિચ ઓન/ઑફ કરવા માટે
if (isset($_POST['toggle_home_status'])) {
    $c_id = intval($_POST['cat_id']);
    $status = intval($_POST['status']);
    
    $up_status = mysqli_query($conn, "UPDATE categories SET show_on_home = $status WHERE id = $c_id");
    if ($up_status) {
        echo "success";
    } else {
        echo "error";
    }
    exit();
}

// નવી કેટેગરી ઉમેરવાની લોજિક
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $cat_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    if (!empty($cat_name)) {
        $check = mysqli_query($conn, "SELECT id FROM categories WHERE category_name = '$cat_name'");
        if (mysqli_num_rows($check) > 0) {
            $error_msg = "This category already exists!";
        } else {
            $insert = mysqli_query($conn, "INSERT INTO categories (category_name, description, status) VALUES ('$cat_name', '$description', 'active')");
            if ($insert) {
                $success_msg = "Category added successfully!";
            } else {
                $error_msg = "Error: " . mysqli_error($conn);
            }
        }
    } else {
        $error_msg = "Category name cannot be empty!";
    }
}

// કેટેગરી ડીલીટ કરવાની લોજિક
if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM categories WHERE id = $del_id");
    $success_msg = "Category deleted successfully!";
    header("Refresh: 1; URL=categories.php");
}

// બધી કેટેગરી ફેચ કરવી
$categories_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Manage Categories</title>
  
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
    .organic-card:hover { box-shadow: 0 4px 8px rgba(0,0,0,0.3); cursor: default !important; }
    #headercard:hover { transform: none !important; box-shadow: var(--shadow-soft) !important; cursor: default !important; background-color: var(--bg-card) !important; }

    /* Form Controls */
    .form-control {
      background-color: #EFE8DF; border: 1px solid var(--border-subtle); border-radius: 14px; padding: 0.6rem 1rem; color: var(--accent-brown); font-size: 0.85rem;
    }
    .form-control:focus { background-color: #FAF6F0; border-color: var(--accent-gold); box-shadow: 0 0 0 2px rgba(197, 160, 89, 0.2); }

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
  <?php $admin_page_title = 'Category Management'; include 'admin_header.php'; ?>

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

      <!-- Add New Category Form -->
      <div class="organic-card mb-4">
        <h3 class="font-serif fw-bold mb-3 fs-5">Add New Category</h3>
        <form action="" method="POST" class="row g-3">
          <div class="col-md-5">
            <label class="form-label small fw-bold">Category Name</label>
            <input type="text" name="category_name" class="form-control" placeholder="e.g. Sandwiches" required>
          </div>
          <div class="col-md-5">
            <label class="form-label small fw-bold">Description (Optional)</label>
            <input type="text" name="description" class="form-control" placeholder="Short description...">
          </div>
          <div class="col-md-2 d-flex align-items-end">
            <button type="submit" name="add_category" class="btn btn-luxury w-100"><i class="bi bi-plus-lg me-1"></i> Add</button>
          </div>
        </form>
      </div>

      <!-- Existing Categories List Table -->
      <div class="organic-card">
        <h3 class="font-serif fw-bold mb-3 fs-5">Existing Categories</h3>
        
        <div class="table-responsive">
          <table class="table table-custom align-middle">
            <thead>
              <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Description</th>
                <th>Show on Homepage</th>
                <th>Status</th>
                <th class="text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              if ($categories_result && mysqli_num_rows($categories_result) > 0) {
                  while($row = mysqli_fetch_assoc($categories_result)) {
                      $is_on_home = (isset($row['show_on_home']) && $row['show_on_home'] == 1);
              ?>
              <tr>
                <td class="fw-bold text-muted">#<?php echo $row['id']; ?></td>
                <td class="fw-bold"><?php echo htmlspecialchars($row['category_name']); ?></td>
                <td class="text-muted small"><?php echo !empty($row['description']) ? htmlspecialchars($row['description']) : '-'; ?></td>
                <td>
                    <!-- 🌟 Toggle Switch for Homepage Display -->
                    <div class="d-flex align-items-center gap-2">
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input home-toggle-switch" type="checkbox" role="switch" 
                                   id="catToggle_<?php echo $row['id']; ?>" 
                                   data-cat-id="<?php echo $row['id']; ?>" 
                                   data-cat-name="<?php echo htmlspecialchars($row['category_name']); ?>"
                                   data-display-title="<?php echo htmlspecialchars($row['display_title'] ?? $row['category_name']); ?>"
                                   data-image-url="<?php echo htmlspecialchars($row['image_url'] ?? ''); ?>"
                                   <?php echo $is_on_home ? 'checked' : ''; ?> 
                                   style="cursor: pointer; width: 2.5em; height: 1.25em;">
                            <label class="form-check-label small fw-semibold ms-1" for="catToggle_<?php echo $row['id']; ?>" id="label_<?php echo $row['id']; ?>">
                                <?php echo $is_on_home ? '<span class="text-success">Active on Home</span>' : '<span class="text-muted">Hidden</span>'; ?>
                            </label>
                        </div>
                        
                        <!-- 🌟 Edit Button to modify Title & Image anytime -->
                        <?php if ($is_on_home): ?>
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle p-1 edit-home-btn" 
                                    data-cat-id="<?php echo $row['id']; ?>" 
                                    data-cat-name="<?php echo htmlspecialchars($row['category_name']); ?>"
                                    data-display-title="<?php echo htmlspecialchars($row['display_title'] ?? $row['category_name']); ?>"
                                    data-image-url="<?php echo htmlspecialchars($row['image_url'] ?? ''); ?>"
                                    title="Edit Homepage Details" style="width: 28px; height: 28px; font-size: 0.75rem;">
                                <i class="bi bi-pencil-fill"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </td>
                <td><span class="badge bg-success opacity-75"><?php echo ucfirst($row['status']); ?></span></td>
                <td class="text-end">
                  <a href="categories.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Are you sure you want to delete this category?');">
                    <i class="bi bi-trash"></i> Delete
                  </a>
                </td>
              </tr>
              <?php 
                  }
              } else {
                  echo '<tr><td colspan="6" class="text-center text-muted py-4">No categories found. Add your first category above!</td></tr>';
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>
</div>

<!-- 🌟 Category Details & Image Form Modal -->
<div class="modal fade" id="categoryHomeModal" tabindex="-1" aria-labelledby="categoryHomeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow-lg" style="background-color: var(--bg-card); padding: 1rem;">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title font-serif fw-bold" id="categoryHomeModalLabel"><i class="bi bi-images text-warning me-2"></i> Configure Homepage Category</h5>
        <button type="button" class="modal-close-btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="categories.php" method="POST">
          <div class="modal-body py-3">
              <input type="hidden" name="update_home_category" value="1">
              <input type="hidden" name="cat_id" id="modalCatId">
              <input type="hidden" name="show_on_home" id="modalShowStatus" value="1">

              <div class="mb-3">
                  <label class="form-label small fw-bold">Category Name (Original)</label>
                  <input type="text" id="modalCatName" class="form-control bg-light" readonly>
              </div>

              <div class="mb-3">
                  <label class="form-label small fw-bold">Display Title (Shown on Card)</label>
                  <input type="text" name="display_title" id="modalDisplayTitle" class="form-control" placeholder="e.g. Artisanal Coffee" required>
                  <small class="text-muted" style="font-size: 0.75rem;">This title will be rendered inside the card on the homepage.</small>
              </div>

              <div class="mb-3">
                  <label class="form-label small fw-bold">Image Source (Local Folder or CDN Link)</label>
                  <input type="text" name="image_url" id="modalImageUrl" class="form-control" placeholder="assets/images/find_your_favorite/coffee.jpg or https://..." required>
                  <small class="text-muted" style="font-size: 0.75rem;">Place images in <code class="text-dark">assets/images/find_your_favorite/</code> folder.</small>
              </div>
          </div>
          <div class="modal-footer border-0 pt-0 justify-content-between">
              <button type="button" class="btn btn-secondary rounded-pill px-4" id="cancelModalBtn" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-luxury rounded-pill px-4">Save & Publish</button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  let currentToggleElement = null;
  const categoryModalElem = document.getElementById('categoryHomeModal');
  const myCategoryModal = new bootstrap.Modal(categoryModalElem);

  document.querySelectorAll('.home-toggle-switch').forEach(toggle => {
      toggle.addEventListener('change', function(e) {
          currentToggleElement = this;
          const catId = this.getAttribute('data-cat-id');
          const catName = this.getAttribute('data-cat-name');
          const displayTitle = this.getAttribute('data-display-title');
          const imageUrl = this.getAttribute('data-image-url');

          if (this.checked) {
              // 🌟 When switched ON: Open Modal to fill Title & Image
              document.getElementById('modalCatId').value = catId;
              document.getElementById('modalCatName').value = catName;
              document.getElementById('modalDisplayTitle').value = displayTitle || catName;
              document.getElementById('modalImageUrl').value = imageUrl;
              document.getElementById('modalShowStatus').value = '1';

              myCategoryModal.show();
          } else {
              // 🌟 When switched OFF: Instantly update DB via AJAX without modal
              updateCategoryHomeStatus(catId, 0, this);
          }
      });
  });

  // 🌟 Edit button click handler to open modal with existing details
  document.querySelectorAll('.edit-home-btn').forEach(btn => {
      btn.addEventListener('click', function() {
          const catId = this.getAttribute('data-cat-id');
          const catName = this.getAttribute('data-cat-name');
          const displayTitle = this.getAttribute('data-display-title');
          const imageUrl = this.getAttribute('data-image-url');

          document.getElementById('modalCatId').value = catId;
          document.getElementById('modalCatName').value = catName;
          document.getElementById('modalDisplayTitle').value = displayTitle || catName;
          document.getElementById('modalImageUrl').value = imageUrl;
          document.getElementById('modalShowStatus').value = '1';

          myCategoryModal.show();
      });
  });

  // If modal is closed via Cancel or Close button without saving, revert the toggle if it was freshly switched on
  document.querySelectorAll('.modal-close-btn, #cancelModalBtn').forEach(btn => {
      btn.addEventListener('click', function() {
          if (currentToggleElement && currentToggleElement.checked && !currentToggleElement.getAttribute('data-already-active')) {
              currentToggleElement.checked = false;
              document.getElementById('label_' + currentToggleElement.getAttribute('data-cat-id')).innerHTML = '<span class="text-muted">Hidden</span>';
          }
          currentToggleElement = null;
      });
  });

  function updateCategoryHomeStatus(catId, status, toggleElem) {
      const formData = new URLSearchParams();
      formData.append('toggle_home_status', '1');
      formData.append('cat_id', catId);
      formData.append('status', status);

      fetch('categories.php', {
          method: 'POST',
          body: formData
      })
      .then(response => response.text())
      .then(res => {
          const lbl = document.getElementById('label_' + catId);
          if (res.trim() === 'success') {
              if (status === 1) {
                  lbl.innerHTML = '<span class="text-success">Active on Home</span>';
              } else {
                  lbl.innerHTML = '<span class="text-muted">Hidden</span>';
              }
          } else {
              alert('Failed to update status.');
              if(toggleElem) toggleElem.checked = !status;
          }
      })
      .catch(err => {
          console.error(err);
      });
  }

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