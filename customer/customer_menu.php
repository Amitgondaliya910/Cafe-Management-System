<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Require database
require_once '../includes/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../auth/login.php");
    exit;
}

/**
 * Resolve menu item image URL cleanly relative to customer/ directory.
 */
function resolveCustomerMenuImg($imgName, $title = 'Item') {
    $imgName = trim($imgName ?? '');
    if (!empty($imgName) && file_exists('../uploads/' . $imgName)) {
        return '../uploads/' . $imgName;
    }
    if (!empty($imgName) && strpos($imgName, 'http') === 0) {
        return $imgName;
    }
    if (!empty($imgName) && file_exists('../' . $imgName)) {
        return '../' . $imgName;
    }
    return 'https://placehold.co/600x400/5c3e35/ffffff?text=' . urlencode($title);
}

// URL claim_offer handling
$claimOfferPhpItems = [];
$claimOfferDiscount = 0.0;

if (isset($_GET['claim_offer'])) {
    $offer_id = intval($_GET['claim_offer']);
    if ($offer_id > 0) {
        $offer_q = mysqli_query($conn, "SELECT discount FROM offers WHERE id = $offer_id LIMIT 1");
        if ($offer_q && mysqli_num_rows($offer_q) > 0) {
            $offer_row = mysqli_fetch_assoc($offer_q);
            $claimOfferDiscount = (float)$offer_row['discount'];
        }

        $o_items_q = mysqli_query($conn, "SELECT menu_item_id FROM offer_items WHERE offer_id = $offer_id");

        if (!$o_items_q || mysqli_num_rows($o_items_q) == 0) {
            $o_items_q = mysqli_query($conn, "SELECT menu_item_id FROM offer_items WHERE offer_id = 13");
            $offer_q_def = mysqli_query($conn, "SELECT discount FROM offers WHERE id = 13 LIMIT 1");
            if ($offer_q_def && mysqli_num_rows($offer_q_def) > 0) {
                $claimOfferDiscount = (float)mysqli_fetch_assoc($offer_q_def)['discount'];
            }
        }

        if ($o_items_q && mysqli_num_rows($o_items_q) > 0) {
            while ($o_row = mysqli_fetch_assoc($o_items_q)) {
                $m_id = intval($o_row['menu_item_id']);
                $item_q = mysqli_query($conn, "SELECT * FROM menu_items WHERE id = $m_id LIMIT 1");
                if ($item_q && mysqli_num_rows($item_q) > 0) {
                    $item_data = mysqli_fetch_assoc($item_q);
                    $claimOfferPhpItems[] = [
                        "id" => intval($item_data["id"]),
                        "title" => $item_data["title"],
                        "price" => (float)$item_data["price"],
                        "image" => $item_data["image_url"] ?? '',
                        "is_offer_item" => true
                    ];
                }
            }
        }
    }
}

$user_id = intval($_SESSION['user_id']);
$base_dir = isset($base_dir) ? $base_dir : '../';

$db_fname = 'Customer';
$db_lname = '';
$db_photo = '';

$stmtUser = mysqli_prepare($conn, "SELECT first_name, last_name, profile_photo FROM users WHERE id = ?");
if ($stmtUser) {
    mysqli_stmt_bind_param($stmtUser, "i", $user_id);
    mysqli_stmt_execute($stmtUser);
    mysqli_stmt_bind_result($stmtUser, $db_fname, $db_lname, $db_photo);
    mysqli_stmt_fetch($stmtUser);
    mysqli_stmt_close($stmtUser);
}

$full_name = trim(($db_fname ?? 'Customer') . ' ' . ($db_lname ?? ''));
$initials = strtoupper(substr($db_fname ?? 'C', 0, 1) . substr($db_lname ?? 'U', 0, 1));

$display_photo_url = '';
if (!empty($db_photo)) {
    if (file_exists('../' . $db_photo)) {
        $display_photo_url = '../' . $db_photo;
    } elseif (file_exists($db_photo)) {
        $display_photo_url = $db_photo;
    }
}

// 1. SMART RECOMMENDED FOR YOU (fetch up to 12 items for View All, display 4 on page)
$all_recommended_items = [];
$seenRecIds = [];
$favCategory = '';

$catCheckQuery = "SELECT m.category FROM orders o 
                  JOIN order_items oi ON o.id = oi.order_id 
                  JOIN menu_items m ON oi.menu_item_id = m.id 
                  WHERE o.user_id = ? ORDER BY o.id DESC LIMIT 1";
$stmtCat = mysqli_prepare($conn, $catCheckQuery);
if ($stmtCat) {
    mysqli_stmt_bind_param($stmtCat, "i", $user_id);
    mysqli_stmt_execute($stmtCat);
    $resCat = mysqli_stmt_get_result($stmtCat);
    if ($rowCat = mysqli_fetch_assoc($resCat)) {
        $favCategory = $rowCat['category'];
    }
    mysqli_stmt_close($stmtCat);
}

if (!empty($favCategory)) {
    $recQuery = "SELECT * FROM menu_items WHERE category = ? ORDER BY rating DESC, id DESC LIMIT 8";
    $stmtRec = mysqli_prepare($conn, $recQuery);
    if ($stmtRec) {
        mysqli_stmt_bind_param($stmtRec, "s", $favCategory);
        mysqli_stmt_execute($stmtRec);
        $recRes = mysqli_stmt_get_result($stmtRec);
        while ($r = mysqli_fetch_assoc($recRes)) {
            $all_recommended_items[] = $r;
            $seenRecIds[] = intval($r['id']);
        }
        mysqli_stmt_close($stmtRec);
    }
}

// Fill remaining recommended pool up to 12 items from top-rated / trending menu items
if (count($all_recommended_items) < 12) {
    $recMoreRes = mysqli_query($conn, "SELECT * FROM menu_items ORDER BY rating DESC, id DESC LIMIT 12");
    if ($recMoreRes && mysqli_num_rows($recMoreRes) > 0) {
        while ($r = mysqli_fetch_assoc($recMoreRes)) {
            if (!in_array(intval($r['id']), $seenRecIds)) {
                $all_recommended_items[] = $r;
                $seenRecIds[] = intval($r['id']);
                if (count($all_recommended_items) >= 12) break;
            }
        }
    }
}
$recommended_items = array_slice($all_recommended_items, 0, 4);

// 2. RECENTLY VIEWED / PAST ORDERED ITEMS (up to 12 for View All, display 3 on page)
$all_recent_items = [];
$recentQuery = "SELECT DISTINCT m.* FROM orders o 
                JOIN order_items oi ON o.id = oi.order_id 
                JOIN menu_items m ON oi.menu_item_id = m.id 
                WHERE o.user_id = ? 
                ORDER BY o.id DESC LIMIT 12";
$stmtRecent = mysqli_prepare($conn, $recentQuery);
if ($stmtRecent) {
    mysqli_stmt_bind_param($stmtRecent, "i", $user_id);
    mysqli_stmt_execute($stmtRecent);
    $recentRes = mysqli_stmt_get_result($stmtRecent);
    while ($rc = mysqli_fetch_assoc($recentRes)) {
        $rc['source_label'] = 'Ordered';
        $all_recent_items[] = $rc;
    }
    mysqli_stmt_close($stmtRecent);
}

if (empty($all_recent_items)) {
    $recentRes = mysqli_query($conn, "SELECT * FROM menu_items ORDER BY id ASC LIMIT 6");
    if ($recentRes && mysqli_num_rows($recentRes) > 0) {
        while ($rc = mysqli_fetch_assoc($recentRes)) {
            $rc['source_label'] = 'Featured';
            $all_recent_items[] = $rc;
        }
    }
}
$recent_items = array_slice($all_recent_items, 0, 3);

// 3. CATEGORIES & FULL MENU ITEMS
$catQuery = "SELECT DISTINCT category, sub_category FROM menu_items WHERE category IS NOT NULL AND category != '' ORDER BY category ASC, sub_category ASC";
$catResult = mysqli_query($conn, $catQuery);
$categoriesList = [];
if ($catResult && mysqli_num_rows($catResult) > 0) {
    while ($row = mysqli_fetch_assoc($catResult)) {
        $catName = $row['category'];
        $subCatName = $row['sub_category'];
        if (!isset($categoriesList[$catName])) {
            $categoriesList[$catName] = [];
        }
        if (!empty($subCatName) && !in_array($subCatName, $categoriesList[$catName])) {
            $categoriesList[$catName][] = $subCatName;
        }
    }
}

$allMenuItems = [];
$maxMenuPrice = 500;
$menuQuery = "SELECT * FROM menu_items ORDER BY id ASC";
$menuResult = mysqli_query($conn, $menuQuery);
if ($menuResult && mysqli_num_rows($menuResult) > 0) {
    while ($mRow = mysqli_fetch_assoc($menuResult)) {
        $allMenuItems[] = $mRow;
        if ((float)$mRow['price'] > $maxMenuPrice) {
            $maxMenuPrice = (int)ceil((float)$mRow['price'] / 50) * 50;
        }
    }
}

// Payload for JS lookups (View All Recommended + Recent Viewed)
$allRecommendedJs = array_map(function ($it) {
    return [
        'id' => intval($it['id']),
        'title' => $it['title'],
        'category' => $it['category'] ?? '',
        'price' => (float)$it['price'],
        'rating' => $it['rating'] ?? '4.5',
        'availability' => $it['availability'] ?? 'available',
        'image_resolved' => resolveCustomerMenuImg($it['image_url'] ?? '', $it['title']),
        'image' => $it['image_url'] ?? ''
    ];
}, $all_recommended_items);

$allRecentDbJs = array_map(function ($it) {
    return [
        'id' => intval($it['id']),
        'title' => $it['title'],
        'category' => $it['category'] ?? '',
        'price' => (float)$it['price'],
        'rating' => $it['rating'] ?? '4.5',
        'availability' => $it['availability'] ?? 'available',
        'image_resolved' => resolveCustomerMenuImg($it['image_url'] ?? '', $it['title']),
        'image' => $it['image_url'] ?? '',
        'source_label' => $it['source_label'] ?? 'Ordered'
    ];
}, $all_recent_items);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Menu - Cafe Premium</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $base_dir; ?>assets/css/style.css">
    <link rel="stylesheet" href="customer.css?v=2.1">

    <style>
        :root {
            --primary: #D4A373;
            --primary-hover: #c49a6c;
            --bg-body: #f5f0e6;
            --text-dark: #1a1815;
            --text-gray: #6c757d;
            --card-bg: rgba(255, 255, 255, 0.85);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-dark);
        }

        .section-heading {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .view-all-link {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .view-all-link:hover {
            color: #b8860b;
        }

        .rec-grid-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 20px;
            border: 1px solid rgba(212,163,115,0.2);
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            transition: all 0.3s ease;
            position: relative;
            height: 100%;
        }
        .rec-grid-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(212,163,115,0.15);
        }
        .rec-badge-pill {
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            background: rgba(212,163,115,0.15);
            color: #b8860b;
            padding: 4px 10px;
            border-radius: 20px;
            letter-spacing: 0.5px;
            display: inline-block;
            margin-bottom: 8px;
        }

        .recent-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 16px;
            text-decoration: none;
            border: 1px solid rgba(212,163,115,0.15);
            box-shadow: 0 4px 12px rgba(0,0,0,0.02);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .recent-card:hover {
            transform: translateY(-3px);
            border-color: var(--primary);
            box-shadow: 0 8px 20px rgba(212,163,115,0.15);
        }
        .recent-card-img {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            object-fit: cover;
            flex-shrink: 0;
        }
        .recent-card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0 0 4px 0;
        }
        .recent-card-price {
            font-weight: 800;
            color: var(--primary);
            font-size: 0.95rem;
        }
        .recent-card-action {
            margin-left: auto;
            color: var(--primary);
            background: rgba(212,163,115,0.1);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        .recent-card:hover .recent-card-action {
            background: var(--primary);
            color: white;
        }

        /* --- HORIZONTAL CATEGORY IMAGE CARDS --- */
        .category-scroll-container {
            display: flex;
            gap: 15px;
            overflow-x: auto;
            padding: 16px 14px 20px;
            margin-top: -8px;
            margin-bottom: 22px;
            scrollbar-width: thin;
            scrollbar-color: #d4a373 #f5f0e6;
            justify-content: center;
            flex-wrap: wrap;
        }
        .cat-card-item {
            background: #ffffff;
            border: 1.5px solid rgba(212, 163, 115, 0.3);
            border-radius: 20px;
            width: 100px;
            height: 100px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(78, 52, 46, 0.04);
        }
        .cat-card-item:hover {
            transform: translateY(-4px);
            border-color: #5c3e35;
            box-shadow: 0 8px 20px rgba(92, 62, 53, 0.12);
        }
        .cat-card-item.active-cat {
            background: #fcf4ee;
            border-color: #c49a6c;
            box-shadow: 0 6px 20px rgba(196, 154, 108, 0.25);
        }
        .cat-card-img {
            font-size: 2.1rem;
            margin-bottom: 5px;
            line-height: 1;
        }
        .cat-card-item span {
            font-family: 'Outfit', sans-serif;
            font-size: 0.82rem;
            font-weight: 700;
            color: #4a2c20;
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 90px;
        }

        /* --- ADVANCED FILTER SIDEBAR & TOGGLE --- */
        .filter-toggle-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 15px;
        }
        .filter-open-btn {
            background-color: #5c3e35;
            color: #ffffff;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 10px 22px;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(92, 62, 53, 0.2);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .filter-open-btn:hover {
            background-color: #432820;
            transform: translateY(-2px);
        }
        .reset-filter-link-main {
            background: transparent;
            border: 1.5px solid #d4a373;
            color: #5c3e35;
            font-weight: 600;
            padding: 8px 18px;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .reset-filter-link-main:hover {
            background-color: #5c3e35;
            color: #ffffff;
            border-color: #5c3e35;
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(30, 26, 22, 0.6);
            backdrop-filter: blur(5px);
            z-index: 9999;
            display: flex;
            justify-content: flex-start;
            visibility: hidden;
            opacity: 0;
            transition: all 0.35s ease-in-out;
        }
        .sidebar-overlay.active {
            visibility: visible;
            opacity: 1;
        }
        .filter-sidebar {
            background: #ffffff;
            width: 340px;
            max-width: 90%;
            height: 100%;
            padding: 25px;
            overflow-y: auto;
            box-shadow: 5px 0 30px rgba(0, 0, 0, 0.15);
            transform: translateX(-100%);
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .sidebar-overlay.active .filter-sidebar {
            transform: translateX(0);
        }
        .sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #f5ece2;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .sidebar-header h3 {
            font-family: 'Playfair Display', serif;
            color: #4a2c20;
            font-size: 1.35rem;
            font-weight: 700;
            margin: 0;
        }
        .close-sidebar-btn {
            background: #f5ece2;
            border: none;
            color: #5c3e35;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            font-weight: bold;
            cursor: pointer;
        }
        .close-sidebar-btn:hover {
            background: #5c3e35;
            color: #ffffff;
        }
        .sidebar-section { margin-bottom: 24px; }
        .sidebar-section h4 {
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            color: #4a2c20;
            margin-bottom: 12px;
            font-weight: 600;
        }
        .price-slider {
            width: 100%;
            accent-color: #5c3e35;
            cursor: pointer;
            margin-bottom: 8px;
        }
        .price-labels {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            color: #7f8c8d;
            font-weight: 600;
        }
        .filter-options {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .apply-filter-btn {
            width: 100%;
            background-color: #5c3e35;
            color: #ffffff;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            padding: 12px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(92, 62, 53, 0.25);
            margin-top: 15px;
        }
        .apply-filter-btn:hover { background-color: #432820; }

        /* --- MAIN MENU COFFEE GRID & CARDS --- */
        .coffee-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(265px, 265px));
            gap: 24px;
            justify-content: center;
        }
        .react-coffee-card {
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(78, 52, 46, 0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            width: 265px;
            height: 410px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-sizing: border-box;
            border: 1px solid rgba(0, 0, 0, 0.04);
        }
        .react-coffee-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(78, 52, 46, 0.12);
        }
        .coffee-img-wrap {
            width: 100%;
            height: 175px;
            overflow: hidden;
            flex-shrink: 0;
            position: relative;
        }
        .coffee-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease-in-out;
        }
        .react-coffee-card:hover .coffee-img-wrap img {
            transform: scale(1.06);
        }
        .card-wishlist-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: none;
            background: rgba(255, 255, 255, 0.92);
            color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
            cursor: pointer;
            transition: transform 0.2s ease;
            z-index: 2;
        }
        .card-wishlist-btn:hover { transform: scale(1.1); }
        .coffee-card-details {
            padding: 18px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-grow: 1;
        }
        .item-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.15rem;
            color: #4a2c20;
            margin-bottom: 6px;
            font-weight: 600;
            height: 24px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }
        .item-desc {
            font-family: 'Outfit', sans-serif;
            font-size: 0.85rem;
            color: #7f8c8d;
            margin-bottom: 12px;
            line-height: 1.4;
            height: 50px;
            overflow-y: auto;
            padding-right: 3px;
        }
        .item-price-rating {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .item-price {
            font-family: 'Outfit', sans-serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: #e67e22;
        }
        .rating-badge {
            background-color: #fffbeb;
            border: 1px solid #fde68a;
            color: #b45309;
            font-weight: 700;
            font-size: 0.85rem;
            padding: 3px 10px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .rating-badge i { color: #f59e0b; font-size: 0.75rem; }
        .btn-card-cart {
            width: 100%;
            background-color: #5c3e35;
            color: #ffffff;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            padding: 10px 0;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-card-cart:hover {
            background-color: #432820;
            box-shadow: 0 4px 12px rgba(67, 40, 32, 0.25);
        }
        .btn-card-cart.btn-disabled {
            background-color: #e0e0e0 !important;
            color: #888888 !important;
            cursor: not-allowed;
        }

        /* Highlight Animation for Selected Item */
        @keyframes highlightGlow {
            0% { box-shadow: 0 0 0 4px rgba(230, 126, 34, 0.9); transform: scale(1.02); }
            50% { box-shadow: 0 0 0 8px rgba(230, 126, 34, 0.4); transform: scale(1.03); }
            100% { box-shadow: 0 12px 25px rgba(78, 52, 46, 0.12); transform: scale(1); }
        }
        .highlight-item {
            animation: highlightGlow 1s ease-in-out 3;
            border: 2px solid #e67e22 !important;
        }
    </style>
</head>
<body>

    <?php include 'customer_navbar.php'; ?>

    <!-- Main Content -->
    <main class="container dashboard-page py-4 pb-5">

        <!-- Banner -->
        <div class="menu-hero-banner mb-5 mt-2 rounded-5 position-relative overflow-hidden shadow-lg" style="background: url('https://images.unsplash.com/photo-1497935586351-b67a49e012bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat; min-height: 260px; display: flex; align-items: center;">
            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(90deg, rgba(26,24,21,0.95) 0%, rgba(26,24,21,0.75) 50%, rgba(26,24,21,0.1) 100%);"></div>
            <div class="position-relative z-1 p-4 p-md-5 w-100">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <div class="d-inline-block mb-2 px-3 py-1 rounded-pill" style="background: rgba(212, 163, 115, 0.2); border: 1px solid rgba(212, 163, 115, 0.3);">
                            <span class="text-primary fw-bold" style="font-size: 0.8rem;"><i class="fa-solid fa-mug-hot me-2"></i>PREMIUM SELECTION</span>
                        </div>
                        <h1 class="fw-bold mb-2 text-white" style="font-family: 'Playfair Display', serif; font-size: 2.8rem;">
                            Explore Our <span style="color: var(--primary); font-style: italic;">Artisanal</span> Menu
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <?php if (isset($_GET['claim_offer'])): ?>
            <div class="alert alert-success rounded-4 mb-4 shadow-sm">
                <i class="fa-solid fa-circle-check me-2"></i> Offer applied successfully! Discount activated for your order.
            </div>
        <?php endif; ?>

        <!-- 1. Recommended for you Section -->
        <div class="mb-5">
            <div class="d-flex justify-content-between align-items-end mb-4 border-bottom pb-3" style="border-color: rgba(212,163,115,0.2) !important;">
                <h2 class="section-heading mb-0"><i class="fa-solid fa-star text-warning me-2"></i> Recommended for you</h2>
                <a href="#" class="view-all-link" onclick="openRecommendedModal(); return false;">View All <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>

            <div class="row g-4">
                <?php if (!empty($recommended_items)): ?>
                    <?php foreach ($recommended_items as $rec): ?>
                        <?php
                            $rImg = resolveCustomerMenuImg($rec['image_url'] ?? '', $rec['title']);
                            $recJsPayload = [
                                'id' => intval($rec['id']),
                                'title' => $rec['title'],
                                'price' => (float)$rec['price'],
                                'category' => $rec['category'] ?? '',
                                'image' => $rec['image_url'] ?? '',
                                'image_resolved' => $rImg
                            ];
                        ?>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="rec-grid-card" onclick='scrollToMenuItem(<?php echo json_encode($rec["title"]); ?>, <?php echo htmlspecialchars(json_encode($recJsPayload), ENT_QUOTES, "UTF-8"); ?>)' style="cursor: pointer;">
                                <div class="text-center mb-3">
                                    <img src="<?php echo htmlspecialchars($rImg); ?>" alt="<?php echo htmlspecialchars($rec['title']); ?>" class="rounded-circle shadow-sm" style="width: 85px; height: 85px; object-fit: cover; border: 2px solid rgba(212,163,115,0.3);">
                                </div>
                                <span class="rec-badge-pill">Trending</span>
                                <h4 class="fw-bold mb-2 text-truncate" style="font-family: 'Playfair Display', serif; font-size: 1.15rem; color: #1a1815;"><?php echo htmlspecialchars($rec['title']); ?></h4>
                                <div class="d-flex align-items-center justify-content-between mt-3">
                                    <span class="fw-bold text-warning fs-5">₹<?php echo number_format($rec['price'], 0); ?></span>
                                    <button type="button" data-wishlist-id="<?php echo intval($rec['id']); ?>" class="btn btn-sm rounded-circle text-muted shadow-sm" style="background: rgba(212,163,115,0.15); width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;" onclick='event.stopPropagation(); toggleWishlist(<?php echo htmlspecialchars(json_encode($recJsPayload), ENT_QUOTES, "UTF-8"); ?>, this)'><i class="fa-regular fa-heart"></i></button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- 2. FULL CRAFTED MENU SECTION (Matches public menu.php layout) -->
        <div id="crafted-menu-section" class="mb-5 pt-4 border-top" style="border-color: rgba(212,163,115,0.2) !important;">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <span class="text-uppercase fw-bold small" style="letter-spacing: 2px; color: #b58453;">Full Menu</span>
                    <h2 class="section-heading mb-0"><i class="fa-solid fa-mug-saucer me-2" style="color: #5c3e35;"></i> Our Crafted Menu</h2>
                </div>
            </div>

            <!-- SEARCH BAR -->
            <div class="row justify-content-center mb-4">
                <div class="col-lg-6 col-md-8 text-center">
                    <div class="position-relative d-inline-block w-100" style="max-width: 460px;">
                        <i class="fa-solid fa-magnifying-glass text-muted position-absolute" style="left: 20px; top: 50%; transform: translateY(-50%);"></i>
                        <input type="text" id="search-box" class="form-control shadow-sm" placeholder="Search Coffee..." oninput="filterMenu()" onfocus="stopPlaceholder()" onblur="restartPlaceholder()" style="padding: 12px 20px 12px 45px; border-radius: 50px; border: 1px solid rgba(212, 163, 115, 0.5);">
                    </div>
                </div>
            </div>

            <!-- HORIZONTAL CATEGORY CARDS -->
            <div class="category-scroll-container">
                <div class="cat-card-item active-cat" data-cat="All" onclick="selectCategoryCard('All', this)">
                    <div class="cat-card-img">🍽️</div>
                    <span>All</span>
                </div>
                <?php foreach ($categoriesList as $catName => $subCats): ?>
                    <?php
                        $emoji = "☕";
                        $lowerCat = strtolower($catName);
                        if (strpos($lowerCat, 'coffee') !== false) { $emoji = "☕"; }
                        elseif (strpos($lowerCat, 'smoothie') !== false || strpos($lowerCat, 'shake') !== false) { $emoji = "🥤"; }
                        elseif (strpos($lowerCat, 'cold drink') !== false || strpos($lowerCat, 'drink') !== false || strpos($lowerCat, 'beverage') !== false || strpos($lowerCat, 'juice') !== false) { $emoji = "🧃"; }
                        elseif (strpos($lowerCat, 'dessert') !== false || strpos($lowerCat, 'cake') !== false || strpos($lowerCat, 'pastry') !== false) { $emoji = "🍰"; }
                        elseif (strpos($lowerCat, 'garlic') !== false || strpos($lowerCat, 'bread') !== false || strpos($lowerCat, 'snack') !== false) { $emoji = "🥖"; }
                        elseif (strpos($lowerCat, 'pizza') !== false) { $emoji = "🍕"; }
                        elseif (strpos($lowerCat, 'sandwich') !== false || strpos($lowerCat, 'burger') !== false) { $emoji = "🥪"; }
                        elseif (strpos($lowerCat, 'rice') !== false || strpos($lowerCat, 'meal') !== false) { $emoji = "🍛"; }
                    ?>
                    <div class="cat-card-item" data-cat="<?php echo htmlspecialchars($catName, ENT_QUOTES, 'UTF-8'); ?>" onclick="selectCategoryCard('<?php echo htmlspecialchars($catName, ENT_QUOTES, 'UTF-8'); ?>', this)">
                        <div class="cat-card-img"><?php echo $emoji; ?></div>
                        <span><?php echo htmlspecialchars($catName); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- FILTER BUTTONS -->
            <div class="filter-toggle-container">
                <button type="button" class="filter-open-btn" onclick="toggleSidebar(true)">Filters & Price Range ☰</button>
                <button type="button" id="clear-filters-btn" class="reset-filter-link-main" style="display: none;" onclick="resetFilters()">Clear Filters ✕</button>
            </div>

            <!-- FILTER SIDEBAR OVERLAY -->
            <div id="sidebar-overlay-bg" class="sidebar-overlay" onclick="toggleSidebar(false)">
                <aside class="filter-sidebar" onclick="event.stopPropagation()">
                    <div>
                        <div class="sidebar-header">
                            <h3>Advanced Filters ☰</h3>
                            <button type="button" class="close-sidebar-btn" onclick="toggleSidebar(false)">✕</button>
                        </div>

                        <div class="sidebar-section">
                            <h4 id="price-slider-title">Price Range (Up to ₹<?php echo $maxMenuPrice; ?>)</h4>
                            <input type="range" id="price-range-input" min="50" max="<?php echo $maxMenuPrice; ?>" step="10" value="<?php echo $maxMenuPrice; ?>" class="price-slider" oninput="updatePriceLabel(this.value); filterMenu();"/>
                            <div class="price-labels">
                                <span>Min: ₹50</span>
                                <span>Max: ₹<?php echo $maxMenuPrice; ?></span>
                            </div>
                        </div>

                        <div class="sidebar-section">
                            <h4>Main Menu</h4>
                            <div class="filter-options">
                                <label class="filter-radio-label">
                                    <input type="radio" name="mainCat" id="main-cat-all" value="All" checked onclick="setCategory('All')">
                                    <span>All Items</span>
                                </label>
                                <?php foreach ($categoriesList as $mainCategory => $subCategories): ?>
                                    <label class="filter-radio-label">
                                        <input type="radio" name="mainCat" value="<?php echo htmlspecialchars($mainCategory); ?>" onclick="setCategory('<?php echo htmlspecialchars($mainCategory, ENT_QUOTES, 'UTF-8'); ?>')">
                                        <span><?php echo htmlspecialchars($mainCategory); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div id="dynamic-sub-section" class="sidebar-section" style="display: none;">
                            <h4 id="sub-section-title">Type</h4>
                            <div class="filter-options" id="sub-options-wrapper"></div>
                        </div>
                    </div>

                    <button type="button" class="apply-filter-btn" onclick="toggleSidebar(false)">Apply Filters</button>
                </aside>
            </div>

            <!-- FULL MENU GRID -->
            <div class="menu-items-content">
                <div class="coffee-grid" id="menu-items-grid">
                    <?php if (!empty($allMenuItems)): ?>
                        <?php foreach ($allMenuItems as $item): ?>
                            <?php
                                $imgSrc = resolveCustomerMenuImg($item['image_url'] ?? '', $item['title']);
                                $itemOrderPayload = [
                                    "id" => intval($item["id"]),
                                    "title" => $item["title"],
                                    "price" => (float)$item["price"],
                                    "category" => $item["category"] ?? '',
                                    "image" => $item["image_url"] ?? '',
                                    "image_resolved" => $imgSrc,
                                    "is_offer_item" => false
                                ];
                            ?>
                            <div class="menu-card-item"
                                 data-category="<?php echo htmlspecialchars($item['category']); ?>"
                                 data-sub-category="<?php echo htmlspecialchars($item['sub_category'] ?? ''); ?>"
                                 data-price="<?php echo (float)$item['price']; ?>"
                                 data-title="<?php echo htmlspecialchars(strtolower($item['title'])); ?>">

                                <div class="react-coffee-card">
                                    <div class="coffee-img-wrap">
                                        <img src="<?php echo htmlspecialchars($imgSrc); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                                        <button type="button" class="card-wishlist-btn" data-wishlist-id="<?php echo intval($item['id']); ?>" title="Save to Wishlist" onclick='event.stopPropagation(); toggleWishlist(<?php echo htmlspecialchars(json_encode($itemOrderPayload), ENT_QUOTES, "UTF-8"); ?>, this)'>
                                            <i class="fa-regular fa-heart"></i>
                                        </button>
                                    </div>

                                    <div class="coffee-card-details">
                                        <div>
                                            <h3 class="item-title"><?php echo htmlspecialchars($item['title']); ?></h3>
                                            <div class="item-desc"><?php echo htmlspecialchars($item['description'] ?? ''); ?></div>
                                        </div>

                                        <div>
                                            <div class="item-price-rating">
                                                <div class="item-price">₹<?php echo number_format($item['price'], 0); ?></div>
                                                <div class="rating-badge">
                                                    <i class="fa-solid fa-star"></i> <?php echo htmlspecialchars($item['rating'] ?? '4.5'); ?>
                                                </div>
                                            </div>

                                            <?php if (($item['availability'] ?? 'available') === 'available'): ?>
                                                <button type="button" class="btn-card-cart" onclick='addToOrderCart(<?php echo htmlspecialchars(json_encode($itemOrderPayload), ENT_QUOTES, "UTF-8"); ?>)'>
                                                    Add to Cart
                                                </button>
                                            <?php else: ?>
                                                <button type="button" class="btn-card-cart btn-disabled" disabled>
                                                    Unavailable
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-5 w-100" style="grid-column: 1 / -1;">
                            <p class="text-muted fs-5">No menu items found in database!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <p id="no-items-msg" class="text-center text-muted fs-5 mt-4" style="display: none;">
                No items found matching your filter!
            </p>
        </div>

        <!-- 3. Recently Viewed / Ordered Section -->
        <div class="mt-5 pt-4 border-top" style="border-color: rgba(212,163,115,0.2) !important;">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <h2 class="section-heading mb-0" style="font-size: 1.5rem;"><i class="fa-regular fa-clock text-warning me-2"></i> Recently Viewed</h2>
                <a href="#" class="view-all-link" onclick="openRecentViewedModal(); return false;">View All <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>

            <div class="row g-4" id="recent-items-row">
                <?php if (!empty($recent_items)): ?>
                    <?php foreach ($recent_items as $rec_view): ?>
                        <?php
                            $rViewImg = resolveCustomerMenuImg($rec_view['image_url'] ?? '', $rec_view['title']);
                            $recViewPayload = [
                                'id' => intval($rec_view['id']),
                                'title' => $rec_view['title'],
                                'price' => (float)$rec_view['price'],
                                'category' => $rec_view['category'] ?? '',
                                'image' => $rec_view['image_url'] ?? '',
                                'image_resolved' => $rViewImg
                            ];
                        ?>
                        <div class="col-12 col-md-6 col-xl-4">
                            <a href="#" onclick='scrollToMenuItem(<?php echo json_encode($rec_view["title"]); ?>, <?php echo htmlspecialchars(json_encode($recViewPayload), ENT_QUOTES, "UTF-8"); ?>); return false;' class="recent-card">
                                <img src="<?php echo htmlspecialchars($rViewImg); ?>" class="recent-card-img" alt="<?php echo htmlspecialchars($rec_view['title']); ?>">
                                <div>
                                    <p class="recent-card-title"><?php echo htmlspecialchars($rec_view['title']); ?></p>
                                    <span class="recent-card-price">₹<?php echo number_format($rec_view['price'], 0); ?></span>
                                </div>
                                <div class="recent-card-action">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </main>

    <!-- RECOMMENDED VIEW ALL MODAL -->
    <div id="recommendedViewAllModal" class="cart-modal-overlay" style="display: none;" onclick="closeRecommendedModal()">
        <div class="cart-modal-card" style="max-width: 680px;" onclick="event.stopPropagation()">
            <div class="modal-header d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom border-secondary-subtle">
                <div>
                    <h2 class="m-0" style="font-size: 1.45rem; color: #4e342e;">Recommended For You <i class="fa-solid fa-star text-warning ms-1"></i></h2>
                    <small class="text-muted">Hand-picked artisanal selections based on your taste</small>
                </div>
                <button type="button" class="close-modal-btn border-0 bg-transparent fs-4 fw-bold" onclick="closeRecommendedModal()" style="cursor: pointer; color: #888;">&times;</button>
            </div>
            <div class="modal-cart-body-scrollable" id="recommended-viewall-body" style="display: flex; flex-direction: column; gap: 10px;"></div>
        </div>
    </div>

    <!-- RECENTLY VIEWED VIEW ALL MODAL -->
    <div id="recentViewedModal" class="cart-modal-overlay" style="display: none;" onclick="closeRecentViewedModal()">
        <div class="cart-modal-card" style="max-width: 640px;" onclick="event.stopPropagation()">
            <div class="modal-header d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom border-secondary-subtle">
                <div>
                    <h2 class="m-0" style="font-size: 1.45rem; color: #4e342e;">Recently Viewed & Ordered <i class="fa-regular fa-clock text-warning ms-1"></i></h2>
                    <small class="text-muted">Your recent menu activity & past favourites</small>
                </div>
                <button type="button" class="close-modal-btn border-0 bg-transparent fs-4 fw-bold" onclick="closeRecentViewedModal()" style="cursor: pointer; color: #888;">&times;</button>
            </div>
            <div class="modal-cart-body-scrollable" id="recent-viewall-body" style="display: flex; flex-direction: column; gap: 10px;"></div>
            <div class="pt-2 border-top border-secondary-subtle d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="clearRecentHistory()">Clear Viewed History</button>
                <button type="button" class="btn btn-sm rounded-pill px-4 fw-bold text-white" style="background:#5c3e35;" onclick="closeRecentViewedModal()">Close</button>
            </div>
        </div>
    </div>

    <script>
        const RECENT_VIEWED_KEY = 'cafe_recent_viewed_u<?php echo $user_id; ?>';
        const categorySubMap = <?php echo json_encode($categoriesList); ?>;
        const allRecommendedItemsData = <?php echo json_encode($allRecommendedJs); ?>;
        const allRecentDbItemsData = <?php echo json_encode($allRecentDbJs); ?>;

        let selectedMainCat = 'All';
        let selectedSubCat = 'All';

        // Dynamic Placeholder Typing Effect
        const placeholders = ["Search Coffee...", "Search Pizza...", "Search Sandwiches...", "Search Desserts...", "Search Cold Drinks..."];
        let placeholderIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        let placeholderTimer = null;

        function typePlaceholder() {
            const searchInput = document.getElementById('search-box');
            if (!searchInput) return;
            const currentText = placeholders[placeholderIndex];
            if (isDeleting) {
                searchInput.placeholder = currentText.substring(0, charIndex - 1);
                charIndex--;
            } else {
                searchInput.placeholder = currentText.substring(0, charIndex + 1);
                charIndex++;
            }

            if (!isDeleting && charIndex === currentText.length) {
                placeholderTimer = setTimeout(() => { isDeleting = true; typePlaceholder(); }, 1800);
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                placeholderIndex = (placeholderIndex + 1) % placeholders.length;
                placeholderTimer = setTimeout(typePlaceholder, 500);
            } else {
                placeholderTimer = setTimeout(typePlaceholder, isDeleting ? 50 : 100);
            }
        }

        function stopPlaceholder() {
            clearTimeout(placeholderTimer);
            const searchInput = document.getElementById('search-box');
            if (searchInput) searchInput.placeholder = "Search menu...";
        }

        function restartPlaceholder() {
            const searchInput = document.getElementById('search-box');
            if (searchInput && searchInput.value === "") {
                typePlaceholder();
            }
        }

        // Scroll & highlight an item inside Our Crafted Menu
        function scrollToMenuItem(title, itemPayload) {
            if (itemPayload) {
                recordRecentlyViewed(itemPayload);
            }
            const query = String(title || '').toLowerCase().trim();
            if (!query) return;

            resetFilters();
            const searchBox = document.getElementById('search-box');
            if (searchBox) searchBox.value = '';

            const cards = document.querySelectorAll('#menu-items-grid .menu-card-item');
            let matched = false;
            cards.forEach(card => {
                const cTitle = card.getAttribute('data-title') || '';
                if (!matched && cTitle.includes(query)) {
                    matched = true;
                    card.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    const inner = card.querySelector('.react-coffee-card');
                    if (inner) {
                        inner.classList.remove('highlight-item');
                        void inner.offsetWidth;
                        inner.classList.add('highlight-item');
                        setTimeout(() => inner.classList.remove('highlight-item'), 3100);
                    }
                }
            });
        }

        // Track Recently Viewed items per customer
        function loadRecentViewedLocal() {
            try {
                const raw = localStorage.getItem(RECENT_VIEWED_KEY);
                const parsed = raw ? JSON.parse(raw) : [];
                return Array.isArray(parsed) ? parsed : [];
            } catch (e) {
                return [];
            }
        }

        window.recordRecentlyViewed = function (item) {
            if (!item || !item.title) return;
            let list = loadRecentViewedLocal();
            list = list.filter(x => String(x.id) !== String(item.id) && x.title !== item.title);
            list.unshift({
                id: item.id,
                title: item.title,
                category: item.category || '',
                price: parseFloat(item.price) || 0,
                image: item.image || '',
                image_resolved: item.image_resolved || (item.image ? '../' + item.image : ''),
                source_label: 'Viewed'
            });
            if (list.length > 12) list = list.slice(0, 12);
            try {
                localStorage.setItem(RECENT_VIEWED_KEY, JSON.stringify(list));
            } catch (e) {}
            renderRecentSectionRow();
        };

        function getMergedRecentItems() {
            const localItems = loadRecentViewedLocal();
            const merged = [];
            const seen = new Set();

            localItems.forEach(it => {
                const key = String(it.id || it.title).toLowerCase();
                if (!seen.has(key)) {
                    seen.add(key);
                    merged.push(it);
                }
            });
            allRecentDbItemsData.forEach(it => {
                const key = String(it.id || it.title).toLowerCase();
                if (!seen.has(key)) {
                    seen.add(key);
                    merged.push(it);
                }
            });
            return merged;
        }

        function renderRecentSectionRow() {
            const row = document.getElementById('recent-items-row');
            if (!row) return;
            const localItems = loadRecentViewedLocal();
            if (localItems.length === 0) return;

            const top3 = getMergedRecentItems().slice(0, 3);
            row.innerHTML = '';
            top3.forEach(item => {
                const col = document.createElement('div');
                col.className = 'col-12 col-md-6 col-xl-4';
                const imgSrc = item.image_resolved || (item.image ? '../' + item.image : 'https://placehold.co/100x100/5c3e35/ffffff?text=Item');
                col.innerHTML = `
                    <a href="#" class="recent-card">
                        <img src="${imgSrc}" class="recent-card-img" alt="">
                        <div>
                            <p class="recent-card-title">${escapeMenuHtml(item.title)}</p>
                            <span class="recent-card-price">₹${Number(item.price).toFixed(0)}</span>
                        </div>
                        <div class="recent-card-action">
                            <i class="fa-solid fa-arrow-right"></i>
                        </div>
                    </a>
                `;
                col.querySelector('a').addEventListener('click', function (e) {
                    e.preventDefault();
                    scrollToMenuItem(item.title, item);
                });
                row.appendChild(col);
            });
        }

        // View All Modals: Recommended & Recently Viewed
        function openRecommendedModal() {
            const modal = document.getElementById('recommendedViewAllModal');
            const body = document.getElementById('recommended-viewall-body');
            if (!modal || !body) return;

            body.innerHTML = '';
            if (allRecommendedItemsData.length === 0) {
                body.innerHTML = '<p class="text-center text-muted py-4">No recommended items available right now.</p>';
            } else {
                allRecommendedItemsData.forEach(item => {
                    const row = document.createElement('div');
                    row.className = 'd-flex justify-content-between align-items-center p-2 rounded-4 border bg-light gap-2';
                    row.innerHTML = `
                        <div class="d-flex align-items-center gap-3 overflow-hidden" style="cursor:pointer;" data-action="view">
                            <img src="${item.image_resolved}" alt="" style="width:52px;height:52px;border-radius:12px;object-fit:cover;flex-shrink:0;">
                            <div class="text-truncate">
                                <div class="fw-bold text-dark text-truncate">${escapeMenuHtml(item.title)}</div>
                                <small class="text-muted">${escapeMenuHtml(item.category || 'Special')} &middot; <strong style="color:#e67e22;">₹${Number(item.price).toFixed(0)}</strong></small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <button type="button" data-wishlist-id="${item.id}" class="btn btn-sm rounded-circle border bg-white" style="width:34px;height:34px;" title="Save to Wishlist"><i class="fa-regular fa-heart"></i></button>
                            <button type="button" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background:#5c3e35;" data-action="cart">+ Cart</button>
                        </div>
                    `;
                    row.querySelector('[data-action="view"]').addEventListener('click', () => {
                        closeRecommendedModal();
                        scrollToMenuItem(item.title, item);
                    });
                    row.querySelector('[data-wishlist-id]').addEventListener('click', function (e) {
                        e.stopPropagation();
                        toggleWishlist(item, this);
                    });
                    row.querySelector('[data-action="cart"]').addEventListener('click', () => {
                        addToOrderCart(item);
                    });
                    body.appendChild(row);
                });
            }
            if (typeof window.syncWishlistHeartButtons === 'function') {
                window.syncWishlistHeartButtons();
            }
            modal.style.display = 'flex';
        }

        function closeRecommendedModal() {
            const modal = document.getElementById('recommendedViewAllModal');
            if (modal) modal.style.display = 'none';
        }

        function openRecentViewedModal() {
            const modal = document.getElementById('recentViewedModal');
            const body = document.getElementById('recent-viewall-body');
            if (!modal || !body) return;

            const merged = getMergedRecentItems();
            body.innerHTML = '';

            if (merged.length === 0) {
                body.innerHTML = '<p class="text-center text-muted py-4">You have not viewed or ordered any items yet.</p>';
            } else {
                merged.forEach(item => {
                    const imgSrc = item.image_resolved || (item.image ? '../' + item.image : 'https://placehold.co/100x100/5c3e35/ffffff?text=Item');
                    const badgeColor = item.source_label === 'Viewed' ? 'bg-info-subtle text-info-emphasis' : 'bg-warning-subtle text-warning-emphasis';
                    const row = document.createElement('div');
                    row.className = 'd-flex justify-content-between align-items-center p-2 rounded-4 border bg-light gap-2';
                    row.innerHTML = `
                        <div class="d-flex align-items-center gap-3 overflow-hidden" style="cursor:pointer;" data-action="view">
                            <img src="${imgSrc}" alt="" style="width:52px;height:52px;border-radius:12px;object-fit:cover;flex-shrink:0;">
                            <div class="text-truncate">
                                <div class="fw-bold text-dark text-truncate">${escapeMenuHtml(item.title)} <span class="badge rounded-pill ${badgeColor} ms-1" style="font-size:0.65rem;">${escapeMenuHtml(item.source_label || 'Recent')}</span></div>
                                <small class="text-muted">${escapeMenuHtml(item.category || 'Menu Item')} &middot; <strong style="color:#e67e22;">₹${Number(item.price).toFixed(0)}</strong></small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2" data-action="view">Find</button>
                            <button type="button" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background:#5c3e35;" data-action="cart">+ Cart</button>
                        </div>
                    `;
                    row.querySelectorAll('[data-action="view"]').forEach(el => {
                        el.addEventListener('click', () => {
                            closeRecentViewedModal();
                            scrollToMenuItem(item.title, item);
                        });
                    });
                    row.querySelector('[data-action="cart"]').addEventListener('click', () => {
                        addToOrderCart(item);
                    });
                    body.appendChild(row);
                });
            }
            modal.style.display = 'flex';
        }

        function closeRecentViewedModal() {
            const modal = document.getElementById('recentViewedModal');
            if (modal) modal.style.display = 'none';
        }

        function clearRecentHistory() {
            try { localStorage.removeItem(RECENT_VIEWED_KEY); } catch (e) {}
            openRecentViewedModal();
        }

        // Category & Menu Filtering
        function selectCategoryCard(catName, element) {
            document.querySelectorAll('.cat-card-item').forEach(card => card.classList.remove('active-cat'));
            if (element) element.classList.add('active-cat');
            setCategory(catName);
            const radio = document.querySelector(`input[name="mainCat"][value="${CSS.escape(catName)}"]`);
            if (radio) radio.checked = true;
            const allRadio = document.getElementById('main-cat-all');
            if (catName === 'All' && allRadio) allRadio.checked = true;
        }

        function toggleSidebar(isOpen) {
            const overlay = document.getElementById('sidebar-overlay-bg');
            if (overlay) overlay.classList.toggle('active', !!isOpen);
        }

        function updatePriceLabel(val) {
            document.getElementById('price-slider-title').innerText = `Price Range (Up to ₹${val})`;
            document.getElementById('clear-filters-btn').style.display = 'inline-block';
        }

        function setCategory(cat) {
            selectedMainCat = cat;
            selectedSubCat = 'All';
            document.querySelectorAll('.cat-card-item').forEach(card => {
                card.classList.toggle('active-cat', card.getAttribute('data-cat') === cat);
            });
            const clearBtn = document.getElementById('clear-filters-btn');
            if (clearBtn) clearBtn.style.display = (cat === 'All') ? 'none' : 'inline-block';

            const subSection = document.getElementById('dynamic-sub-section');
            const subTitle = document.getElementById('sub-section-title');
            const subWrapper = document.getElementById('sub-options-wrapper');

            if (cat === 'All') {
                subSection.style.display = 'none';
                subWrapper.innerHTML = '';
            } else if (categorySubMap[cat] && categorySubMap[cat].length > 0) {
                subSection.style.display = 'block';
                subTitle.innerText = `${cat} Type`;

                let html = `
                    <label class="filter-radio-label">
                        <input type="radio" name="subCatGroup" value="All" checked onclick="setSubCategory('All')">
                        <span>All ${escapeMenuHtml(cat)}</span>
                    </label>
                `;
                categorySubMap[cat].forEach(sub => {
                    html += `
                        <label class="filter-radio-label">
                            <input type="radio" name="subCatGroup" value="${escapeMenuHtml(sub)}" onclick='setSubCategory(${JSON.stringify(sub)})'>
                            <span>☕ ${escapeMenuHtml(sub)}</span>
                        </label>
                    `;
                });
                subWrapper.innerHTML = html;
            } else {
                subSection.style.display = 'none';
                subWrapper.innerHTML = '';
            }
            filterMenu();
        }

        function setSubCategory(subCat) {
            selectedSubCat = subCat;
            filterMenu();
        }

        function resetFilters() {
            const slider = document.getElementById('price-range-input');
            if (slider) {
                slider.value = slider.max;
                updatePriceLabel(slider.max);
            }
            const allRadio = document.getElementById('main-cat-all');
            if (allRadio) allRadio.checked = true;
            document.querySelectorAll('.cat-card-item').forEach((card, idx) => {
                card.classList.toggle('active-cat', idx === 0);
            });
            document.getElementById('dynamic-sub-section').style.display = 'none';
            selectedMainCat = 'All';
            selectedSubCat = 'All';
            document.getElementById('clear-filters-btn').style.display = 'none';
            filterMenu();
        }

        function filterMenu() {
            const query = (document.getElementById('search-box')?.value || '').toLowerCase().trim();
            const maxPrice = parseFloat(document.getElementById('price-range-input')?.value || 99999);
            const items = document.querySelectorAll('#menu-items-grid .menu-card-item');
            let visibleCount = 0;

            items.forEach(item => {
                const itemCat = item.getAttribute('data-category');
                const itemSubCat = item.getAttribute('data-sub-category') || '';
                const itemPrice = parseFloat(item.getAttribute('data-price'));
                const itemTitle = item.getAttribute('data-title') || '';

                const matchesMainCat = (selectedMainCat === 'All' || itemCat === selectedMainCat);
                const matchesSubCat = (selectedSubCat === 'All' || itemSubCat === selectedSubCat);
                const matchesSearch = itemTitle.includes(query);
                const matchesPrice = (itemPrice <= maxPrice);

                let isValid = matchesMainCat && matchesPrice && matchesSearch;
                if (selectedMainCat !== 'All' && selectedSubCat !== 'All') {
                    isValid = isValid && matchesSubCat;
                }

                item.style.display = isValid ? 'block' : 'none';
                if (isValid) visibleCount++;
            });

            const noItemsMsg = document.getElementById('no-items-msg');
            if (noItemsMsg) noItemsMsg.style.display = (visibleCount === 0) ? 'block' : 'none';
        }

        function escapeMenuHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        document.addEventListener("DOMContentLoaded", function () {
            renderRecentSectionRow();
            typePlaceholder();

            const urlParams = new URLSearchParams(window.location.search);

            // Handle highlight from Dashboard / Wishlist
            const highlightName = urlParams.get('highlight');
            if (highlightName) {
                setTimeout(() => scrollToMenuItem(highlightName), 200);
            }

            // Handle category filter URL parameter
            const catParam = urlParams.get('categories');
            if (catParam) {
                setCategory(catParam);
                const radioBtn = document.querySelector(`input[name="mainCat"][value="${CSS.escape(catParam)}"]`);
                if (radioBtn) radioBtn.checked = true;
            }

            // Handle claim_offer via shared customer_navbar Order Cart
            const claimOfferId = urlParams.get('claim_offer');
            if (claimOfferId && typeof window.applyClaimedOffer === 'function') {
                const discountVal = <?php echo $claimOfferDiscount > 0 ? $claimOfferDiscount : 20.0; ?>;
                const dbOfferItems = <?php echo json_encode($claimOfferPhpItems); ?>;
                window.applyClaimedOffer(dbOfferItems, discountVal);
                window.history.replaceState({}, document.title, window.location.pathname);
            }
        });
    </script>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
