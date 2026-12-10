<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<?php 
include 'includes/header.php'; 
require_once 'includes/db.php'; 

// 🎉 URL માંથી claim_offer પકડીને ડેટાબેઝમાંથી આઇટમ્સ અને ડિસ્કાઉન્ટ લાવો
$claimOfferPhpItems = [];
$claimOfferDiscount = 0.0; 

if (isset($_GET['claim_offer'])) {
    $offer_id = intval($_GET['claim_offer']);
    if ($offer_id > 0) {
        // ૧. offers ટેબલમાંથી આ ઓફરનું ડિસ્કાઉન્ટ (%) ફેચ કરો
        $offer_q = mysqli_query($conn, "SELECT discount FROM offers WHERE id = $offer_id LIMIT 1");
        if ($offer_q && mysqli_num_rows($offer_q) > 0) {
            $offer_row = mysqli_fetch_assoc($offer_q);
            $claimOfferDiscount = (float)$offer_row['discount'];
        }

        // ૨. આ offer_id સાથે જોડાયેલી આઇટમ્સ લાવો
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
                        "is_offer_item" => true // 👈 આ સ્પેશિયલ ફ્લેગ જેથી ખબર પડે કે આ ઓફરની આઇટમ છે
                    ];
                }
            }
        }
    }
}

// 🔌 ૧. ડેટાબેઝમાંથી એક્ટિવ કેટેગરીઝ અને સબ-કેટેગરીઝ લાવો (સાઇડબાર માટે)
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

// 📝 ૨. ડેટાબેઝમાંથી મેનુ આઇટમો લાવો
$menuQuery = "SELECT * FROM menu_items ORDER BY id ASC";
$menuResult = mysqli_query($conn, $menuQuery);

$menuItems = [];
if ($menuResult && mysqli_num_rows($menuResult) > 0) {
    while ($row = mysqli_fetch_assoc($menuResult)) {
        $menuItems[] = $row;
    }
}
?>

<!-- Custom Enhancements & Card Styling for Menu Page -->
<style>
    /* Menu Hero Section */
    .menu-hero {
        background: url('https://images.unsplash.com/photo-1497935586351-b67a49e012bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover fixed;
        min-height: 45vh;
        position: relative;
        padding-top: 100px;
        padding-bottom: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .menu-hero::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(30, 26, 22, 0.7);
        z-index: 0;
    }
    .section-subtitle {
        display: inline-block;
        color: #ffffff !important;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 3px;
        padding: 8px 26px;
        border: 1.5px solid #ffffff;
        border-radius: 50px;
        background: transparent;
        margin-bottom: 1rem;
    }

    /* --- 🌟 HORIZONTAL CATEGORY IMAGE CARDS --- */
    .category-scroll-container {
        display: flex;
        gap: 15px;
        overflow-x: auto;
        padding: 16px 14px 20px;
        margin-top: -8px;
        margin-bottom: 28px;
        scrollbar-width: thin;
        scrollbar-color: #d4a373 #fcf9f2;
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
        font-size: 2.2rem;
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

    /* --- 🎛️ ADVANCED FILTER SIDEBAR & TOGGLE STYLING --- */
    .filter-toggle-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 30px;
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
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-open-btn:hover {
        background-color: #432820;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(92, 62, 53, 0.3);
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

    /* Sidebar Overlay */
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
        transition: all 0.4s ease-in-out;
    }

    .sidebar-overlay.active {
        visibility: visible;
        opacity: 1;
    }

    /* Filter Sidebar Box */
    .filter-sidebar {
        background: #ffffff;
        width: 340px;
        max-width: 90%;
        height: 100%;
        padding: 25px;
        overflow-y: auto;
        box-shadow: 5px 0 30px rgba(0, 0, 0, 0.15);
        transform: translateX(-100%);
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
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
        transition: background 0.3s;
    }

    .close-sidebar-btn:hover {
        background: #5c3e35;
        color: #ffffff;
    }

    .sidebar-section {
        margin-bottom: 25px;
    }

    .sidebar-section h4 {
        font-family: 'Playfair Display', serif;
        font-size: 1.05rem;
        color: #4a2c20;
        margin-bottom: 12px;
        font-weight: 600;
    }

    /* Price Range Slider Styling */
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

    /* Filter Options (Radio Buttons) */
    .filter-options {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .filter-radio-label {
        display: flex;
        align-items: center;
        gap: 10px;
        font-family: 'Outfit', sans-serif;
        font-size: 0.95rem;
        color: #4a2c20;
        cursor: pointer;
        padding: 6px 10px;
        border-radius: 8px;
        transition: background 0.2s;
    }

    .filter-radio-label:hover {
        background-color: #fcf9f2;
    }

    .filter-radio-label input[type="radio"] {
        accent-color: #5c3e35;
        width: 18px;
        height: 18px;
        cursor: pointer;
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
        transition: all 0.3s ease;
        margin-top: 15px;
    }

    .apply-filter-btn:hover {
        background-color: #432820;
    }

    /* ☕ COFFEE GRID & REACT COFFEE CARD STYLING */
    .menu-items-content { 
        width: 100%; 
    }
    .coffee-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fill, minmax(270px, 270px)); 
        gap: 25px; 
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
        width: 270px; 
        min-width: 270px; 
        max-width: 270px; 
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
    }
    .coffee-img-wrap img { 
        width: 100%; 
        height: 100%; 
        object-fit: cover; 
        transition: transform 0.5s ease-in-out, filter 0.3s ease; 
    }
    .react-coffee-card:hover .coffee-img-wrap img { 
        transform: scale(1.08) rotate(2deg); 
        filter: brightness(1.1); 
    }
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
        box-sizing: border-box; 
    }
    .item-desc::-webkit-scrollbar { width: 4px; }
    .item-desc::-webkit-scrollbar-thumb { background-color: white; border-radius: 10px; }
    .item-desc::-webkit-scrollbar-track { background: transparent; }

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
    .rating-badge i {
        color: #f59e0b;
        font-size: 0.75rem;
    }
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

    /* 🌟 Highlight Animation for Selected Item (3 Seconds) */
    @keyframes highlightGlow {
        0% { box-shadow: 0 0 0 4px rgba(230, 126, 34, 0.9); transform: scale(1.02); }
        50% { box-shadow: 0 0 0 8px rgba(230, 126, 34, 0.4); transform: scale(1.03); }
        100% { box-shadow: 0 12px 25px rgba(78, 52, 46, 0.12); transform: scale(1); }
    }
    .highlight-item {
        animation: highlightGlow 1s ease-in-out 3;
        border: 2px solid #e67e22 !important;
    }

    /* Cart Modal Overlay & Fixed Height Scroll Container */
    .cart-modal-overlay {
        position: fixed;
        top: 0; left: 0; width: 100vw; height: 100vh;
        background: rgba(0,0,0,0.6);
        backdrop-filter: blur(5px);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .cart-modal-card {
        background: #ffffff;
        border-radius: 24px;
        padding: 22px 25px;
        width: 90%;
        max-width: 490px;
        max-height: 88vh;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 20px 40px rgba(0,0,0,0.25);
        overflow: hidden;
    }

    .modal-cart-body-scrollable {
        flex: 1;
        overflow-y: auto;
        padding-right: 4px;
        margin-bottom: 10px;
    }

    .modal-cart-body-scrollable::-webkit-scrollbar { width: 6px; }
    .modal-cart-body-scrollable::-webkit-scrollbar-track { background: #fcf9f2; border-radius: 10px; }
    .modal-cart-body-scrollable::-webkit-scrollbar-thumb { background: #d4a373; border-radius: 10px; }
    .modal-cart-body-scrollable::-webkit-scrollbar-thumb:hover { background: #5c3e35; }

    .navbar-brand h2 {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 2rem;
        color: #ffffff !important; 
    }
    .navbar-brand h2 span { color: #d4a373 !important; font-weight: 700; }
    .cart-modal-card h2 { color: #4e342e !important; }
    .cart-modal-card h2 span { color: #d4a373 !important; }

    #order-type-section h6,
    #order-type-section label,
    #order-type-section .form-label {
        color: #4e342e !important; 
    }

    #takeaway-customer-name {
        background: #fdfaf6 !important;
        color: #4e342e !important;
        border: 1px solid rgba(212, 163, 115, 0.6) !important;
    }
    #takeaway-customer-name::placeholder { color: #999 !important; }
</style>

<!-- Hero Section -->
<section class="menu-hero text-center text-white">
    <div class="container position-relative z-1 mt-4">
        <h6 class="section-subtitle">Discover Flavors</h6>
        <h1 class="display-3 fw-bold mb-3" style="font-family: var(--font-heading, sans-serif);">Our Crafted Menu</h1>
        <p class="lead mx-auto" style="max-width: 600px; opacity: 0.9;">Explore our carefully curated selection of artisanal coffees, freshly baked treats, and delicious meals.</p>
    </div>
</section>

<!-- Menu Content Section -->
<section class="section-padding" style="background-color: #fcf9f2; padding: 50px 0;">
    <div class="container">
        
        <!-- 🔍 SEARCH BAR -->
        <div class="row justify-content-center mb-4">
            <div class="col-lg-6 col-md-8 text-center">
                <div class="position-relative d-inline-block w-100" style="max-width: 450px;">
                    <i class="fa-solid fa-magnifying-glass text-muted position-absolute" style="left: 20px; top: 50%; transform: translateY(-50%);"></i>
                    <input type="text" id="search-box" class="form-control shadow-sm" placeholder="Search Coffee..." oninput="filterMenu()" onfocus="stopPlaceholder()" onblur="restartPlaceholder()" style="padding: 12px 20px 12px 45px; border-radius: 50px; border: 1px solid rgba(212, 163, 115, 0.5);">
                </div>
            </div>
        </div>

        <!-- 🌟 HORIZONTAL CATEGORY CARDS -->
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

        <div class="filter-toggle-container">
            <button class="filter-open-btn" onclick="toggleSidebar(true)">Filters & Price Range ☰</button>
            <button id="clear-filters-btn" class="reset-filter-link-main" style="display: none;" onclick="resetFilters()">Clear Filters ✕</button>
        </div>

    <main class="menu-page-layout">
        <div id="sidebar-overlay-bg" class="sidebar-overlay" onclick="toggleSidebar(false)">
            <aside class="filter-sidebar" onclick="event.stopPropagation()">
                <div class="sidebar-header">
                    <h3>Advanced Filters ☰</h3>
                    <button class="close-sidebar-btn" onclick="toggleSidebar(false)">✕</button>
                </div>
                
                <div class="sidebar-section">
                    <h4 id="price-slider-title">Price Range (Up to ₹500)</h4>
                    <input type="range" id="price-range-input" min="100" max="500" step="10" value="500" class="price-slider" oninput="updatePriceLabel(this.value); filterMenu();"/>
                    <div class="price-labels">
                        <span>Min: ₹100</span>
                        <span>Max: ₹500</span>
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
                                <input type="radio" name="mainCat" value="<?php echo htmlspecialchars($mainCategory); ?>" onclick="setCategory('<?php echo htmlspecialchars($mainCategory); ?>')">
                                <span><?php echo htmlspecialchars($mainCategory); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div id="dynamic-sub-section" class="sidebar-section" style="display: none;">
                    <h4 id="sub-section-title">Type</h4>
                    <div class="filter-options" id="sub-options-wrapper"></div>
                </div>

                <button class="apply-filter-btn" onclick="toggleSidebar(false)">Apply Filters</button>
            </aside>
        </div>
    </main>

        <!-- 🎯 COFFEE GRID -->
        <div class="menu-items-content">
            <div class="coffee-grid" id="menu-items-grid">
                <?php if (!empty($menuItems)): ?>
                    <?php foreach ($menuItems as $item): ?>
                        <div class="menu-card-item" 
                             data-category="<?php echo htmlspecialchars($item['category']); ?>" 
                             data-sub-category="<?php echo htmlspecialchars($item['sub_category'] ?? ''); ?>"
                             data-price="<?php echo (float)$item['price']; ?>"
                             data-title="<?php echo strtolower($item['title']); ?>">
                            
                            <div class="react-coffee-card">
                                <div class="coffee-img-wrap">
                                    <?php 
                                        $imgName = trim($item['image_url'] ?? '');
                                        if (!empty($imgName) && file_exists('uploads/' . $imgName)) {
                                            $imgSrc = 'uploads/' . $imgName;
                                        } elseif (!empty($imgName) && (strpos($imgName, 'http') === 0 || file_exists($imgName))) {
                                            $imgSrc = $imgName;
                                        } else {
                                            $imgSrc = 'https://placehold.co/600x400/5c3e35/ffffff?text=' . urlencode($item['title']);
                                        }
                                    ?>
                                    <img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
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
                                            <button class="btn-card-cart" onclick='addToCart(<?php echo json_encode([
                                                "id" => $item["id"],
                                                "title" => $item["title"],
                                                "price" => (float)$item["price"],
                                                "is_offer_item" => false
                                            ]); ?>)'>
                                                Add to Cart
                                            </button>
                                        <?php else: ?>
                                            <button class="btn-card-cart btn-disabled" disabled>
                                                Unavailable 🚫
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5 w-100" style="grid-column: 1 / -1;">
                        <p class="text-muted fs-5">No menu items found in database! ☕</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <p id="no-items-msg" class="text-center text-muted fs-5 mt-5" style="display: none;">
            No items found matching your filter! ☕😢
        </p>
    </div>
</section>

<!-- 🛒 CART MODAL -->
<div id="cart-modal" class="cart-modal-overlay" style="display: none;" onclick="closeCartModal()">
    <div class="cart-modal-card" onclick="event.stopPropagation()">
        
        <div class="modal-header d-flex justify-content-between align-items-center pb-2 mb-2 border-bottom border-secondary-subtle">
            <h2 class="m-0" style="font-size: 1.5rem; color: #4e342e;">Your Premium Cart 🛒</h2>
            <button class="close-modal-btn border-0 bg-transparent fs-4 fw-bold" onclick="closeCartModal()" style="cursor: pointer; color: #888;">✕</button>
        </div>

        <div class="modal-cart-body-scrollable">
            <div class="modal-cart-list" id="cart-items-wrapper" style="display: flex; flex-direction: column; gap: 10px;"></div>
            
            <div id="order-type-section" class="mt-3 pt-3 border-top border-secondary" style="display: none;">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-warning text-dark rounded-circle p-1 px-2 fw-bold" style="font-size: 0.75rem;">1</span>
                    <h6 class="text-white fw-bold m-0" style="font-size: 0.95rem; font-family: 'Playfair Display', serif;">Select Order Type</h6>
                </div>
                
                <div class="row g-2 mb-3">
                     <div class="col-6">
                            <label class="p-3 rounded-4 border d-flex align-items-center gap-3 h-100 position-relative" style="cursor: pointer; background: #FAF6F0; border-color: #d4a373 !important; transition: all 0.3s ease;" id="label-dinein">
                                <input type="radio" name="orderType" value="Dine-In" checked id="type-dinein" onclick="switchOrderType('Dine-In')" style="accent-color: #5c3e35;">
                                <div>
                                    <span class="fw-bold d-block" style="font-size: 0.85rem; color: #4e342e;">🍽️ Dine-In</span>
                                    <small style="font-size: 0.7rem; color: #7f8c8d;">Served at table</small>
                                </div>
                            </label>
                     </div>

               <div class="col-6">
                     <label class="p-3 rounded-4 border d-flex align-items-center gap-3 h-100 position-relative" style="cursor: pointer; background: #FAF6F0; border-color: rgba(212, 163, 115, 0.3) !important; transition: all 0.3s ease;" id="label-takeaway">
                         <input type="radio" name="orderType" value="Takeaway" id="type-takeaway" onclick="switchOrderType('Takeaway')" style="accent-color: #5c3e35;">
                         <div>
                            <span class="fw-bold d-block" style="font-size: 0.85rem; color: #4e342e;">🛍️ Takeaway</span>
                            <small style="font-size: 0.7rem; color: #7f8c8d;">Counter pickup</small>
                         </div>
                    </label>
                </div>
           </div>

                <div id="table-grid-container" class="mb-2">
    <div class="d-flex justify-content-between align-items-center mb-2 px-1">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-warning text-dark rounded-circle p-1 px-2 fw-bold" style="font-size: 0.75rem;">2</span>
            <h6 class="fw-bold m-0" style="font-size: 0.95rem; font-family: 'Playfair Display', serif; color: #4e342e;">Choose Table</h6>
        </div>
        <span id="selected-table-badge" class="badge bg-warning text-dark fw-bold px-2.5 py-1 rounded-pill shadow-sm" style="font-size: 0.7rem;">No Table Selected</span>
    </div>

    <div class="row g-2 p-1" style="max-height: 170px; overflow-y: auto;">
        <?php
        $tables_res = mysqli_query($conn, "SELECT * FROM cafe_tables ORDER BY id ASC");
        if ($tables_res && mysqli_num_rows($tables_res) > 0) {
            while ($t = mysqli_fetch_assoc($tables_res)) {
                $tName = $t['table_name'];
                $tSeats = $t['seats'];
                $tStatus = strtolower(trim($t['status'])); 

                if ($tStatus === 'occupied') {
                    echo '<div class="col-4"><div class="table-card p-2.5 rounded-3 text-center border shadow-sm" style="background: #fff5f5; border-color: #f5c6cb !important; cursor: not-allowed; opacity: 0.7;"><div class="fw-bold" style="font-size: 0.8rem; color: #721c24;">' . htmlspecialchars($tName) . '</div><span class="fw-semibold text-danger" style="font-size: 0.65rem;">Occupied</span></div></div>';
                } elseif ($tStatus === 'reserved') {
                    echo '<div class="col-4"><div class="table-card p-2.5 rounded-3 text-center border shadow-sm" style="background: #fffdf0; border-color: #ffeeba !important; cursor: not-allowed; opacity: 0.75;"><div class="fw-bold" style="font-size: 0.8rem; color: #856404;">' . htmlspecialchars($tName) . '</div><span class="fw-semibold text-warning" style="font-size: 0.65rem;">Reserved</span></div></div>';
                } else {
                    echo '<div class="col-4"><div class="table-card p-2.5 rounded-3 text-center available border shadow-sm" onclick="selectTable(\'' . htmlspecialchars($tName) . '\', this)" style="background: #FAF6F0; border-color: rgba(212, 163, 115, 0.4) !important; cursor: pointer;"><div class="fw-bold" style="font-size: 0.8rem; color: #4e342e;">' . htmlspecialchars($tName) . '</div><span class="fw-semibold text-success" style="font-size: 0.65rem;">' . $tSeats . ' Seats</span></div></div>';
                }
            }
        }
        ?>
    </div>
</div>
                    
                <div id="takeaway-name-container" class="mb-3" style="display: none;">
                    <div class="d-flex align-items-center gap-2 mb-2 px-1">
                        <span class="badge bg-warning text-dark rounded-circle p-1 px-2 fw-bold" style="font-size: 0.75rem;">2</span>
                        <label for="takeaway-customer-name" class="text-white fw-bold m-0" style="font-size: 0.95rem; font-family: 'Playfair Display', serif;">Pickup Customer Name / Order Tag</label>
                    </div>
                    <input type="text" id="takeaway-customer-name" class="form-control text-white shadow-sm" placeholder="e.g. Rahul / Family Pack #1" style="background: #28211b; border: 1px solid rgba(212,163,115,0.4); border-radius: 12px; padding: 10px 15px; font-size: 0.9rem;">
                </div>
            </div>
        </div>

        <div class="modal-total-box pt-3 border-top border-secondary-subtle" id="cart-total-box" style="display: none;">
            <div id="cart-summary-breakdown" class="mb-2" style="font-size: 0.88rem; color: #555;"></div>
            <div class="total-row d-flex justify-content-between align-items-center mb-3 fs-5 fw-bold" style="color: #4e342e;">
                <span>Grand Total:</span>
                <strong id="grand-total-amount" style="color: #e67e22;">₹0</strong>
            </div>
            <button class="final-place-btn w-100 py-2.5 text-white fw-bold rounded-pill border-0 shadow" onclick="openPaymentModal()" style="background: #27ae60; cursor: pointer; font-size: 1rem; padding:10px; font-weight:bold;">Proceed to Checkout ➔</button>
        </div>

    </div>
</div>

<!-- 💳 PAYMENT MODAL -->
<div id="payment-modal" class="cart-modal-overlay" style="display: none;" onclick="closePaymentModal()">
    <div class="cart-modal-card" onclick="event.stopPropagation()">
        <div class="modal-header d-flex justify-content-between align-items-center mb-3">
            <h2 class="m-0" style="font-size: 1.5rem; color: #4e342e;">Select Payment Method 💳</h2>
            <button class="close-modal-btn border-0 bg-transparent fs-4 fw-bold" onclick="closePaymentModal()" style="cursor: pointer; color: #888;">✕</button>
        </div>
        <div style="margin: 20px 0; display: flex; flex-direction: column; gap: 15px;">
            <label class="filter-radio-label p-2 rounded border" style="cursor: pointer; background: #fdfbf7;">
                <input type="radio" name="payMethod" value="COD" checked id="pay-cod">
                <span class="fw-semibold text-dark">💵 Cash on Delivery (COD)</span>
            </label>
            <label class="filter-radio-label p-2 rounded border" style="cursor: pointer; background: #fdfbf7;">
                <input type="radio" name="payMethod" value="ONLINE" id="pay-online">
                <span class="fw-semibold text-dark">📱 UPI / Online Payment</span>
            </label>
        </div>
        <div class="modal-total-box mt-3 pt-3 border-top">
            <div class="total-row d-flex justify-content-between align-items-center mb-3 fs-5 fw-bold" style="color: #4e342e;">
                <span>Amount to Pay:</span>
                <strong style="color: #e67e22;" id="payment-total-amount">₹0</strong>
            </div>
            <button class="final-place-btn w-100 py-2 text-white fw-bold rounded-pill border-0 shadow" style="background: linear-gradient(135deg, #e67e22, #d35400); cursor: pointer; font-size: 1rem;" onclick="confirmFinalOrder()">Confirm Order 🎉</button>
        </div>
       <div id="online-qr-container" style="display: none; text-align: center; background: #fff; padding: 15px; border-radius: 12px; border: 1px dashed #d4a373; margin-top: 10px;">
            <p class="mb-2 fw-bold text-dark" style="font-size: 0.9rem;">Scan & Pay via any UPI App 📱</p>
            <img id="dynamic-upi-qr" src="" alt="UPI QR Code" style="width: 150px; height: 150px; object-fit: contain; margin-bottom: 8px;">
           <p class="text-muted m-0" style="font-size: 0.8rem;">Amount: <span id="qr-amount-text" class="fw-bold text-success">₹0</span></p>
        </div>
    </div>
</div>

<!-- 🎉 ORDER SUCCESS POPUP MODAL -->
<div class="modal fade" id="orderSuccessModal" tabindex="-1" aria-labelledby="orderSuccessLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
            <div class="modal-header border-0 pb-0"></div>
            <div class="modal-body text-center py-4">
                <div style="font-size: 3.5rem; color: #27ae60; margin-bottom: 15px;"><i class="fa-solid fa-circle-check"></i></div>
                <h4 class="fw-bold mb-2" style="color: #4a2c20;">Order Placed Successfully! 🎉</h4>
                <p class="text-muted mb-0" id="success-msg-text" style="font-size: 0.95rem;">Thank you for ordering with Cafe Premium. Your delicious items are on the way! ☕</p>
            </div>
            <div class="modal-footer border-0 justify-content-center pb-4">
                <button type="button" class="btn text-white rounded-pill px-5 py-2 fw-semibold shadow" data-bs-dismiss="modal" id="success-continue-btn" style="background-color: #5c3e35;">Continue Exploring ➔</button>
            </div>
        </div>
    </div>
</div>

<!-- 🚨 LOGIN REQUIRED MODAL -->
<div class="modal fade" id="loginRequiredModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="loginModalLabel" style="color: #4e342e;"><i class="fa-solid fa-lock text-warning me-2"></i> Authentication Required</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div style="font-size: 3rem; color: #d4a373; margin-bottom: 15px;"><i class="fa-solid fa-mug-hot"></i></div>
                <h5 class="fw-bold mb-2" style="color: #4a2c20;">Please Login First! ☕</h5>
                <p class="text-muted mb-0" style="font-size: 0.95rem;">You need to log in to your account before adding items to your cart and placing orders.</p>
            </div>
            <div class="modal-footer border-0 justify-content-center pb-4 gap-2">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal" style="font-weight: 600;">Cancel</button>
                <a href="auth/login.php?redirect=customer_menu" id="login-redirect-link" class="btn rounded-pill px-4 text-white" style="background-color: #5c3e35; font-weight: 600;">Go to Login <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- 🔔 TOAST NOTIFICATION -->
<div id="cart-toast" style="display: none; position: fixed; bottom: 30px; right: 30px; background: #7b5136; color: white; padding: 12px 22px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.3); z-index: 10000; align-items: center; gap: 15px;">
    <span id="toast-msg" class="fw-semibold">Item added to cart! 🎉</span>
    <button onclick="openCartModal(); hideCartToast();" class="btn btn-warning btn-sm rounded-pill fw-bold">Go to Cart 🛒</button>
</div>

<!-- 📜 JAVASCRIPT LOGIC -->
<script>
    const isLoggedIn = <?php echo (isset($_SESSION['user_id']) || isset($_SESSION['customer_id']) || (isset($_SESSION['role']) && $_SESSION['role'] === 'customer')) ? 'true' : 'false'; ?>;
    const currentUserId = <?php echo intval($_SESSION['user_id'] ?? $_SESSION['customer_id'] ?? 0); ?>;
    const ORDER_CART_KEY = 'cafe_order_cart_u' + currentUserId;
    const ORDER_OFFER_KEY = 'cafe_order_offer_u' + currentUserId;
    const PENDING_CART_KEY = 'cafe_pending_cart_item';
    const categorySubMap = <?php echo json_encode($categoriesList); ?>;

    let cart = [];
    let activeOfferDiscount = 0.0;

    function loadCartFromStorage() {
        if (!isLoggedIn || currentUserId <= 0) return;
        try {
            const rawCart = localStorage.getItem(ORDER_CART_KEY);
            const parsedCart = rawCart ? JSON.parse(rawCart) : [];
            if (Array.isArray(parsedCart)) {
                cart = parsedCart;
            }
            const rawOffer = localStorage.getItem(ORDER_OFFER_KEY);
            activeOfferDiscount = rawOffer ? (parseFloat(rawOffer) || 0) : 0.0;
        } catch (e) {}
    }

    function saveCartToStorage() {
        if (!isLoggedIn || currentUserId <= 0) return;
        try {
            if (cart.length > 0) {
                localStorage.setItem(ORDER_CART_KEY, JSON.stringify(cart));
            } else {
                localStorage.removeItem(ORDER_CART_KEY);
            }
            if (activeOfferDiscount > 0) {
                localStorage.setItem(ORDER_OFFER_KEY, String(activeOfferDiscount));
            } else {
                localStorage.removeItem(ORDER_OFFER_KEY);
            }
        } catch (e) {}
    } 
    let selectedMainCat = 'All';
    let selectedSubCat = 'All';
    let chosenTable = null;
    let chosenOrderType = 'Dine-In';
    let shouldOpenReviewOnClose = false; // 🌟 રિવ્યુ મોડલ કંટ્રોલ કરવા માટે ફ્લેગ

    // 🌟 Dynamic Placeholder Typing Effect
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
            placeholderTimer = setTimeout(() => isDeleting = true, 2000);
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

    function openReviewModal() {
        const reviewModal = new bootstrap.Modal(document.getElementById('reviewModal'));
        reviewModal.show();
    }

    function skipReview() {
        window.location.reload(); 
    }

    function syncActiveCategoryCard(catName) {
        document.querySelectorAll('.cat-card-item').forEach(card => {
            card.classList.toggle('active-cat', card.getAttribute('data-cat') === catName);
        });
    }

    // 🌟 Horizontal Category Card Click Handler
    function selectCategoryCard(catName, element) {
        setCategory(catName);

        const escapedCat = (window.CSS && CSS.escape) ? CSS.escape(catName) : catName;
        const radio = document.querySelector(`input[name="mainCat"][value="${escapedCat}"]`);
        if (radio) radio.checked = true;
        const allRadio = document.getElementById('main-cat-all');
        if (catName === 'All' && allRadio) allRadio.checked = true;
    }

    function switchOrderType(type) {
        chosenOrderType = type;
        const tableContainer = document.getElementById('table-grid-container');
        const takeawayContainer = document.getElementById('takeaway-name-container');
        const labelDine = document.getElementById('label-dinein');
        const labelTake = document.getElementById('label-takeaway');

        if (type === 'Dine-In') {
            tableContainer.style.display = 'block';
            takeawayContainer.style.display = 'none';
            labelDine.style.background = '#FAF6F0';
            labelDine.style.borderColor = '#d4a373';
            labelTake.style.background = '#ffffff';
            labelTake.style.borderColor = 'rgba(212, 163, 115, 0.3)';
        } else {
            tableContainer.style.display = 'none';
            takeawayContainer.style.display = 'block';
            labelTake.style.background = '#FAF6F0';
            labelTake.style.borderColor = '#d4a373';
            labelDine.style.background = '#ffffff';
            labelDine.style.borderColor = 'rgba(212, 163, 115, 0.3)';
            chosenTable = 'Takeaway';
        }
    }

    function selectTable(tableName, element) {
        document.querySelectorAll('.table-card.available').forEach(card => {
            card.style.borderColor = 'rgba(212, 163, 115, 0.4)';
            card.style.background = '#FAF6F0';
        });
        element.style.borderColor = '#27ae60';
        element.style.background = 'rgba(39, 174, 96, 0.12)';
        chosenTable = tableName;

        document.getElementById('selected-table-badge').innerText = tableName;
        document.getElementById('selected-table-badge').className = 'badge bg-success text-white fw-bold px-2.5 py-1 rounded-pill shadow-sm';
    }

    function openPaymentModal() {
        if (chosenOrderType === 'Dine-In' && !chosenTable) {
            alert("⚠️ Please select a table before proceeding to checkout!");
            return;
        }

        if (chosenOrderType === 'Takeaway') {
            const customerName = document.getElementById('takeaway-customer-name').value.trim();
            if (customerName === '') {
                alert("⚠️ Please enter the Pickup Customer Name or Order Tag!");
                return;
            }
            window.takeawayCustomerName = customerName;
        }

        closeCartModal();
        
        let offerSubtotal = 0;
        let normalSubtotal = 0;
        cart.forEach(item => {
            const itemTotal = item.price * (item.quantity || 1);
            if (item.is_offer_item) {
                offerSubtotal += itemTotal;
            } else {
                normalSubtotal += itemTotal;
            }
        });

        let discountAmount = 0;
        if (activeOfferDiscount > 0 && offerSubtotal > 0) {
            discountAmount = (offerSubtotal * activeOfferDiscount) / 100;
        }
        const finalTotal = Math.max(0, (offerSubtotal - discountAmount) + normalSubtotal);

        document.getElementById('payment-total-amount').innerText = `₹${finalTotal.toFixed(2)}`;
        document.getElementById('payment-modal').style.display = 'flex';
    }

    function toggleSidebar(isOpen) {
        const overlay = document.getElementById('sidebar-overlay-bg');
        if (isOpen) {
            overlay.classList.add('active');
        } else {
            overlay.classList.remove('active');
        }
    }

    function updatePriceLabel(val) {
        document.getElementById('price-slider-title').innerText = `Price Range (Up to ₹${val})`;
        document.getElementById('clear-filters-btn').style.display = 'inline-block';
    }

    function setCategory(cat) {
        selectedMainCat = cat;
        selectedSubCat = 'All';
        syncActiveCategoryCard(cat);

        const priceSlider = document.getElementById('price-range-input');
        const isDefaultPrice = priceSlider ? parseFloat(priceSlider.value) >= 500 : true;
        document.getElementById('clear-filters-btn').style.display = (cat === 'All' && isDefaultPrice) ? 'none' : 'inline-block';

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
                    <span>All ${cat}</span>
                </label>
            `;
            
            categorySubMap[cat].forEach(sub => {
                html += `
                    <label class="filter-radio-label">
                        <input type="radio" name="subCatGroup" value="${sub}" onclick="setSubCategory('${sub}')">
                        <span>☕ ${sub}</span>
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
        document.getElementById('price-range-input').value = 500;
        updatePriceLabel(500);
        
        const allRadio = document.getElementById('main-cat-all');
        if (allRadio) allRadio.checked = true;
        
        syncActiveCategoryCard('All');
        document.getElementById('dynamic-sub-section').style.display = 'none';
        selectedMainCat = 'All';
        selectedSubCat = 'All';
        document.getElementById('clear-filters-btn').style.display = 'none';
        filterMenu();
    }

    function filterMenu() {
        const query = document.getElementById('search-box').value.toLowerCase().trim();
        const maxPrice = parseFloat(document.getElementById('price-range-input').value);
        const items = document.querySelectorAll('.menu-card-item');
        let visibleCount = 0;

        items.forEach(item => {
            const itemCat = item.getAttribute('data-category');
            const itemSubCat = item.getAttribute('data-sub-category') || '';
            const itemPrice = parseFloat(item.getAttribute('data-price'));
            const itemTitle = item.getAttribute('data-title');

            const matchesMainCat = (selectedMainCat === 'All' || itemCat === selectedMainCat);
            const matchesSubCat = (selectedSubCat === 'All' || itemSubCat === selectedSubCat);
            const matchesSearch = itemTitle.includes(query);
            const matchesPrice = (itemPrice <= maxPrice);

            let isValid = matchesMainCat && matchesPrice && matchesSearch;
            if (selectedMainCat !== 'All' && selectedSubCat !== 'All') {
                isValid = matchesMainCat && matchesSubCat && matchesPrice && matchesSearch;
            }

            if (isValid) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        document.getElementById('no-items-msg').style.display = (visibleCount === 0) ? 'block' : 'none';
    }

    function addToCart(item) {
        if (!isLoggedIn) {
            try {
                localStorage.setItem(PENDING_CART_KEY, JSON.stringify({
                    id: item.id,
                    title: item.title,
                    price: parseFloat(item.price) || 0,
                    is_offer_item: !!item.is_offer_item
                }));
            } catch (e) {}
            const loginLink = document.getElementById('login-redirect-link');
            if (loginLink) loginLink.href = 'auth/login.php?redirect=customer_menu';
            const loginModal = new bootstrap.Modal(document.getElementById('loginRequiredModal'));
            loginModal.show();
            return;
        }

        const existingItem = cart.find(cartItem => String(cartItem.id) === String(item.id));
        if (existingItem) {
            existingItem.quantity = (existingItem.quantity || 1) + 1;
        } else {
            cart.push({ ...item, cartId: Date.now() + Math.random(), quantity: 1, is_offer_item: false });
        }
        saveCartToStorage();
        updateCartUI();
        showCartToast(`${item.title} added to cart! 🎉`);
    }

    function updateCartUI() {
        const totalItemsCount = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
        const badge = document.getElementById('cart-count-badge');
        if (badge) badge.innerText = totalItemsCount;
    }

    function showCartToast(msg) {
        const toast = document.getElementById('cart-toast');
        document.getElementById('toast-msg').innerText = msg;
        toast.style.display = 'flex';
        clearTimeout(window.toastTimer);
        window.toastTimer = setTimeout(hideCartToast, 3500);
    }

    function hideCartToast() {
        document.getElementById('cart-toast').style.display = 'none';
    }

    function openCartModal() {
        document.getElementById('cart-modal').style.display = 'flex';
        renderCartList();
    }

    function closeCartModal() {
        document.getElementById('cart-modal').style.display = 'none';
        hideCartToast();
    }

    function closePaymentModal() {
        document.getElementById('payment-modal').style.display = 'none';
    }

    function increaseQty(cartId) {
        const item = cart.find(c => c.cartId === cartId);
        if (item) {
            item.quantity += 1;
            saveCartToStorage();
            updateCartUI();
            renderCartList();
        }
    }

    function decreaseQty(cartId) {
        const item = cart.find(c => c.cartId === cartId);
        if (item) {
            if (item.quantity > 1) {
                item.quantity -= 1;
            } else if (!item.is_offer_item) {
                cart = cart.filter(c => c.cartId !== cartId);
            }
            saveCartToStorage();
            updateCartUI();
            renderCartList();
        }
    }

    function deleteFromCart(cartId) {
        const item = cart.find(c => c.cartId === cartId);
        if (item && item.is_offer_item) {
            return;
        }
        cart = cart.filter(c => c.cartId !== cartId);
        saveCartToStorage();
        updateCartUI();
        renderCartList();
    }

    // 🌟 Remove Complete Offer Combo Function
    function removeOfferCombo() {
        cart = cart.filter(item => !item.is_offer_item);
        activeOfferDiscount = 0.0;
        saveCartToStorage();
        updateCartUI();
        renderCartList();
        showCartToast("Offer removed from cart!");
    }

    document.addEventListener("change", function(event) {
        if (event.target && event.target.name === "payMethod") {
            const qrContainer = document.getElementById('online-qr-container');
            const qrImage = document.getElementById('dynamic-upi-qr');
            const qrAmountText = document.getElementById('qr-amount-text');
            
            let offerSubtotal = 0;
            let normalSubtotal = 0;
            cart.forEach(item => {
                const itemTotal = item.price * (item.quantity || 1);
                if (item.is_offer_item) {
                    offerSubtotal += itemTotal;
                } else {
                    normalSubtotal += itemTotal;
                }
            });

            let discountAmount = 0;
            if (activeOfferDiscount > 0 && offerSubtotal > 0) {
                discountAmount = (offerSubtotal * activeOfferDiscount) / 100;
            }
            const finalTotal = Math.max(0, (offerSubtotal - discountAmount) + normalSubtotal);

            if (event.target.value === "ONLINE") {
                qrContainer.style.display = "block";
                qrAmountText.innerText = `₹${finalTotal.toFixed(2)}`;
                
                const upiID = "cafepremium@ybl"; 
                const payeeName = "Cafe Premium";
                const upiLink = `upi://pay?pa=${upiID}&pn=${encodeURIComponent(payeeName)}&am=${finalTotal.toFixed(2)}&cu=INR`;
                
                qrImage.src = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(upiLink)}`;
            } else {
                qrContainer.style.display = "none";
            }
        }
    });

    function renderCartList() {
        const wrapper = document.getElementById('cart-items-wrapper');
        const totalBox = document.getElementById('cart-total-box');
        const breakdownBox = document.getElementById('cart-summary-breakdown');
        wrapper.innerHTML = '';

        if (cart.length === 0) {
            wrapper.innerHTML = '<p class="text-center text-muted py-4">Your cart is empty! Add some delicious treats. ☕</p>';
            totalBox.style.display = 'none';
            document.getElementById('order-type-section').style.display = 'none';
            return;
        }

        let offerSubtotal = 0;
        let normalSubtotal = 0;
        let hasOfferItems = false;

        cart.forEach(item => {
            const itemQty = item.quantity || 1;
            const itemTotal = item.price * itemQty;

            if (item.is_offer_item) {
                offerSubtotal += itemTotal;
                hasOfferItems = true;
            } else {
                normalSubtotal += itemTotal;
            }

            const quantityControl = item.is_offer_item 
                ? '<span class="badge bg-warning text-dark px-3 py-2 fw-bold" style="font-size:0.75rem;">Offer Item</span>'
                : `<div class="d-flex align-items-center gap-2 bg-white px-2 py-1 rounded-pill border">
                    <button onclick="decreaseQty(${item.cartId})" class="btn btn-sm text-danger fw-bold p-0 px-2 border-0" style="background: #fff0f0; border-radius: 50% !important;">-</button>
                    <span class="fw-bold px-1" style="color: #4e342e; min-width: 20px; text-align: center;">${itemQty}</span>
                    <button onclick="increaseQty(${item.cartId})" class="btn btn-sm text-success fw-bold p-0 px-2 border-0" style="background: #f0fff0; border-radius: 50% !important;">+</button>
                   </div>`;

            const deleteBtnHtml = item.is_offer_item 
                ? '' 
                : `<button onclick="deleteFromCart(${item.cartId})" class="btn btn-sm text-danger fw-bold px-2 py-1 rounded" style="background: #ffdede; border: none; font-size: 0.85rem;">Delete</button>`;

            wrapper.innerHTML += `
                <div class="d-flex justify-content-between align-items-center p-3 mb-2 rounded shadow-sm" style="background: #fdf8f2; border: none; border-radius: 16px;">
                    <div>
                        <div class="fw-bold" style="color: #4e342e; font-size:1rem;">
                            ${item.title} ${item.is_offer_item ? ' <span class="text-danger" style="font-size:0.75rem;">(Offer)</span>' : ''}
                        </div>
                        <small class="text-muted">₹${item.price} each</small>
                    </div>
                    
                    ${quantityControl}

                    <div class="d-flex align-items-center gap-3">
                        <span class="fw-bold fs-6" style="color: #e67e22;">₹${itemTotal}</span>
                        ${deleteBtnHtml}
                    </div>
                </div>
            `;
        });

        let discountAmount = 0;
        if (activeOfferDiscount > 0 && offerSubtotal > 0) {
            discountAmount = (offerSubtotal * activeOfferDiscount) / 100;
        }
        const finalTotal = Math.max(0, (offerSubtotal - discountAmount) + normalSubtotal);

        if (activeOfferDiscount > 0 && offerSubtotal > 0) {
            breakdownBox.innerHTML = `
                <div class="d-flex justify-content-between text-muted small">
                    <span>Offer Items Total:</span>
                    <span>₹${offerSubtotal}</span>
                </div>
                <div class="d-flex justify-content-between text-success small fw-semibold">
                    <span>Offer Discount (${activeOfferDiscount}%):</span>
                    <span>-₹${discountAmount.toFixed(2)}</span>
                </div>
                ${hasOfferItems ? `
                <div class="text-end mt-1 mb-2">
                    <button onclick="removeOfferCombo()" class="btn btn-sm text-danger p-0 fw-bold" style="background:none; border:none; font-size:0.8rem; text-decoration: underline;">Remove Claimed Offer ✕</button>
                </div>` : ''}
                ${normalSubtotal > 0 ? `
                <div class="d-flex justify-content-between text-muted small mt-1">
                    <span>Normal Items Total:</span>
                    <span>₹${normalSubtotal}</span>
                </div>` : ''}
            `;
            breakdownBox.style.display = 'block';
        } else {
            breakdownBox.style.display = 'none';
        }

        totalBox.style.display = 'block';
        document.getElementById('grand-total-amount').innerText = `₹${finalTotal.toFixed(2)}`;
        document.getElementById('order-type-section').style.display = 'block';
    }

    function confirmFinalOrder() {
        const payMethod = document.getElementById('pay-cod').checked ? 'COD' : 'ONLINE';
        
        let offerSubtotal = 0;
        let normalSubtotal = 0;
        cart.forEach(item => {
            const itemTotal = item.price * (item.quantity || 1);
            if (item.is_offer_item) {
                offerSubtotal += itemTotal;
            } else {
                normalSubtotal += itemTotal;
            }
        });

        let discountAmount = 0;
        if (activeOfferDiscount > 0 && offerSubtotal > 0) {
            discountAmount = (offerSubtotal * activeOfferDiscount) / 100;
        }
        const finalTotal = Math.max(0, (offerSubtotal - discountAmount) + normalSubtotal);

        const takeawayNameElem = document.getElementById('takeaway-customer-name');
        const takeawayName = takeawayNameElem ? takeawayNameElem.value : '';

        if (cart.length === 0) {
            alert("Your cart is empty!");
            return;
        }

        const formData = new URLSearchParams();
        formData.append('order_type', typeof chosenOrderType !== 'undefined' ? chosenOrderType : 'Dine-In');
        formData.append('table_number', typeof chosenTable !== 'undefined' ? (chosenTable || '') : '');
        formData.append('takeaway_name', takeawayName);
        formData.append('payment_method', payMethod);
        formData.append('total_amount', finalTotal);
        formData.append('cart_items', JSON.stringify(cart));

        fetch('place_order.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: formData.toString()
        })
        .then(response => response.text())
        .then(text => {
            try {
                const data = JSON.parse(text);
                if(data.status === 'success') {
                    closePaymentModal();
                    const successMsg = document.getElementById('success-msg-text');
                    if(successMsg) {
                        successMsg.innerHTML = `Your order has been successfully placed! Enjoy your coffee! ☕🎉`;
                    }
                    
                    // 🌟 પ્લેસ ઓર્ડર રિસ્પોન્સમાંથી મેળવો કે રિવ્યુ મોડલ બતાવવાનું છે કે નહીં
                    shouldOpenReviewOnClose = data.show_review;

                    const successModal = new bootstrap.Modal(document.getElementById('orderSuccessModal'));
                    successModal.show();
                    
                    cart = [];
                    activeOfferDiscount = 0; 
                    saveCartToStorage();
                    updateCartUI();
                } else {
                    alert(data.message);
                }
            } catch (e) {
                alert("Server Error! Check F12 Console. Response: " + text);
            }
        })
        .catch(error => console.error('Fetch Error:', error));
    }

    // 🌟 Step 2 Implementation: Success Modal બંધ થતી વખતે ચેક કરો
    document.addEventListener("DOMContentLoaded", function() {
        if (isLoggedIn) {
            loadCartFromStorage();
            try {
                const pendingRaw = localStorage.getItem(PENDING_CART_KEY);
                if (pendingRaw) {
                    const pendingItem = JSON.parse(pendingRaw);
                    if (pendingItem && pendingItem.id) {
                        const existingItem = cart.find(c => String(c.id) === String(pendingItem.id));
                        if (existingItem) {
                            existingItem.quantity = (existingItem.quantity || 1) + 1;
                        } else {
                            cart.push({ ...pendingItem, cartId: Date.now() + Math.random(), quantity: 1 });
                        }
                        saveCartToStorage();
                    }
                    localStorage.removeItem(PENDING_CART_KEY);
                }
            } catch (e) {}
            updateCartUI();
        }

        const orderSuccessModalEl = document.getElementById('orderSuccessModal');
        if (orderSuccessModalEl) {
            orderSuccessModalEl.addEventListener('hidden.bs.modal', function () {
                if (shouldOpenReviewOnClose) {
                    openReviewModal();
                } else {
                    window.location.reload();
                }
            });
        }

        const successContinueBtn = document.getElementById('success-continue-btn');
        if (successContinueBtn) {
            successContinueBtn.addEventListener('click', function() {
                const modalInstance = bootstrap.Modal.getInstance(orderSuccessModalEl);
                if (modalInstance) {
                    modalInstance.hide();
                }
            });
        }

        typePlaceholder(); // 🌟 Start Dynamic Placeholder Typing Effect

        // 🌟 Highlight Item Logic from URL Parameter (?highlight=ItemName)
        const urlParams = new URLSearchParams(window.location.search);
        const highlightName = urlParams.get('highlight');
        if (highlightName) {
            const decodedName = decodeURIComponent(highlightName).toLowerCase().trim();
            const cards = document.querySelectorAll('.menu-card-item');
            
            cards.forEach(card => {
                const title = card.getAttribute('data-title');
                if (title && title.includes(decodedName)) {
                    card.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    const cardInner = card.querySelector('.react-coffee-card');
                    if (cardInner) {
                        cardInner.classList.add('highlight-item');
                        setTimeout(() => {
                            cardInner.classList.remove('highlight-item');
                        }, 3000); // 3 Seconds Highlight
                    }
                }
            });
        }

        const catParam = urlParams.get('categories');
        if (catParam) {
            if (typeof setCategory === 'function') {
                setCategory(catParam);
                const radioBtn = document.querySelector(`input[name="mainCat"][value="${catParam}"]`);
                if (radioBtn) {
                    radioBtn.checked = true;
                }
            }
        }

        const claimOfferId = urlParams.get('claim_offer');
        if (claimOfferId) {
            if (!isLoggedIn) {
                const loginLink = document.getElementById('login-redirect-link');
                if (loginLink) loginLink.href = 'auth/login.php?redirect=customer_menu&claim_offer=' + encodeURIComponent(claimOfferId);
                const loginModal = new bootstrap.Modal(document.getElementById('loginRequiredModal'));
                loginModal.show();
                return;
            }

            activeOfferDiscount = <?php echo $claimOfferDiscount; ?>;
            const dbOfferItems = <?php echo json_encode($claimOfferPhpItems); ?>;

            if (dbOfferItems && dbOfferItems.length > 0) {
                dbOfferItems.forEach(newItem => {
                    const existingItem = cart.find(cartItem => String(cartItem.id) === String(newItem.id));
                    if (existingItem) {
                        existingItem.quantity += 1;
                    } else {
                        cart.push({ 
                            ...newItem, 
                            cartId: Date.now() + Math.random(), 
                            quantity: 1,
                            is_offer_item: true 
                        });
                    }
                });
            }

            saveCartToStorage();
            updateCartUI();
            
            setTimeout(function() {
                if (typeof renderCartList === 'function') {
                    renderCartList(); 
                }
                if (typeof openCartModal === 'function') {
                    openCartModal();
                }
            }, 200);

            window.history.replaceState({}, document.title, window.location.pathname);
        }
    });
</script>

<?php include 'includes/review_modal.php'; ?>
<?php include 'includes/footer.php'; ?>