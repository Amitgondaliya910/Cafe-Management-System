<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php'; 

$success_msg = '';
$error_msg = '';

// Edit કરવા માટે ડેટા ફેટચ કરવો (Menu Item)
$edit_id = '';
$edit_title = '';
$edit_category = '';
$edit_sub_category = '';
$edit_price = '';
$edit_rating = '4.5';
$edit_availability = 'available';
$edit_image_url = '';
$edit_description = '';
$is_editing = false;

$search_id = $_GET['search_id'] ?? ($_GET['edit_id'] ?? '');

if (!empty($search_id) && !isset($_GET['offer_search_id'])) {
    $edit_id = intval($search_id);
    $edit_res = mysqli_query($conn, "SELECT * FROM menu_items WHERE id = $edit_id");
    if ($edit_res && mysqli_num_rows($edit_res) > 0) {
        $row_edit = mysqli_fetch_assoc($edit_res);
        $edit_title = $row_edit['title'];
        $edit_category = $row_edit['category'];
        $edit_sub_category = $row_edit['sub_category'];
        $edit_price = $row_edit['price'];
        $edit_rating = $row_edit['rating'];
        $edit_availability = $row_edit['availability'];
        $edit_image_url = $row_edit['image_url'];
        $edit_description = $row_edit['description'];
        $is_editing = true;
    } else {
        $error_msg = "Item with ID #{$edit_id} not found!";
    }
}

// 🏷️ Homepage Offer Edit / Search લોજિક
$offer_search_id = $_GET['offer_search_id'] ?? ($_GET['edit_offer_id'] ?? '');
$edit_offer_id = '';
$edit_offer_title = '';
$edit_offer_desc = '';
$edit_offer_discount = '';
$edit_offer_start = '';
$edit_offer_end = '';
$edit_offer_status = 'active';
$edit_offer_day = '';
$edit_offer_img = '';
$is_editing_offer = false;
$selected_offer_items = [];

if (!empty($offer_search_id)) {
    $edit_offer_id = intval($offer_search_id);
    $off_res = mysqli_query($conn, "SELECT * FROM offers WHERE id = $edit_offer_id");
    if ($off_res && mysqli_num_rows($off_res) > 0) {
        $r_off = mysqli_fetch_assoc($off_res);
        $edit_offer_title = $r_off['offer_title'];
        $edit_offer_desc = $r_off['description'];
        $edit_offer_discount = $r_off['discount'];
        $edit_offer_start = $r_off['start_date'];
        $edit_offer_end = $r_off['end_date'];
        $edit_offer_status = $r_off['status'];
        $edit_offer_day = $r_off['day_name'];

        $edit_offer_img = $r_off['img_url'];
        $is_editing_offer = true;

        $oi_res = mysqli_query($conn, "SELECT menu_item_id FROM offer_items WHERE offer_id = $edit_offer_id");
        while ($oi_row = mysqli_fetch_assoc($oi_res)) {
            $m_id = intval($oi_row['menu_item_id']);
            $m_item_q = mysqli_query($conn, "SELECT id, title, image_url FROM menu_items WHERE id = $m_id");
            if ($m_item_q && mysqli_num_rows($m_item_q) > 0) {
                $m_data = mysqli_fetch_assoc($m_item_q);
                $img_raw = trim($m_data['image_url'] ?? '');
                if (!empty($img_raw)) {
                    if (strpos($img_raw, 'http://') === 0 || strpos($img_raw, 'https://') === 0) {
                        $img_p = $img_raw;
                    } else {
                        $clean = ltrim($img_raw, '/');
                        $img_p = (strpos($clean, 'uploads/') === 0) ? "../" . $clean : "../uploads/" . $clean;
                    }
                } else {
                    $img_p = "https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=150&q=80";
                }

                $selected_offer_items[$m_id] = [
                    'title' => $m_data['title'],
                    'img' => $img_p
                ];
            }
        }
    } else {
        $error_msg = "Offer with ID #{$edit_offer_id} not found!";
    }
}

// 🏷️ હોમપેજ માટે નવી ઓફર ઉમેરવાની લોજિક
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_offer'])) {
    $offer_title = mysqli_real_escape_string($conn, $_POST['offer_title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $discount = floatval($_POST['discount']);
    $start_date = !empty($_POST['start_date']) ? mysqli_real_escape_string($conn, $_POST['start_date']) : NULL;
    $end_date = !empty($_POST['end_date']) ? mysqli_real_escape_string($conn, $_POST['end_date']) : NULL;
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $day_name = mysqli_real_escape_string($conn, $_POST['day_name']);

    $raw_img = trim($_POST['img_url'] ?? '');
    $img_url = '';

    if (!empty($raw_img)) {
        if (strpos($raw_img, 'http://') === 0 || strpos($raw_img, 'https://') === 0) {
            $img_url = $raw_img;
        } else {
            $clean = ltrim($raw_img, '/');
            $img_url = (strpos($clean, 'uploads/') === 0) ? $clean : "uploads/" . $clean;
        }
    } else {
        if (isset($_POST['menu_item_ids']) && is_array($_POST['menu_item_ids']) && count($_POST['menu_item_ids']) > 0) {
            $first_m_id = intval($_POST['menu_item_ids'][0]);
            $f_q = mysqli_query($conn, "SELECT image_url FROM menu_items WHERE id = $first_m_id LIMIT 1");
            if ($f_q && mysqli_num_rows($f_q) > 0) {
                $f_res = mysqli_fetch_assoc($f_q);
                $f_img = trim($f_res['image_url'] ?? '');
                if (!empty($f_img)) {
                    if (strpos($f_img, 'http') === 0) {
                        $img_url = $f_img;
                    } else {
                        $clean_f = ltrim($f_img, '/');
                        $img_url = (strpos($clean_f, 'uploads/') === 0) ? $clean_f : "uploads/" . $clean_f;
                    }
                }
            }
        }
    }
    $img_url = mysqli_real_escape_string($conn, $img_url);

    $sd_sql = $start_date ? "'$start_date'" : "NULL";
    $ed_sql = $end_date ? "'$end_date'" : "NULL";
    $dn_sql = !empty($day_name) ? "'$day_name'" : "NULL";

    $insert_offer = "INSERT INTO offers (offer_title, description, discount, start_date, end_date, status, day_name, img_url) 
                     VALUES ('$offer_title', '$description', '$discount', $sd_sql, $ed_sql, '$status', $dn_sql, '$img_url')";

    if (mysqli_query($conn, $insert_offer)) {
        $offer_id = mysqli_insert_id($conn);
        if (isset($_POST['menu_item_ids']) && is_array($_POST['menu_item_ids'])) {
            foreach ($_POST['menu_item_ids'] as $m_id) {
                $m_id = intval($m_id);
                if ($m_id > 0) {
                    mysqli_query($conn, "INSERT INTO offer_items (offer_id, menu_item_id) VALUES ($offer_id, $m_id)");
                }
            }
        }
        $success_msg = "Combo offer added successfully!";
        header("Refresh: 1; URL=catalog.php");
    } else {
        $error_msg = "Error adding offer: " . mysqli_error($conn);
    }
}

// 🏷️ હોમપેજ ઓફર અપડેટ કરવાની લોજિક
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_offer'])) {
    $offer_id = intval($_POST['offer_id']);
    $offer_title = mysqli_real_escape_string($conn, $_POST['offer_title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $discount = floatval($_POST['discount']);
    $start_date = !empty($_POST['start_date']) ? mysqli_real_escape_string($conn, $_POST['start_date']) : NULL;
    $end_date = !empty($_POST['end_date']) ? mysqli_real_escape_string($conn, $_POST['end_date']) : NULL;
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $day_name = mysqli_real_escape_string($conn, $_POST['day_name']);

    $raw_img = trim($_POST['img_url'] ?? '');
    $img_url = '';

    if (!empty($raw_img)) {
        if (strpos($raw_img, 'http://') === 0 || strpos($raw_img, 'https://') === 0) {
            $img_url = $raw_img;
        } else {
            $clean = ltrim($raw_img, '/');
            $img_url = (strpos($clean, 'uploads/') === 0) ? $clean : "uploads/" . $clean;
        }
    } else {
        if (isset($_POST['menu_item_ids']) && is_array($_POST['menu_item_ids']) && count($_POST['menu_item_ids']) > 0) {
            $first_m_id = intval($_POST['menu_item_ids'][0]);
            $f_q = mysqli_query($conn, "SELECT image_url FROM menu_items WHERE id = $first_m_id LIMIT 1");
            if ($f_q && mysqli_num_rows($f_q) > 0) {
                $f_res = mysqli_fetch_assoc($f_q);
                $f_img = trim($f_res['image_url'] ?? '');
                if (!empty($f_img)) {
                    if (strpos($f_img, 'http') === 0) {
                        $img_url = $f_img;
                    } else {
                        $clean_f = ltrim($f_img, '/');
                        $img_url = (strpos($clean_f, 'uploads/') === 0) ? $clean_f : "uploads/" . $clean_f;
                    }
                }
            }
        }
    }
    $img_url = mysqli_real_escape_string($conn, $img_url);

    $sd_sql = $start_date ? "'$start_date'" : "NULL";
    $ed_sql = $end_date ? "'$end_date'" : "NULL";
    $dn_sql = !empty($day_name) ? "'$day_name'" : "NULL";

    $update_offer = "UPDATE offers SET offer_title='$offer_title', description='$description', discount=$discount, start_date=$sd_sql, end_date=$ed_sql, status='$status', day_name=$dn_sql, img_url='$img_url' WHERE id=$offer_id";

    if (mysqli_query($conn, $update_offer)) {
        mysqli_query($conn, "DELETE FROM offer_items WHERE offer_id = $offer_id");
        if (isset($_POST['menu_item_ids']) && is_array($_POST['menu_item_ids'])) {
            foreach ($_POST['menu_item_ids'] as $m_id) {
                $m_id = intval($m_id);
                if ($m_id > 0) {
                    mysqli_query($conn, "INSERT INTO offer_items (offer_id, menu_item_id) VALUES ($offer_id, $m_id)");
                }
            }
        }
        $success_msg = "Offer updated successfully!";
        header("Refresh: 1; URL=catalog.php");
    } else {
        $error_msg = "Error updating offer: " . mysqli_error($conn);
    }
}

// 🏷️ હોમપેજ ઓફર ડિલીટ કરવાની લોજિક
if (isset($_GET['delete_offer_id'])) {
    $del_off_id = intval($_GET['delete_offer_id']);
    mysqli_query($conn, "DELETE FROM offer_items WHERE offer_id = $del_off_id");
    mysqli_query($conn, "DELETE FROM offers WHERE id = $del_off_id");
    $success_msg = "Offer deleted successfully!";
    header("Refresh: 1; URL=catalog.php");
}

// 🛡️ નવી આઇટમ ઉમેરવાની અથવા અપડેટ કરવાની વેલિડેશન અને લોજિક
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_item']))) {
    $category_input = mysqli_real_escape_string($conn, $_POST['category']);
    $sub_category = mysqli_real_escape_string($conn, $_POST['sub_category']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $rating = floatval($_POST['rating']);
    $availability = mysqli_real_escape_string($conn, $_POST['availability']);
    $image_url = trim($_POST['image_text_input'] ?? '');

    // Server-side Validation Checks
    if (empty($title) || empty($category_input) || empty($sub_category) || empty($image_url)) {
        $error_msg = "All fields (except description) are required!";
    } elseif ($price <= 0) {
        $error_msg = "Price must be greater than 0 (Negative or zero values are not allowed)!";
    } elseif ($rating < 1 || $rating > 5) {
        $error_msg = "Rating must be between 1.0 and 5.0!";
    } else {
        $cat_check_query = "SELECT id FROM categories WHERE category_name = '$category_input' LIMIT 1";
        $cat_check_res = mysqli_query($conn, $cat_check_query);

        if ($cat_check_res && mysqli_num_rows($cat_check_res) > 0) {
            $cat_row = mysqli_fetch_assoc($cat_check_res);
            $category_id = $cat_row['id']; 

            $insert_query = "INSERT INTO menu_items (category_id, category, sub_category, title, description, price, rating, image_url, availability) 
                             VALUES ('$category_id', '$category_input', '$sub_category', '$title', '$description', '$price', '$rating', '$image_url', '$availability')";

            if (mysqli_query($conn, $insert_query)) {
                $success_msg = "Menu item added successfully!";
            } else {
                $error_msg = "Error: " . mysqli_error($conn);
            }
        } else {
            $error_msg = "Error: Category '<strong>" . htmlspecialchars($category_input) . "</strong>' does not exist in the categories table!";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_item'])) {
    $category_input = mysqli_real_escape_string($conn, $_POST['category']);
    $sub_category = mysqli_real_escape_string($conn, $_POST['sub_category']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $rating = floatval($_POST['rating']);
    $availability = mysqli_real_escape_string($conn, $_POST['availability']);
    
    $image_url = $_POST['old_image'] ?? '';
    if (!empty($_POST['image_text_input'])) {
        $image_url = mysqli_real_escape_string($conn, $_POST['image_text_input']);
    }

    // Server-side Validation Checks for Update
    if (empty($title) || empty($category_input) || empty($sub_category) || empty($image_url)) {
        $error_msg = "All fields (except description) are required!";
    } elseif ($price <= 0) {
        $error_msg = "Price must be greater than 0!";
    } elseif ($rating < 1 || $rating > 5) {
        $error_msg = "Rating must be between 1.0 and 5.0!";
    } else {
        $cat_check_query = "SELECT id FROM categories WHERE category_name = '$category_input' LIMIT 1";
        $cat_check_res = mysqli_query($conn, $cat_check_query);

        if ($cat_check_res && mysqli_num_rows($cat_check_res) > 0) {
            $cat_row = mysqli_fetch_assoc($cat_check_res);
            $category_id = $cat_row['id']; 

            $item_id = intval($_POST['item_id']);
            $update_query = "UPDATE menu_items SET category_id='$category_id', category='$category_input', sub_category='$sub_category', title='$title', description='$description', price='$price', rating='$rating', image_url='$image_url', availability='$availability' WHERE id=$item_id";

            if (mysqli_query($conn, $update_query)) {
                $success_msg = "Menu item updated successfully!";
                $is_editing = false;
                $edit_id = $edit_title = $edit_category = $edit_sub_category = $edit_price = $edit_image_url = $edit_description = '';
            } else {
                $error_msg = "Error updating: " . mysqli_error($conn);
            }
        } else {
            $error_msg = "Error: Category '<strong>" . htmlspecialchars($category_input) . "</strong>' does not exist in the categories table!";
        }
    }
}

if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM menu_items WHERE id = $del_id");
    $success_msg = "Menu item deleted successfully!";
    header("Refresh: 1; URL=catalog.php");
}

$catalog_result = mysqli_query($conn, "SELECT * FROM menu_items ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Catalog Management</title>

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
      display: flex; flex-direction: column; align-items: center; justify-content: space-between;
      box-shadow: var(--shadow-soft); border: 1px solid var(--border-subtle);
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

    /* Form Controls */
    .form-control, .form-select {
      background-color: #EFE8DF; border: 1px solid var(--border-subtle); border-radius: 14px; padding: 0.6rem 1rem; color: var(--accent-brown); font-size: 0.85rem;
    }
    .form-control:focus, .form-select:focus {
      background-color: #FAF6F0; border-color: var(--accent-gold); box-shadow: 0 0 0 2px rgba(197, 160, 89, 0.2);
    }

    /* Fixed Buttons Styling */
    .btn-luxury { 
      background-color: var(--accent-brown) !important; color: #FAF6F0 !important; border-radius: 14px; padding: 0.6rem 1.5rem; font-weight: 600; border: 1px solid var(--accent-brown) !important; transition: all 0.2s ease;
    }
    .btn-luxury:hover, .btn-luxury:focus { background-color: #3D302B !important; color: #ffffff !important; border-color: #3D302B !important; }

    .btn-update { 
      background-color: #2E6B34 !important; color: #ffffff !important; border-radius: 14px; padding: 0.6rem 1.5rem; font-weight: 600; border: 1px solid #2E6B34 !important; transition: all 0.2s ease;
    }
    .btn-update:hover, .btn-update:focus { background-color: #245529 !important; color: #ffffff !important; border-color: #245529 !important; }

    .btn-search { 
      background-color: var(--accent-gold) !important; color: white !important; border-radius: 14px; padding: 0.6rem 1rem; font-weight: 600; border: 1px solid var(--accent-gold) !important; transition: all 0.2s ease;
    }
    .btn-search:hover, .btn-search:focus { background-color: #b08d4b !important; color: white !important; border-color: #b08d4b !important; }

    .btn-outline-dark {
      border-color: var(--border-subtle) !important; color: var(--accent-brown) !important; background-color: #EFE8DF !important; transition: all 0.2s ease;
    }
    .btn-outline-dark:hover, .btn-outline-dark:focus { background-color: var(--accent-brown) !important; color: #FAF6F0 !important; border-color: var(--accent-brown) !important; }

    .btn-outline-danger {
      border-color: rgba(201, 74, 74, 0.3) !important; color: #C94A4A !important; background-color: rgba(201, 74, 74, 0.05) !important; transition: all 0.2s ease;
    }
    .btn-outline-danger:hover, .btn-outline-danger:focus { background-color: #C94A4A !important; color: #ffffff !important; border-color: #C94A4A !important; }

    /* Catalog Table */
    .table-custom { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
    .table-custom th { color: var(--accent-muted); font-size: 0.78rem; text-transform: uppercase; font-weight: 600; padding: 0.5rem 1rem; border: none; }
    .table-custom tbody tr { background-color: var(--bg-card-inner); box-shadow: 0 2px 5px rgba(0,0,0,0.02); transition: transform 0.2s; }
    .table-custom tbody tr:hover { transform: scale(1.01); }
    .table-custom td { padding: 0.8rem 1rem; vertical-align: middle; border: none; }
    .table-custom td:first-child { border-top-left-radius: 14px; border-bottom-left-radius: 14px; }
    .table-custom td:last-child { border-top-right-radius: 14px; border-bottom-right-radius: 14px; }
    .catalog-img { width: 45px; height: 45px; border-radius: 10px; object-fit: cover; }

    /* Custom Dropdown */
    .custom-dropdown-wrapper { position: relative; }
    .custom-dropdown-selected {
      background-color: #EFE8DF; border: 1px solid var(--border-subtle); border-radius: 14px; padding: 0.6rem 1rem; color: var(--accent-brown); font-size: 0.85rem; cursor: pointer; display: flex; justify-content: space-between; align-items: center;
    }
    .custom-dropdown-list {
      position: absolute; top: 105%; left: 0; right: 0; background-color: #FAF6F0; border: 1px solid var(--border-subtle); border-radius: 14px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); display: none; z-index: 99; max-height: 200px; overflow-y: auto; padding: 5px;
    }
    .custom-dropdown-option { padding: 8px 12px; border-radius: 10px; cursor: pointer; color: var(--accent-brown); font-size: 0.85rem; }
    .custom-dropdown-option:hover { background-color: #EFE7DD; }

    .organic-card:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(70, 50, 35, 0.08); cursor: pointer; }
    #headercard:hover { transform: none !important; box-shadow: var(--shadow-soft) !important; cursor: default !important; background-color: var(--bg-card) !important; }

    .table-custom tbody tr.offer-selectable { cursor: pointer; }
    .table-custom tbody tr.offer-selected { background-color: #E3EDE0 !important; box-shadow: 0 0 0 2px #2E6B34 inset !important; }
    body.offer-mode .hide-in-offer-mode { display: none !important; }
  </style>
  <link rel="stylesheet" href="admin_layout.css?v=2.0">
</head>
<body>

<div class="dashboard-wrapper">
  <?php $admin_page_title = 'Catalog Management'; include 'admin_header.php'; ?>

  <!-- Dashboard Body -->
  <div class="dashboard-layout">
    <?php include 'admin_sidebar.php'; ?>

    <!-- Main Content -->
    <main class="main-workspace">

      <!-- Alert Messages -->
      <?php if(!empty($success_msg)): ?>
        <div class="alert alert-success py-2 rounded-4" role="alert"><?php echo $success_msg; ?></div>
      <?php endif; ?>
      <?php if(!empty($error_msg)): ?>
        <div class="alert alert-danger py-2 rounded-4" role="alert"><?php echo $error_msg; ?></div>
      <?php endif; ?>

      <!-- Action Toggle Header -->
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-1">
        <h3 class="font-serif fw-bold m-0 fs-4" id="formMainTitle">
          <?php echo $is_editing ? "Edit Menu Item (ID: $edit_id)" : ($is_editing_offer ? "Edit Homepage Offer (ID: $edit_offer_id)" : "Add New Menu Item"); ?>
        </h3>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-semibold" id="offerBtnToggle" onclick="switchForm('offer')">
                <i class="bi bi-tags-fill me-1 text-warning"></i> + Add / Edit Homepage Offer
            </button>
            <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-semibold" id="itemBtnToggle" onclick="switchForm('item')" style="display: none;">
                <i class="bi bi-journal-plus me-1 text-success"></i> + Add New Menu Item
            </button>
        </div>
      </div>

      <!-- 🏷️ Add / Edit Homepage Offer Section -->
      <div class="organic-card mb-4 py-3" id="offerSection" style="<?php echo $is_editing_offer ? 'display: block;' : 'display: none;'; ?>">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="font-serif fw-bold m-0 fs-5 text-dark"><i class="bi bi-tags-fill me-2 text-warning"></i> <?php echo $is_editing_offer ? "Edit Homepage Offer (ID: $edit_offer_id)" : "Add New Homepage Offer"; ?></h5>
            <button type="button" class="btn-close" onclick="switchForm('item')"></button>
        </div>

        <form action="catalog.php" method="GET" class="row g-2 align-items-center mb-3 pb-3 border-bottom">
          <div class="col-md-4">
            <div class="input-group">
              <input type="number" name="offer_search_id" class="form-control" placeholder="Enter Offer ID (e.g. 3)" value="<?php echo htmlspecialchars($edit_offer_id); ?>" required>
              <button type="submit" class="btn btn-search"><i class="bi bi-search"></i> Load Offer</button>
              <?php if($is_editing_offer): ?>
                <a href="catalog.php" class="btn btn-outline-secondary rounded-end-4 ms-2">Reset</a>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-md-8 text-muted small">
            <?php if($is_editing_offer): ?>
              <span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Loaded Offer #<?php echo $edit_offer_id; ?>. Modify fields below and click Update or Delete.</span>
            <?php else: ?>
              <span>Enter an Offer ID above to instantly load, update or delete an existing homepage offer.</span>
            <?php endif; ?>
          </div>
        </form>

        <form action="" method="POST" class="row g-3" id="offerForm">
            <?php if($is_editing_offer): ?>
                <input type="hidden" name="offer_id" value="<?php echo $edit_offer_id; ?>">
            <?php endif; ?>

            <div id="selectedItemsContainer"></div>

            <div class="col-md-3">
                <label class="form-label small fw-bold">Offer Title</label>
                <input type="text" name="offer_title" class="form-control" placeholder="e.g. Weekend Coffee" value="<?php echo htmlspecialchars($edit_offer_title); ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Discount (%)</label>
                <input type="number" step="0.01" name="discount" class="form-control" placeholder="20.00" value="<?php echo htmlspecialchars($edit_offer_discount); ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Status</label>
                <select name="status" class="form-select">
                    <option value="active" <?php echo ($edit_offer_status == 'active') ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo ($edit_offer_status == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-bold">Day Name (or use Dates below)</label>
                <input type="text" id="day_name_input" name="day_name" class="form-control" placeholder="e.g. Friday" value="<?php echo htmlspecialchars($edit_offer_day); ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-bold">Description</label>
                <input type="text" name="description" class="form-control" placeholder="e.g. Enjoy our best offers" value="<?php echo htmlspecialchars($edit_offer_desc); ?>" required>
            </div>
            <div class="col-md-2" id="startDateContainer">
                <label class="form-label small fw-bold">Start Date</label>
                <input type="date" id="start_date_input" name="start_date" class="form-control" value="<?php echo htmlspecialchars($edit_offer_start); ?>">
            </div>
            <div class="col-md-2" id="endDateContainer">
                <label class="form-label small fw-bold">End Date</label>
                <input type="date" id="end_date_input" name="end_date" class="form-control" value="<?php echo htmlspecialchars($edit_offer_end); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Custom Banner Image (Optional)</label>
                <input type="text" id="customBannerInput" name="img_url" class="form-control" placeholder="wd.jpg or CDN link" value="<?php echo htmlspecialchars($edit_offer_img); ?>">
            </div>

            <div class="col-md-10">
                <label class="form-label small fw-bold text-success"><i class="bi bi-check2-square"></i> Selected Items & Image Previews:</label>
                <div class="p-2 rounded-3 border" style="background-color: #EFE8DF; min-height: 60px; display: flex; flex-wrap: wrap; gap: 8px; align-items: center;" id="selectedBadgesContainer">
                    <?php if(!empty($selected_offer_items)): ?>
                        <?php foreach($selected_offer_items as $s_id => $s_data): ?>
                            <div class="d-inline-flex align-items-center gap-2 bg-white border p-1 rounded-pill shadow-sm pe-3 selected-badge-item" data-id="<?php echo $s_id; ?>" style="font-size: 0.78rem;">
                                <img src="<?php echo htmlspecialchars($s_data['img']); ?>" class="rounded-circle" style="width: 28px; height: 28px; object-fit: cover;" onerror="this.src='https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=150&q=80';">
                                <span class="fw-bold">#<?php echo $s_id; ?> - <?php echo htmlspecialchars($s_data['title']); ?></span>
                                <i class="bi bi-x-circle text-danger ms-1" style="cursor: pointer; font-size: 1rem;" onclick="removeItemSelection('<?php echo $s_id; ?>')"></i>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <span class="text-muted small fst-italic" id="noSelectionText">No items selected yet. Click items from the catalog table below to attach item images!</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-2 d-flex align-items-end gap-2">
                <?php if($is_editing_offer): ?>
                    <button type="submit" name="update_offer" class="btn btn-update w-50 py-2"><i class="bi bi-pencil-square me-1"></i> Update</button>
                    <a href="catalog.php?delete_offer_id=<?php echo $edit_offer_id; ?>" class="btn btn-danger w-50 py-2 text-center" onclick="return confirm('Are you sure you want to delete this offer?');"><i class="bi bi-trash"></i> Delete</a>
                <?php else: ?>
                    <button type="submit" name="add_offer" class="btn btn-luxury w-100 py-2" id="saveOfferBtn"><i class="bi bi-plus-lg me-1"></i> Save Offer</button>
                <?php endif; ?>
            </div>
        </form>
      </div>

      <!-- Quick ID Search Bar for Editing Menu Item -->
      <div class="organic-card mb-3 py-3" id="searchSection" style="<?php echo $is_editing_offer ? 'display: none;' : 'display: block;'; ?>">
        <div class="d-flex align-items-center mb-2">
            <h5 class="font-serif fw-bold m-0 fs-6 text-dark"><i class="bi bi-search me-2 text-gold"></i> Quick Search / Edit Menu Item by ID</h5>
        </div>
        <form action="catalog.php" method="GET" class="row g-2 align-items-center">
          <div class="col-md-4">
            <div class="input-group">
              <input type="number" name="search_id" class="form-control" placeholder="Enter Item ID (e.g. 15)" value="<?php echo htmlspecialchars($edit_id); ?>" required>
              <button type="submit" class="btn btn-search"><i class="bi bi-search"></i> Load</button>
              <?php if($is_editing): ?>
                <a href="catalog.php" class="btn btn-outline-secondary rounded-end-4 ms-2">Reset</a>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-md-8 text-muted small">
            <?php if($is_editing): ?>
              <span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Loaded Item #<?php echo $edit_id; ?> for editing. Modify fields below and click Update.</span>
            <?php else: ?>
              <span>Enter an ID above to instantly load and edit that item from the catalog.</span>
            <?php endif; ?>
          </div>
        </form>
      </div>

      <!-- Add / Update Menu Item Form with Strict Validations -->
      <div class="organic-card mb-4" id="itemSection" style="<?php echo $is_editing_offer ? 'display: none;' : 'display: block;'; ?>">
        <form action="" method="POST" class="row g-3" id="menuItemForm">

          <?php if($is_editing): ?>
            <input type="hidden" name="item_id" value="<?php echo $edit_id; ?>">
            <input type="hidden" name="old_image" value="<?php echo htmlspecialchars($edit_image_url); ?>">
          <?php endif; ?>

          <div class="col-md-3">
            <label class="form-label small fw-bold">Title (Item Name) <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" placeholder="e.g. Virtuoso Latte" value="<?php echo htmlspecialchars($edit_title); ?>" required>
          </div>

          <div class="col-md-3">
            <label class="form-label small fw-bold">Category <span class="text-danger">*</span></label>
            <div class="custom-dropdown-wrapper">
              <input type="hidden" name="category" id="selectedCategoryVal" value="<?php echo htmlspecialchars($edit_category); ?>" required>
              <div class="custom-dropdown-selected" id="dropdownToggle">
                <span id="selectedCategoryText"><?php echo !empty($edit_category) ? htmlspecialchars($edit_category) : 'Select Category'; ?></span>
                <i class="bi bi-chevron-down"></i>
              </div>
              <div class="custom-dropdown-list" id="dropdownList">
                <div class="custom-dropdown-option" data-value="">Select Category</div>
                <?php
                $cat_dropdown_res = mysqli_query($conn, "SELECT category_name FROM categories");
                while($cat_row = mysqli_fetch_assoc($cat_dropdown_res)) {
                    echo '<div class="custom-dropdown-option" data-value="'.$cat_row['category_name'].'">'.$cat_row['category_name'].'</div>';
                }
                ?>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <label class="form-label small fw-bold">Sub Category <span class="text-danger">*</span></label>
            <input type="text" name="sub_category" class="form-control" placeholder="e.g. Hot Coffee" value="<?php echo htmlspecialchars($edit_sub_category); ?>" required>
          </div>

          <div class="col-md-3">
            <label class="form-label small fw-bold">Price (₹) <span class="text-danger">*</span></label>
            <!-- 🌟 Price validation: min="1" step="0.01" to block negative and zero values -->
            <input type="number" step="0.01" min="0.01" name="price" id="itemPriceInput" class="form-control" placeholder="149.00" value="<?php echo htmlspecialchars($edit_price); ?>" required>
            <small id="priceErrorText" class="text-danger" style="font-size: 0.75rem; display: none;">Price must be greater than 0!</small>
          </div>

          <div class="col-md-3">
            <label class="form-label small fw-bold">Rating <span class="text-danger">*</span></label>
            <!-- 🌟 Rating validation: max 5, min 1 -->
            <input type="number" step="0.1" max="5.0" min="1.0" name="rating" id="itemRatingInput" class="form-control" value="<?php echo htmlspecialchars($edit_rating); ?>" required>
            <small id="ratingErrorText" class="text-danger" style="font-size: 0.75rem; display: none;">Rating must be between 1.0 and 5.0!</small>
          </div>

          <div class="col-md-3">
            <label class="form-label small fw-bold">Availability <span class="text-danger">*</span></label>
            <div class="custom-dropdown-wrapper">
              <input type="hidden" name="availability" id="selectedAvailVal" value="<?php echo !empty($edit_availability) ? htmlspecialchars($edit_availability) : 'available'; ?>">
              <div class="custom-dropdown-selected" id="availDropdownToggle">
                <span id="selectedAvailText">
                  <?php echo ($edit_availability == 'unavailable') ? '🔴 Unavailable' : '🟢 Available'; ?>
                </span>
                <i class="bi bi-chevron-down"></i>
              </div>
              <div class="custom-dropdown-list" id="availDropdownList">
                <div class="custom-dropdown-option text-success fw-semibold" data-value="available">🟢 Available</div>
                <div class="custom-dropdown-option text-danger fw-semibold" data-value="unavailable">🔴 Unavailable</div>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Image (CDN Link or coffee.jpg) <span class="text-danger">*</span></label>
            <input type="text" name="image_text_input" class="form-control" placeholder="https://... or coffee.jpg" value="<?php echo htmlspecialchars($edit_image_url); ?>" required>
          </div>

          <div class="col-md-2 d-flex align-items-end gap-2">
            <?php if($is_editing): ?>
              <button type="submit" name="update_item" class="btn btn-update w-50 py-2"><i class="bi bi-pencil-square me-1"></i> Update</button>
              <button type="button" class="btn btn-danger w-50 py-2" data-bs-toggle="modal" data-bs-target="#customDeleteModal" onclick="setDeleteId(<?php echo $edit_id; ?>)">
                <i class="bi bi-trash"></i> Delete
              </button>
            <?php else: ?>
              <button type="submit" name="add_item" class="btn btn-luxury w-100 py-2" id="addItemSubmitBtn"><i class="bi bi-plus-lg me-1"></i> Add Item</button>
            <?php endif; ?>
          </div>

          <div class="col-12">
            <label class="form-label small fw-bold">Description (Optional)</label>
            <textarea name="description" class="form-control" rows="2" placeholder="Short description..."><?php echo htmlspecialchars($edit_description); ?></textarea>
          </div>

        </form>
      </div>

      <!-- Menu Items List Table -->
      <div class="organic-card">
        <h3 class="font-serif fw-bold mb-3 fs-5">Existing Menu Catalog</h3>

        <div class="table-responsive">
          <table class="table table-custom align-middle">
            <thead>
              <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Title</th>
                <th>Category / Sub</th>
                <th>Price</th>
                <th>Rating</th>
                <th>Status</th>
                <th class="text-end hide-in-offer-mode">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              if ($catalog_result && mysqli_num_rows($catalog_result) > 0) {
                  while($row = mysqli_fetch_assoc($catalog_result)) {
                      $db_img = trim($row['image_url'] ?? '');

                      if (!empty($db_img)) {
                          if (strpos($db_img, 'http://') === 0 || strpos($db_img, 'https://') === 0) {
                              $img_path = $db_img;
                          } else {
                              $clean_img = ltrim($db_img, '/');
                              $img_path = (strpos($clean_img, 'uploads/') === 0) ? "../" . $clean_img : "../uploads/" . $clean_img;
                          }
                      } else {
                          $img_path = "https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=150&q=80";
                      }

                      $is_preselected = array_key_exists($row['id'], $selected_offer_items);
              ?>
              <tr data-item-id="<?php echo $row['id']; ?>" data-item-title="<?php echo htmlspecialchars($row['title']); ?>" data-item-img="<?php echo htmlspecialchars($img_path); ?>" class="catalog-row <?php echo $is_preselected ? 'offer-selected' : ''; ?>">
                <td class="fw-bold text-muted">#<?php echo $row['id']; ?></td>
                <td><img src="<?php echo htmlspecialchars($img_path); ?>" alt="Item" class="catalog-img item-row-img" onerror="this.src='https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=150&q=80';"></td>
                <td class="fw-bold"><?php echo htmlspecialchars($row['title']); ?></td>
                <td>
                  <span class="badge bg-secondary opacity-75"><?php echo htmlspecialchars($row['category']); ?></span>
                  <br><small class="text-muted"><?php echo htmlspecialchars($row['sub_category']); ?></small>
                </td>
                <td class="fw-bold text-success">₹<?php echo number_format($row['price'], 2); ?></td>
                <td><i class="bi bi-star-fill text-warning"></i> <?php echo $row['rating']; ?></td>
                <td>
                  <span class="badge <?php echo ($row['availability'] == 'available') ? 'bg-success' : 'bg-danger'; ?>">
                    <?php echo ucfirst($row['availability']); ?>
                  </span>
                </td>
                <td class="text-end hide-in-offer-mode" onclick="event.stopPropagation();">
                  <a href="catalog.php?edit_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3 me-1">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#customDeleteModal" onclick="setDeleteId(<?php echo $row['id']; ?>)">
                    <i class="bi bi-trash"></i> Delete
                  </button>
                </td>
              </tr>
              <?php 
                  }
              } else {
                  echo '<tr><td colspan="8" class="text-center text-muted py-4">No menu items found. Add your first item above!</td></tr>';
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>
</div>

<!-- Custom Luxury Confirm Modal -->
<div class="modal fade" id="customDeleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background-color: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
      <div class="modal-header border-0 pb-0 px-4 pt-4">
        <h5 class="modal-title font-serif fw-bold text-danger">
          <i class="bi bi-exclamation-triangle-fill me-2"></i> Delete Item
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body px-4 py-3 text-muted" style="font-size: 0.95rem;">
        Are you sure you want to delete this menu item from the catalog?
      </div>
      <div class="modal-footer border-0 px-4 pb-4 pt-0">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal" style="background-color: #E2D7CB; color: #2C221E; border: none; font-weight: 600;">Cancel</button>
        <a id="finalDeleteBtn" href="#" class="btn btn-danger rounded-pill px-4" style="font-weight: 600; background-color: #C94A4A; border: none;">Yes, Delete</a>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  let isOfferFormOpen = <?php echo $is_editing_offer ? 'true' : 'false'; ?>;
  const selectedItemsMap = new Map();

  <?php if($is_editing_offer && !empty($selected_offer_items)): ?>
    <?php foreach($selected_offer_items as $s_id => $s_data): ?>
      selectedItemsMap.set('<?php echo $s_id; ?>', { title: '<?php echo addslashes($s_data['title']); ?>', img: '<?php echo addslashes($s_data['img']); ?>' });
    <?php endforeach; ?>
  <?php endif; ?>

  function switchForm(type) {
    const offerSec = document.getElementById('offerSection');
    const itemSec = document.getElementById('itemSection');
    const searchSec = document.getElementById('searchSection');
    const mainTitle = document.getElementById('formMainTitle');
    const offerBtn = document.getElementById('offerBtnToggle');
    const itemBtn = document.getElementById('itemBtnToggle');

    if (type === 'offer') {
      offerSec.style.display = 'block';
      itemSec.style.display = 'none';
      searchSec.style.display = 'none';
      mainTitle.innerText = "Add / Edit Homepage Offer";
      offerBtn.style.display = 'none';
      itemBtn.style.display = 'inline-block';
      isOfferFormOpen = true;

      document.body.classList.add('offer-mode');
      document.querySelectorAll('.catalog-row').forEach(tr => { tr.classList.add('offer-selectable'); });
    } else {
      offerSec.style.display = 'none';
      itemSec.style.display = 'block';
      searchSec.style.display = 'block';
      mainTitle.innerText = "Add New Menu Item";
      offerBtn.style.display = 'inline-block';
      itemBtn.style.display = 'none';
      isOfferFormOpen = false;

      document.body.classList.remove('offer-mode');
      document.querySelectorAll('.catalog-row').forEach(tr => { tr.classList.remove('offer-selectable', 'offer-selected'); });

      const bannerInput = document.getElementById('customBannerInput');
      if(bannerInput) bannerInput.value = '';
    }
  }

  document.addEventListener('DOMContentLoaded', function() {
    if (isOfferFormOpen) {
      document.getElementById('offerSection').style.display = 'block';
      document.getElementById('itemSection').style.display = 'none';
      document.getElementById('searchSection').style.display = 'none';
      document.getElementById('offerBtnToggle').style.display = 'none';
      document.getElementById('itemBtnToggle').style.display = 'inline-block';
      document.body.classList.add('offer-mode');
      document.querySelectorAll('.catalog-row').forEach(tr => { tr.classList.add('offer-selectable'); });
      updateSelectedContainer();
    }

    // 🌟 Client-side Validation for Menu Item Form
    const menuItemForm = document.getElementById('menuItemForm');
    if (menuItemForm) {
      menuItemForm.addEventListener('submit', function(e) {
        const priceInput = document.getElementById('itemPriceInput');
        const ratingInput = document.getElementById('itemRatingInput');
        const priceError = document.getElementById('priceErrorText');
        const ratingError = document.getElementById('ratingErrorText');

        let isValid = true;

        // Check Price Validation (Must be > 0)
        if (parseFloat(priceInput.value) <= 0 || isNaN(priceInput.value)) {
          priceError.style.display = 'block';
          priceInput.focus();
          isValid = false;
        } else {
          priceError.style.display = 'none';
        }

        // Check Rating Validation (Between 1.0 and 5.0)
        let ratingVal = parseFloat(ratingInput.value);
        if (ratingVal < 1.0 || ratingVal > 5.0 || isNaN(ratingVal)) {
          ratingError.style.display = 'block';
          if(isValid) ratingInput.focus();
          isValid = false;
        } else {
          ratingError.style.display = 'none';
        }

        if (!isValid) {
          e.preventDefault(); // Stop form submission if invalid
        }
      });
    }

    document.querySelectorAll('.catalog-row').forEach(row => {
      row.addEventListener('click', function(e) {
        if (!isOfferFormOpen) return;
        if (e.target.closest('td:last-child')) return;

        const itemId = this.getAttribute('data-item-id');
        const itemTitle = this.getAttribute('data-item-title');
        const itemImg = this.getAttribute('data-item-img');
        const bannerInput = document.getElementById('customBannerInput');

        if (selectedItemsMap.has(itemId)) {
          selectedItemsMap.delete(itemId);
          this.classList.remove('offer-selected');
          if (selectedItemsMap.size === 0 && bannerInput) { bannerInput.value = ''; }
        } else {
          selectedItemsMap.set(itemId, { title: itemTitle, img: itemImg });
          this.classList.add('offer-selected');
          if (bannerInput && bannerInput.value.trim() === '') {
            let cleanPath = itemImg.replace('../', '');
            bannerInput.value = cleanPath;
          }
        }
        updateSelectedContainer();
      });
    });

    const offerForm = document.getElementById('offerForm');
    if (offerForm) {
      offerForm.addEventListener('submit', function(e) {
        if (selectedItemsMap.size === 0) {
          e.preventDefault();
          alert('Please click and select at least one menu item from the catalog table below for this offer!');
        }
      });
    }
  });

  function updateSelectedContainer() {
    const hiddenContainer = document.getElementById('selectedItemsContainer');
    const badgesContainer = document.getElementById('selectedBadgesContainer');

    if (hiddenContainer) {
      hiddenContainer.innerHTML = '';
      selectedItemsMap.forEach((data, id) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'menu_item_ids[]';
        input.value = id;
        hiddenContainer.appendChild(input);
      });
    }

    if (badgesContainer) {
      if (selectedItemsMap.size === 0) {
        badgesContainer.innerHTML = '<span class="text-muted small fst-italic" id="noSelectionText">No items selected yet. Click items from the table below to attach item images!</span>';
      } else {
        badgesContainer.innerHTML = '';
        selectedItemsMap.forEach((data, id) => {
          const itemBox = document.createElement('div');
          itemBox.className = 'd-inline-flex align-items-center gap-2 bg-white border p-1 rounded-pill shadow-sm pe-3';
          itemBox.style.fontSize = '0.78rem';
          itemBox.innerHTML = `
            <img src="${data.img}" class="rounded-circle" style="width: 28px; height: 28px; object-fit: cover;" onerror="this.src='https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=150&q=80';">
            <span class="fw-bold">#${id} - ${data.title}</span>
            <i class="bi bi-x-circle text-danger ms-1" style="cursor: pointer; font-size: 1rem;" onclick="removeItemSelection('${id}')"></i>
          `;
          badgesContainer.appendChild(itemBox);
        });
      }
    }
  }

  function removeItemSelection(id) {
    selectedItemsMap.delete(id);
    const row = document.querySelector(`.catalog-row[data-item-id="${id}"]`);
    if (row) { row.classList.remove('offer-selected'); }

    const bannerInput = document.getElementById('customBannerInput');
    if (selectedItemsMap.size === 0 && bannerInput) { bannerInput.value = ''; }
    updateSelectedContainer();
  }

  function setDeleteId(id) {
    document.getElementById('finalDeleteBtn').href = 'catalog.php?delete_id=' + id;
  }

  setTimeout(function() {
    let alertBox = document.querySelector('.alert');
    if (alertBox) {
      alertBox.style.transition = "opacity 0.5s ease";
      alertBox.style.opacity = "0";
      setTimeout(function() { alertBox.remove(); }, 500); 
    }
  }, 3000); 

  // Custom Dropdown Script
  const dropdownToggle = document.getElementById('dropdownToggle');
  const dropdownList = document.getElementById('dropdownList');
  const selectedCategoryVal = document.getElementById('selectedCategoryVal');
  const selectedCategoryText = document.getElementById('selectedCategoryText');

  if(dropdownToggle) {
      dropdownToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        dropdownList.style.display = dropdownList.style.display === 'block' ? 'none' : 'block';
      });

      document.querySelectorAll('.custom-dropdown-option').forEach(option => {
        option.addEventListener('click', function() {
          const val = this.getAttribute('data-value');
          selectedCategoryVal.value = val;
          selectedCategoryText.innerText = val === '' ? 'Select Category' : val;
          dropdownList.style.display = 'none';
        });
      });
  }

  window.addEventListener('click', function() {
    if(dropdownList) dropdownList.style.display = 'none';
  });

  // Availability Custom Dropdown Script
  const availToggle = document.getElementById('availDropdownToggle');
  const availList = document.getElementById('availDropdownList');
  const selectedAvailVal = document.getElementById('selectedAvailVal');
  const selectedAvailText = document.getElementById('selectedAvailText');

  if(availToggle) {
    availToggle.addEventListener('click', function(e) {
      e.stopPropagation();
      availList.style.display = availList.style.display === 'block' ? 'none' : 'block';
    });

    document.querySelectorAll('#availDropdownList .custom-dropdown-option').forEach(option => {
      option.addEventListener('click', function() {
        const val = this.getAttribute('data-value');
        selectedAvailVal.value = val;
        selectedAvailText.innerText = this.innerText;
        availList.style.display = 'none';
      });
    });
  }

  window.addEventListener('click', function() {
    if(availList) availList.style.display = 'none';
  });

  document.addEventListener("DOMContentLoaded", function() {
      const dayInput = document.getElementById('day_name_input');
      const startDateInput = document.getElementById('start_date_input');
      const endDateInput = document.getElementById('end_date_input');

      if (dayInput && startDateInput && endDateInput) {
          dayInput.addEventListener('input', function() {
              if (this.value.trim() !== '') {
                  startDateInput.readOnly = true;
                  endDateInput.readOnly = true;
                  startDateInput.value = '';
                  endDateInput.value = '';
                  startDateInput.style.setProperty('background-color', '#DEDCDC', 'important');
                  endDateInput.style.setProperty('background-color', '#DEDCDC', 'important');
              } else {
                  startDateInput.readOnly = false;
                  endDateInput.readOnly = false;
                  startDateInput.style.setProperty('background-color', '#EFE8DF', 'important');
                  endDateInput.style.setProperty('background-color', '#EFE8DF', 'important');
              }
          });

          function handleDateChange() {
              if (startDateInput.value !== '' || endDateInput.value !== '') {
                  dayInput.readOnly = true;
                  dayInput.value = '';
                  dayInput.style.setProperty('background-color', '#DEDCDC', 'important');
              } else {
                  if (startDateInput.value === '' && endDateInput.value === '') {
                      dayInput.readOnly = false;
                      dayInput.style.setProperty('background-color', '#EFE8DF', 'important');
                  }
              }
          }
          startDateInput.addEventListener('change', handleDateChange);
          endDateInput.addEventListener('change', handleDateChange);
      }
  });
</script>
</body>
</html>