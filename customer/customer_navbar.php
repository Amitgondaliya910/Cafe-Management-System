<?php
$current_page = basename($_SERVER['PHP_SELF']);
$nav_base_dir = isset($base_dir) ? $base_dir : '../';
$nav_user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
?>
<!-- Shared Customer Top Navbar -->
<nav class="navbar navbar-expand-lg fixed-top custom-navbar dashboard-navbar" id="navbar">
    <div class="container">
        <a href="<?php echo $nav_base_dir; ?>index.php" class="navbar-brand d-flex align-items-center gap-2">
            <div class="brand-logo-icon-container"><i class="fa-solid fa-mug-hot"></i></div>
            <h2>Cafe<span>Premium</span></h2>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#dashboardNav" aria-controls="dashboardNav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fa-solid fa-bars text-white"></i>
        </button>

        <div class="collapse navbar-collapse" id="dashboardNav">
            <ul class="navbar-nav mx-auto gap-3 gap-lg-4">
                <li class="nav-item"><a class="nav-link <?php echo ($current_page === 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link <?php echo ($current_page === 'customer_menu.php') ? 'active' : ''; ?>" href="customer_menu.php">Menu</a></li>
                <li class="nav-item"><a class="nav-link <?php echo ($current_page === 'my_orders.php') ? 'active' : ''; ?>" href="my_orders.php">My Orders</a></li>
            </ul>
        </div>

        <div class="d-flex align-items-center gap-4 mt-3 mt-lg-0 justify-content-center">
            <!-- Order Cart Icon (Shown sequentially before Wishlist on all customer pages) -->
            <a href="#" class="position-relative text-white customer-cart-link" onclick="openOrderCartModal(); return false;" title="Order Cart">
                <i class="fa-solid fa-cart-shopping fs-4" style="color: #D4A373;"></i>
                <span id="order-cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm customer-cart-badge">0</span>
            </a>

            <!-- Wishlist / Saved Icon (Shown on all customer pages) -->
            <a href="#" class="position-relative text-white customer-cart-link" onclick="openWishlistModal(); return false;" title="My Wishlist">
                <i class="fa-solid fa-heart fs-4 text-danger"></i>
                <span id="wishlist-count-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm customer-cart-badge">0</span>
            </a>

            <div class="d-none d-lg-block mx-2 customer-nav-divider"></div>

            <!-- Profile Dropdown Menu -->
            <div class="nav-item dropdown position-relative">
                <a class="d-flex align-items-center gap-3 px-2 py-1 profile-dropdown-toggle text-decoration-none" href="javascript:void(0);" id="profileDropdown" role="button" aria-expanded="false">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm profile-avatar overflow-hidden" style="background:#c49a6c; color:white; width:38px; height:38px; border:2px solid rgba(255,255,255,0.3);">
                        <?php if (!empty($display_photo_url)): ?>
                            <img src="<?php echo htmlspecialchars($display_photo_url); ?>" alt="Profile" style="width:100%; height:100%; object-fit:cover;">
                        <?php else: ?>
                            <?php echo htmlspecialchars($initials ?? 'CU'); ?>
                        <?php endif; ?>
                    </div>
                    <div class="d-none d-md-flex flex-column text-start profile-info">
                        <span class="fw-bold text-white profile-name"><?php echo htmlspecialchars($full_name ?? 'Customer'); ?></span>
                        <span class="fw-medium profile-role" style="font-size:0.75rem; color:#D4A373;">Customer</span>
                    </div>
                    <i class="fa-solid fa-chevron-down d-none d-md-block ms-2 profile-chevron" style="color:white; font-size:0.8rem;"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg mt-2 border-0 custom-dropdown-menu" id="profileDropdownMenu" aria-labelledby="profileDropdown">
                    <li>
                        <a class="dropdown-item py-2 px-4 fw-medium d-flex align-items-center custom-dropdown-item" href="profile.php">
                            <i class="fa-regular fa-user me-3"></i> My Profile
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-2 custom-dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item py-2 px-4 fw-medium d-flex align-items-center custom-dropdown-item-danger text-danger" href="<?php echo $nav_base_dir; ?>auth/logout.php">
                            <i class="fa-solid fa-arrow-right-from-bracket me-3"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Shared Wishlist Modal -->
<div id="wishlist-modal" class="wishlist-modal-overlay" style="display: none;" onclick="closeWishlistModal()">
    <div class="wishlist-modal-card" onclick="event.stopPropagation()">
        <div class="modal-header d-flex justify-content-between align-items-center pb-2 mb-2 border-bottom border-secondary-subtle">
            <h2 class="m-0" style="font-size: 1.5rem; color: #4e342e;">Your Wishlist <i class="fa-solid fa-heart text-danger ms-1"></i></h2>
            <button type="button" class="close-modal-btn border-0 bg-transparent fs-4 fw-bold" onclick="closeWishlistModal()" style="cursor: pointer; color: #888;">&times;</button>
        </div>
        <div class="wishlist-body-scrollable">
            <div class="modal-cart-list" id="wishlist-items-wrapper" style="display: flex; flex-direction: column; gap: 10px;"></div>
        </div>
        <div class="modal-total-box pt-3 border-top border-secondary-subtle" id="wishlist-total-box" style="display: none;">
            <div class="total-row d-flex justify-content-between align-items-center mb-2 fs-6 fw-bold" style="color: #4e342e;">
                <span>Total Items Value:</span>
                <strong id="wishlist-total-amount" style="color: #e67e22;">₹0</strong>
            </div>
        </div>
    </div>
</div>

<!-- Shared Wishlist Toast -->
<div id="wishlist-toast" style="display: none; position: fixed; bottom: 30px; right: 30px; background: #7b5136; color: white; padding: 12px 22px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.3); z-index: 10000; align-items: center; gap: 15px;">
    <span id="wishlist-toast-msg" class="fw-semibold">Wishlist updated!</span>
    <button type="button" onclick="openWishlistModal(); hideWishlistToast();" class="btn btn-warning btn-sm rounded-pill fw-bold">View</button>
</div>

<!-- Shared Order Cart Modal -->
<div id="order-cart-modal" class="cart-modal-overlay" style="display: none;" onclick="closeOrderCartModal()">
    <div class="cart-modal-card" onclick="event.stopPropagation()">
        <div class="modal-header d-flex justify-content-between align-items-center pb-2 mb-2 border-bottom border-secondary-subtle">
            <h2 class="m-0" style="font-size: 1.5rem; color: #4e342e;">Your Order Cart 🛒</h2>
            <button type="button" class="close-modal-btn border-0 bg-transparent fs-4 fw-bold" onclick="closeOrderCartModal()" style="cursor: pointer; color: #888;">✕</button>
        </div>

        <div class="modal-cart-body-scrollable">
            <div class="modal-cart-list" id="order-cart-items-wrapper" style="display: flex; flex-direction: column; gap: 10px;"></div>

            <div id="order-type-section" class="mt-3 pt-3 border-top border-secondary" style="display: none;">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-warning text-dark rounded-circle p-1 px-2 fw-bold" style="font-size: 0.75rem;">1</span>
                    <h6 class="fw-bold m-0" style="font-size: 0.95rem; font-family: 'Playfair Display', serif;">Select Order Type</h6>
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
                        <label class="p-3 rounded-4 border d-flex align-items-center gap-3 h-100 position-relative" style="cursor: pointer; background: #ffffff; border-color: rgba(212, 163, 115, 0.3) !important; transition: all 0.3s ease;" id="label-takeaway">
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
                        <span id="selected-table-badge" class="badge bg-warning text-dark fw-bold px-2 py-1 rounded-pill shadow-sm" style="font-size: 0.7rem;">No Table Selected</span>
                    </div>

                    <div class="row g-2 p-1" style="max-height: 170px; overflow-y: auto;">
                        <?php
                        if (isset($conn) && $conn) {
                            $tables_res = mysqli_query($conn, "SELECT * FROM cafe_tables ORDER BY id ASC");
                            if ($tables_res && mysqli_num_rows($tables_res) > 0) {
                                while ($t = mysqli_fetch_assoc($tables_res)) {
                                    $tName = $t['table_name'];
                                    $tSeats = $t['seats'];
                                    $tStatus = strtolower(trim($t['status']));

                                    if ($tStatus === 'occupied') {
                                        echo '<div class="col-4"><div class="table-card p-2 rounded-3 text-center border shadow-sm" style="background: #fff5f5; border-color: #f5c6cb !important; cursor: not-allowed; opacity: 0.7;"><div class="fw-bold" style="font-size: 0.8rem; color: #721c24;">' . htmlspecialchars($tName) . '</div><span class="fw-semibold text-danger" style="font-size: 0.65rem;">Occupied</span></div></div>';
                                    } elseif ($tStatus === 'reserved') {
                                        echo '<div class="col-4"><div class="table-card p-2 rounded-3 text-center border shadow-sm" style="background: #fffdf0; border-color: #ffeeba !important; cursor: not-allowed; opacity: 0.75;"><div class="fw-bold" style="font-size: 0.8rem; color: #856404;">' . htmlspecialchars($tName) . '</div><span class="fw-semibold text-warning" style="font-size: 0.65rem;">Reserved</span></div></div>';
                                    } else {
                                        echo '<div class="col-4"><div class="table-card p-2 rounded-3 text-center available border shadow-sm" onclick="selectTable(\'' . htmlspecialchars($tName, ENT_QUOTES, 'UTF-8') . '\', this)" style="background: #FAF6F0; border-color: rgba(212, 163, 115, 0.4) !important; cursor: pointer;"><div class="fw-bold" style="font-size: 0.8rem; color: #4e342e;">' . htmlspecialchars($tName) . '</div><span class="fw-semibold text-success" style="font-size: 0.65rem;">' . intval($tSeats) . ' Seats</span></div></div>';
                                    }
                                }
                            }
                        }
                        ?>
                    </div>
                </div>

                <div id="takeaway-name-container" class="mb-3" style="display: none;">
                    <div class="d-flex align-items-center gap-2 mb-2 px-1">
                        <span class="badge bg-warning text-dark rounded-circle p-1 px-2 fw-bold" style="font-size: 0.75rem;">2</span>
                        <label for="takeaway-customer-name" class="fw-bold m-0" style="font-size: 0.95rem; font-family: 'Playfair Display', serif;">Pickup Customer Name / Order Tag</label>
                    </div>
                    <input type="text" id="takeaway-customer-name" class="form-control shadow-sm" value="<?php echo htmlspecialchars($full_name ?? ''); ?>" placeholder="e.g. Rahul / Family Pack #1" style="border-radius: 12px; padding: 10px 15px; font-size: 0.9rem;">
                </div>
            </div>
        </div>

        <div class="modal-total-box pt-3 border-top border-secondary-subtle" id="order-cart-total-box" style="display: none;">
            <div id="order-cart-summary-breakdown" class="mb-2" style="font-size: 0.88rem; color: #555;"></div>
            <div class="total-row d-flex justify-content-between align-items-center mb-3 fs-5 fw-bold" style="color: #4e342e;">
                <span>Grand Total:</span>
                <strong id="order-grand-total-amount" style="color: #e67e22;">₹0</strong>
            </div>
            <button type="button" class="final-place-btn w-100 text-white fw-bold rounded-pill border-0 shadow" onclick="openPaymentModal()" style="background: #27ae60; cursor: pointer; font-size: 1rem; padding:10px;">Proceed to Checkout ➔</button>
        </div>
    </div>
</div>

<!-- Shared Payment Modal -->
<div id="payment-modal" class="cart-modal-overlay" style="display: none;" onclick="closePaymentModal()">
    <div class="cart-modal-card" onclick="event.stopPropagation()">
        <div class="modal-header d-flex justify-content-between align-items-center mb-3">
            <h2 class="m-0" style="font-size: 1.5rem; color: #4e342e;">Select Payment Method 💳</h2>
            <button type="button" class="close-modal-btn border-0 bg-transparent fs-4 fw-bold" onclick="closePaymentModal()" style="cursor: pointer; color: #888;">✕</button>
        </div>
        <div style="margin: 14px 0; display: flex; flex-direction: column; gap: 12px;">
            <label class="filter-radio-label p-2 rounded border" style="cursor: pointer; background: #fdfbf7;">
                <input type="radio" name="payMethod" value="COD" checked id="pay-cod">
                <span class="fw-semibold text-dark">💵 Cash on Delivery (COD)</span>
            </label>
            <label class="filter-radio-label p-2 rounded border" style="cursor: pointer; background: #fdfbf7;">
                <input type="radio" name="payMethod" value="ONLINE" id="pay-online">
                <span class="fw-semibold text-dark">📱 UPI / Online Payment</span>
            </label>
        </div>
        <div class="modal-total-box mt-2 pt-3 border-top">
            <div class="total-row d-flex justify-content-between align-items-center mb-3 fs-5 fw-bold" style="color: #4e342e;">
                <span>Amount to Pay:</span>
                <strong style="color: #e67e22;" id="payment-total-amount">₹0</strong>
            </div>
            <button type="button" class="final-place-btn w-100 py-2 text-white fw-bold rounded-pill border-0 shadow" style="background: linear-gradient(135deg, #e67e22, #d35400); cursor: pointer; font-size: 1rem;" onclick="confirmFinalOrder()">Confirm Order 🎉</button>
        </div>
        <div id="online-qr-container" style="display: none; text-align: center; background: #fff; padding: 15px; border-radius: 12px; border: 1px dashed #d4a373; margin-top: 10px;">
            <p class="mb-2 fw-bold text-dark" style="font-size: 0.9rem;">Scan & Pay via any UPI App 📱</p>
            <img id="dynamic-upi-qr" src="" alt="UPI QR Code" style="width: 150px; height: 150px; object-fit: contain; margin-bottom: 8px;">
            <p class="text-muted m-0" style="font-size: 0.8rem;">Amount: <span id="qr-amount-text" class="fw-bold text-success">₹0</span></p>
        </div>
    </div>
</div>

<!-- Shared Order Success Popup Modal -->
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

<!-- Shared Order Cart Toast -->
<div id="order-cart-toast" style="display: none; position: fixed; bottom: 30px; left: 30px; background: #5c3e35; color: white; padding: 12px 22px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.3); z-index: 10000; align-items: center; gap: 15px;">
    <span id="order-toast-msg" class="fw-semibold">Item added to cart!</span>
    <button type="button" onclick="openOrderCartModal(); hideOrderCartToast();" class="btn btn-warning btn-sm rounded-pill fw-bold">View Cart 🛒</button>
</div>

<?php
if (!defined('CAFE_REVIEW_MODAL_INCLUDED')) {
    define('CAFE_REVIEW_MODAL_INCLUDED', true);
    include $nav_base_dir . 'includes/review_modal.php';
}
?>

<script>
(function () {
    const WISHLIST_STORAGE_KEY = 'cafe_wishlist_u<?php echo $nav_user_id; ?>';
    const ORDER_CART_KEY = 'cafe_order_cart_u<?php echo $nav_user_id; ?>';
    const ORDER_OFFER_KEY = 'cafe_order_offer_u<?php echo $nav_user_id; ?>';
    const PENDING_CART_KEY = 'cafe_pending_cart_item';
    const IS_CUSTOMER_MENU_PAGE = <?php echo ($current_page === 'customer_menu.php') ? 'true' : 'false'; ?>;
    const PLACE_ORDER_URL = '<?php echo $nav_base_dir; ?>place_order.php';

    let orderCart = [];
    let activeOfferDiscount = 0.0;
    let chosenTable = null;
    let chosenOrderType = 'Dine-In';
    let shouldOpenReviewOnClose = false;

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // ==================== WISHLIST LOGIC ====================
    function loadWishlist() {
        try {
            const raw = localStorage.getItem(WISHLIST_STORAGE_KEY);
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            return [];
        }
    }

    function saveWishlist(items) {
        try {
            localStorage.setItem(WISHLIST_STORAGE_KEY, JSON.stringify(items));
        } catch (e) {}
    }

    function updateWishlistBadge() {
        const items = loadWishlist();
        const badge = document.getElementById('wishlist-count-badge');
        if (badge) {
            badge.innerText = items.reduce((sum, item) => sum + (item.quantity || 1), 0);
        }
    }

    function showWishlistToast(msg) {
        const toast = document.getElementById('wishlist-toast');
        const msgEl = document.getElementById('wishlist-toast-msg');
        if (!toast || !msgEl) return;
        msgEl.innerText = msg;
        toast.style.display = 'flex';
        clearTimeout(window.wishlistToastTimer);
        window.wishlistToastTimer = setTimeout(hideWishlistToast, 3200);
    }

    window.hideWishlistToast = function () {
        const toast = document.getElementById('wishlist-toast');
        if (toast) toast.style.display = 'none';
    };

    window.syncWishlistHeartButtons = function () {
        const items = loadWishlist();
        const savedIds = new Set(items.map(i => String(i.id)));
        document.querySelectorAll('[data-wishlist-id]').forEach(btn => {
            const id = String(btn.getAttribute('data-wishlist-id'));
            const isSaved = savedIds.has(id);
            btn.classList.toggle('active', isSaved);
            const icon = btn.querySelector('i');
            if (icon) {
                icon.className = isSaved ? 'fa-solid fa-heart text-danger' : 'fa-regular fa-heart';
            }
        });
    };

    window.toggleWishlist = function (item, btnEl) {
        if (!item || typeof item.id === 'undefined') return;
        let items = loadWishlist();
        const itemId = String(item.id);
        const idx = items.findIndex(i => String(i.id) === itemId);

        if (idx > -1) {
            items.splice(idx, 1);
            saveWishlist(items);
            updateWishlistBadge();
            window.syncWishlistHeartButtons();
            showWishlistToast(item.title + ' removed from Wishlist');
        } else {
            items.push({
                id: item.id,
                title: item.title,
                price: parseFloat(item.price) || 0,
                image: item.image || '',
                image_resolved: item.image_resolved || '',
                category: item.category || '',
                quantity: 1
            });
            saveWishlist(items);
            updateWishlistBadge();
            window.syncWishlistHeartButtons();
            showWishlistToast(item.title + ' saved to Wishlist!');
        }
        if (document.getElementById('wishlist-modal') && document.getElementById('wishlist-modal').style.display === 'flex') {
            window.renderWishlistList();
        }
    };

    function resolveWishlistImage(item) {
        if (item && item.image_resolved && String(item.image_resolved).trim() !== '') {
            return String(item.image_resolved).trim();
        }
        const raw = String((item && item.image) ? item.image : '').trim();
        if (!raw) {
            return 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=100&q=60';
        }
        if (raw.startsWith('http://') || raw.startsWith('https://') || raw.startsWith('../')) {
            return raw;
        }
        if (raw.startsWith('uploads/')) {
            return '../' + raw;
        }
        return '../uploads/' + raw;
    }

    window.removeFromWishlist = function (itemId) {
        let items = loadWishlist().filter(i => String(i.id) !== String(itemId));
        saveWishlist(items);
        updateWishlistBadge();
        window.syncWishlistHeartButtons();
        window.renderWishlistList();
    };

    window.renderWishlistList = function () {
        const wrapper = document.getElementById('wishlist-items-wrapper');
        const totalBox = document.getElementById('wishlist-total-box');
        const totalEl = document.getElementById('wishlist-total-amount');
        if (!wrapper) return;

        const items = loadWishlist();
        wrapper.innerHTML = '';

        if (items.length === 0) {
            wrapper.innerHTML = '<div class="text-center py-4 text-muted"><i class="fa-regular fa-heart fs-1 mb-2 opacity-25 d-block"></i><p class="mb-2">Your wishlist is currently empty.</p><a href="customer_menu.php" class="btn btn-sm rounded-pill px-3 fw-semibold" style="background:#D4A373;color:#fff;">Browse Menu</a></div>';
            if (totalBox) totalBox.style.display = 'none';
            return;
        }

        let grandTotal = 0;
        items.forEach(item => {
            const qty = item.quantity || 1;
            const itemPrice = parseFloat(item.price) || 0;
            grandTotal += itemPrice * qty;

            const row = document.createElement('div');
            row.className = 'd-flex justify-content-between align-items-center p-2 rounded-3 bg-light border';
            const imgSrc = resolveWishlistImage(item);
            row.innerHTML = `
                <div class="d-flex align-items-center gap-2 overflow-hidden">
                    <img src="${escapeHtml(imgSrc)}" alt="" onerror="this.onerror=null;this.src='https://placehold.co/100x100/5c3e35/ffffff?text=Cafe';" style="width:42px;height:42px;border-radius:10px;object-fit:cover;flex-shrink:0;">
                    <div class="text-truncate">
                        <h6 class="m-0 fw-bold text-dark text-truncate" style="font-size:0.95rem;">${escapeHtml(item.title)}</h6>
                        <span class="text-muted small">₹${itemPrice.toFixed(2)}</span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <button type="button" class="btn btn-sm rounded-pill px-2 fw-semibold" style="background:#D4A373;color:#fff;font-size:0.75rem;" onclick='addToOrderCart(${JSON.stringify({id: item.id, title: item.title, price: itemPrice, image: item.image || ""})}); closeWishlistModal();'>+ Cart</button>
                    <button type="button" class="btn btn-sm btn-outline-danger border-0 py-1 px-2" onclick="removeFromWishlist('${String(item.id).replace(/'/g, "\\'")}')"><i class="fa-solid fa-trash-can"></i></button>
                </div>
            `;
            wrapper.appendChild(row);
        });

        if (totalBox && totalEl) {
            totalEl.innerText = '₹' + grandTotal.toFixed(2);
            totalBox.style.display = 'block';
        }
    };

    window.openWishlistModal = function () {
        const modal = document.getElementById('wishlist-modal');
        if (!modal) return;
        modal.style.display = 'flex';
        window.renderWishlistList();
    };

    window.closeWishlistModal = function () {
        const modal = document.getElementById('wishlist-modal');
        if (modal) modal.style.display = 'none';
        window.hideWishlistToast();
    };

    // ==================== PERSISTENT ORDER CART LOGIC ====================
    function loadOrderCartFromStorage() {
        try {
            const rawCart = localStorage.getItem(ORDER_CART_KEY);
            const parsedCart = rawCart ? JSON.parse(rawCart) : [];
            orderCart = Array.isArray(parsedCart) ? parsedCart : [];
            const rawOffer = localStorage.getItem(ORDER_OFFER_KEY);
            activeOfferDiscount = rawOffer ? (parseFloat(rawOffer) || 0) : 0.0;
        } catch (e) {
            orderCart = [];
            activeOfferDiscount = 0.0;
        }
    }

    function saveOrderCartToStorage() {
        try {
            if (orderCart.length > 0) {
                localStorage.setItem(ORDER_CART_KEY, JSON.stringify(orderCart));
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

    function updateOrderCartUI() {
        const totalItemsCount = orderCart.reduce((sum, item) => sum + (item.quantity || 1), 0);
        const badge = document.getElementById('order-cart-badge');
        if (badge) badge.innerText = totalItemsCount;
    }

    function showOrderCartToast(msg) {
        const toast = document.getElementById('order-cart-toast');
        const msgEl = document.getElementById('order-toast-msg');
        if (!toast || !msgEl) return;
        msgEl.innerText = msg;
        toast.style.display = 'flex';
        clearTimeout(window.orderToastTimer);
        window.orderToastTimer = setTimeout(hideOrderCartToast, 3200);
    }

    window.hideOrderCartToast = function () {
        const toast = document.getElementById('order-cart-toast');
        if (toast) toast.style.display = 'none';
    };

    window.addToOrderCart = function (item) {
        if (!item || typeof item.id === 'undefined') return;
        if (typeof window.recordRecentlyViewed === 'function') {
            window.recordRecentlyViewed(item);
        }
        const existing = orderCart.find(c => String(c.id) === String(item.id));
        if (existing) {
            existing.quantity = (existing.quantity || 1) + 1;
        } else {
            orderCart.push({
                id: item.id,
                title: item.title,
                price: parseFloat(item.price) || 0,
                cartId: Date.now() + Math.random(),
                quantity: 1,
                is_offer_item: !!item.is_offer_item
            });
        }
        saveOrderCartToStorage();
        updateOrderCartUI();
        showOrderCartToast(item.title + ' added to cart!');
    };

    window.applyClaimedOffer = function (dbOfferItems, discount) {
        activeOfferDiscount = parseFloat(discount) > 0 ? parseFloat(discount) : 20.0;
        if (Array.isArray(dbOfferItems) && dbOfferItems.length > 0) {
            dbOfferItems.forEach(newItem => {
                const existingItem = orderCart.find(c => String(c.id) === String(newItem.id));
                if (existingItem) {
                    existingItem.quantity = (existingItem.quantity || 1) + 1;
                } else {
                    orderCart.push({
                        ...newItem,
                        cartId: Date.now() + Math.random(),
                        quantity: 1,
                        is_offer_item: true
                    });
                }
            });
        }
        saveOrderCartToStorage();
        updateOrderCartUI();
        setTimeout(() => window.openOrderCartModal(), 250);
    };

    function computeOrderTotal() {
        let offerSubtotal = 0;
        let normalSubtotal = 0;
        orderCart.forEach(item => {
            const itemTotal = item.price * (item.quantity || 1);
            if (item.is_offer_item) offerSubtotal += itemTotal;
            else normalSubtotal += itemTotal;
        });
        let discountAmount = (activeOfferDiscount > 0 && offerSubtotal > 0) ? (offerSubtotal * activeOfferDiscount) / 100 : 0;
        return Math.max(0, (offerSubtotal - discountAmount) + normalSubtotal);
    }

    function renderOrderCartList() {
        const wrapper = document.getElementById('order-cart-items-wrapper');
        const totalBox = document.getElementById('order-cart-total-box');
        const breakdownBox = document.getElementById('order-cart-summary-breakdown');
        const orderTypeSec = document.getElementById('order-type-section');
        if (!wrapper) return;

        wrapper.innerHTML = '';

        if (orderCart.length === 0) {
            wrapper.innerHTML = '<div class="text-center py-4 text-muted"><p class="mb-2">Your cart is empty! Add some delicious items from the menu. ☕</p>' +
                (IS_CUSTOMER_MENU_PAGE ? '' : '<a href="customer_menu.php" class="btn btn-sm rounded-pill px-3 fw-semibold" style="background:#5c3e35;color:#fff;">Browse Menu</a>') +
                '</div>';
            if (totalBox) totalBox.style.display = 'none';
            if (orderTypeSec) orderTypeSec.style.display = 'none';
            return;
        }

        let offerSubtotal = 0;
        let normalSubtotal = 0;
        let hasOfferItems = false;

        orderCart.forEach(item => {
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
                    <button type="button" onclick="decreaseOrderQty(${item.cartId})" class="btn btn-sm text-danger fw-bold p-0 px-2 border-0" style="background: #fff0f0; border-radius: 50% !important;">-</button>
                    <span class="fw-bold px-1" style="color: #4e342e; min-width: 20px; text-align: center;">${itemQty}</span>
                    <button type="button" onclick="increaseOrderQty(${item.cartId})" class="btn btn-sm text-success fw-bold p-0 px-2 border-0" style="background: #f0fff0; border-radius: 50% !important;">+</button>
                   </div>`;

            const deleteBtnHtml = item.is_offer_item
                ? ''
                : `<button type="button" onclick="deleteFromOrderCart(${item.cartId})" class="btn btn-sm text-danger fw-bold px-2 py-1 rounded" style="background: #ffdede; border: none; font-size: 0.85rem;">Delete</button>`;

            wrapper.innerHTML += `
                <div class="d-flex justify-content-between align-items-center p-3 mb-2 rounded shadow-sm" style="background: #fdf8f2; border-radius: 16px;">
                    <div>
                        <div class="fw-bold" style="color: #4e342e; font-size:1rem;">
                            ${escapeHtml(item.title)} ${item.is_offer_item ? ' <span class="text-danger" style="font-size:0.75rem;">(Offer)</span>' : ''}
                        </div>
                        <small class="text-muted">₹${item.price} each</small>
                    </div>
                    ${quantityControl}
                    <div class="d-flex align-items-center gap-3">
                        <span class="fw-bold fs-6" style="color: #e67e22;">₹${itemTotal.toFixed(0)}</span>
                        ${deleteBtnHtml}
                    </div>
                </div>
            `;
        });

        let discountAmount = (activeOfferDiscount > 0 && offerSubtotal > 0) ? (offerSubtotal * activeOfferDiscount) / 100 : 0;
        const finalTotal = Math.max(0, (offerSubtotal - discountAmount) + normalSubtotal);

        if (breakdownBox) {
            if (activeOfferDiscount > 0 && offerSubtotal > 0) {
                breakdownBox.innerHTML = `
                    <div class="d-flex justify-content-between text-muted small"><span>Offer Items Total:</span><span>₹${offerSubtotal}</span></div>
                    <div class="d-flex justify-content-between text-success small fw-semibold"><span>Offer Discount (${activeOfferDiscount}%):</span><span>-₹${discountAmount.toFixed(2)}</span></div>
                    ${hasOfferItems ? `<div class="text-end mt-1 mb-2"><button type="button" onclick="removeOfferCombo()" class="btn btn-sm text-danger p-0 fw-bold" style="background:none; border:none; font-size:0.8rem; text-decoration: underline;">Remove Claimed Offer ✕</button></div>` : ''}
                    ${normalSubtotal > 0 ? `<div class="d-flex justify-content-between text-muted small mt-1"><span>Normal Items Total:</span><span>₹${normalSubtotal}</span></div>` : ''}
                `;
                breakdownBox.style.display = 'block';
            } else {
                breakdownBox.style.display = 'none';
            }
        }

        if (totalBox) totalBox.style.display = 'block';
        const grandEl = document.getElementById('order-grand-total-amount');
        if (grandEl) grandEl.innerText = `₹${finalTotal.toFixed(2)}`;
        if (orderTypeSec) orderTypeSec.style.display = 'block';
    }

    window.openOrderCartModal = function () {
        const modal = document.getElementById('order-cart-modal');
        if (!modal) return;
        modal.style.display = 'flex';
        renderOrderCartList();
    };

    window.closeOrderCartModal = function () {
        const modal = document.getElementById('order-cart-modal');
        if (modal) modal.style.display = 'none';
        window.hideOrderCartToast();
    };

    window.increaseOrderQty = function (cartId) {
        const item = orderCart.find(c => c.cartId === cartId);
        if (item) {
            item.quantity += 1;
            saveOrderCartToStorage();
            updateOrderCartUI();
            renderOrderCartList();
        }
    };

    window.decreaseOrderQty = function (cartId) {
        const item = orderCart.find(c => c.cartId === cartId);
        if (item) {
            if (item.quantity > 1) {
                item.quantity -= 1;
            } else if (!item.is_offer_item) {
                orderCart = orderCart.filter(c => c.cartId !== cartId);
            }
            saveOrderCartToStorage();
            updateOrderCartUI();
            renderOrderCartList();
        }
    };

    window.deleteFromOrderCart = function (cartId) {
        const item = orderCart.find(c => c.cartId === cartId);
        if (item && item.is_offer_item) return;
        orderCart = orderCart.filter(c => c.cartId !== cartId);
        saveOrderCartToStorage();
        updateOrderCartUI();
        renderOrderCartList();
    };

    window.removeOfferCombo = function () {
        orderCart = orderCart.filter(item => !item.is_offer_item);
        activeOfferDiscount = 0.0;
        saveOrderCartToStorage();
        updateOrderCartUI();
        renderOrderCartList();
        showOrderCartToast("Offer removed from cart!");
    };

    window.switchOrderType = function (type) {
        chosenOrderType = type;
        const tableContainer = document.getElementById('table-grid-container');
        const takeawayContainer = document.getElementById('takeaway-name-container');
        const labelDine = document.getElementById('label-dinein');
        const labelTake = document.getElementById('label-takeaway');

        if (type === 'Dine-In') {
            if (tableContainer) tableContainer.style.display = 'block';
            if (takeawayContainer) takeawayContainer.style.display = 'none';
            if (labelDine) { labelDine.style.background = '#FAF6F0'; labelDine.style.borderColor = '#d4a373'; }
            if (labelTake) { labelTake.style.background = '#ffffff'; labelTake.style.borderColor = 'rgba(212, 163, 115, 0.3)'; }
            if (chosenTable === 'Takeaway') chosenTable = null;
        } else {
            if (tableContainer) tableContainer.style.display = 'none';
            if (takeawayContainer) takeawayContainer.style.display = 'block';
            if (labelTake) { labelTake.style.background = '#FAF6F0'; labelTake.style.borderColor = '#d4a373'; }
            if (labelDine) { labelDine.style.background = '#ffffff'; labelDine.style.borderColor = 'rgba(212, 163, 115, 0.3)'; }
            chosenTable = 'Takeaway';
        }
    };

    window.selectTable = function (tableName, element) {
        document.querySelectorAll('.table-card.available').forEach(card => {
            card.style.borderColor = 'rgba(212, 163, 115, 0.4)';
            card.style.background = '#FAF6F0';
        });
        element.style.borderColor = '#27ae60';
        element.style.background = 'rgba(39, 174, 96, 0.12)';
        chosenTable = tableName;

        const badge = document.getElementById('selected-table-badge');
        if (badge) {
            badge.innerText = tableName;
            badge.className = 'badge bg-success text-white fw-bold px-2 py-1 rounded-pill shadow-sm';
        }
    };

    window.openPaymentModal = function () {
        if (chosenOrderType === 'Dine-In' && !chosenTable) {
            alert("Please select a table before proceeding to checkout!");
            return;
        }
        if (chosenOrderType === 'Takeaway') {
            const customerName = document.getElementById('takeaway-customer-name').value.trim();
            if (customerName === '') {
                alert("Please enter the Pickup Customer Name or Order Tag!");
                return;
            }
        }
        window.closeOrderCartModal();
        const payTotalEl = document.getElementById('payment-total-amount');
        if (payTotalEl) payTotalEl.innerText = `₹${computeOrderTotal().toFixed(2)}`;
        const payModal = document.getElementById('payment-modal');
        if (payModal) payModal.style.display = 'flex';
    };

    window.closePaymentModal = function () {
        const payModal = document.getElementById('payment-modal');
        if (payModal) payModal.style.display = 'none';
    };

    window.confirmFinalOrder = function () {
        const payMethod = document.getElementById('pay-cod')?.checked ? 'COD' : 'ONLINE';
        const finalTotal = computeOrderTotal();
        const takeawayName = document.getElementById('takeaway-customer-name')?.value || '';

        if (orderCart.length === 0) {
            alert("Your cart is empty!");
            return;
        }

        const formData = new URLSearchParams();
        formData.append('order_type', chosenOrderType || 'Dine-In');
        formData.append('table_number', chosenTable || '');
        formData.append('takeaway_name', takeawayName);
        formData.append('payment_method', payMethod);
        formData.append('total_amount', finalTotal);
        formData.append('cart_items', JSON.stringify(orderCart));

        fetch(PLACE_ORDER_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: formData.toString()
        })
        .then(response => response.text())
        .then(text => {
            try {
                const data = JSON.parse(text);
                if (data.status === 'success') {
                    window.closePaymentModal();
                    const successMsg = document.getElementById('success-msg-text');
                    if (successMsg) {
                        successMsg.innerHTML = 'Your order has been successfully placed! Enjoy your coffee! ☕🎉';
                    }
                    shouldOpenReviewOnClose = !!data.show_review;
                    if (typeof bootstrap !== 'undefined') {
                        new bootstrap.Modal(document.getElementById('orderSuccessModal')).show();
                    }

                    orderCart = [];
                    activeOfferDiscount = 0;
                    saveOrderCartToStorage();
                    updateOrderCartUI();
                } else {
                    alert(data.message || "Could not place order.");
                }
            } catch (e) {
                alert("Server Error while placing order. Response: " + text);
            }
        })
        .catch(error => console.error('Fetch Error:', error));
    };

    window.openReviewModal = function () {
        const reviewEl = document.getElementById('reviewModal');
        if (reviewEl && typeof bootstrap !== 'undefined') {
            new bootstrap.Modal(reviewEl).show();
        }
    };

    window.skipReview = function () {
        window.location.reload();
    };

    document.addEventListener("change", function (event) {
        if (event.target && event.target.name === "payMethod") {
            const qrContainer = document.getElementById('online-qr-container');
            const qrImage = document.getElementById('dynamic-upi-qr');
            const qrAmountText = document.getElementById('qr-amount-text');
            const finalTotal = computeOrderTotal();

            if (event.target.value === "ONLINE" && qrContainer && qrImage && qrAmountText) {
                qrContainer.style.display = "block";
                qrAmountText.innerText = `₹${finalTotal.toFixed(2)}`;
                const upiID = "cafepremium@ybl";
                const payeeName = "Cafe Premium";
                const upiLink = `upi://pay?pa=${upiID}&pn=${encodeURIComponent(payeeName)}&am=${finalTotal.toFixed(2)}&cu=INR`;
                qrImage.src = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(upiLink)}`;
            } else if (qrContainer) {
                qrContainer.style.display = "none";
            }
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        updateWishlistBadge();
        window.syncWishlistHeartButtons();

        // Load persistent Order Cart and merge any pending guest item from public menu login flow
        loadOrderCartFromStorage();
        let pendingMergedTitle = '';
        try {
            const pendingRaw = localStorage.getItem(PENDING_CART_KEY);
            if (pendingRaw) {
                const pendingItem = JSON.parse(pendingRaw);
                if (pendingItem && pendingItem.id) {
                    const existing = orderCart.find(c => String(c.id) === String(pendingItem.id));
                    if (existing) {
                        existing.quantity = (existing.quantity || 1) + 1;
                    } else {
                        orderCart.push({
                            id: pendingItem.id,
                            title: pendingItem.title,
                            price: parseFloat(pendingItem.price) || 0,
                            cartId: Date.now() + Math.random(),
                            quantity: 1,
                            is_offer_item: !!pendingItem.is_offer_item
                        });
                    }
                    pendingMergedTitle = pendingItem.title || 'Item';
                    saveOrderCartToStorage();
                }
                localStorage.removeItem(PENDING_CART_KEY);
            }
        } catch (e) {}

        updateOrderCartUI();

        const urlParams = new URLSearchParams(window.location.search);
        const fromCart = urlParams.get('from_cart') === '1';

        if (pendingMergedTitle) {
            showOrderCartToast(pendingMergedTitle + ' added to your cart!');
        }
        if ((fromCart || pendingMergedTitle) && IS_CUSTOMER_MENU_PAGE && orderCart.length > 0 && !urlParams.get('claim_offer')) {
            setTimeout(() => window.openOrderCartModal(), 250);
        }
        if (fromCart) {
            urlParams.delete('from_cart');
            const qs = urlParams.toString();
            const cleanUrl = window.location.pathname + (qs ? '?' + qs : '');
            window.history.replaceState({}, document.title, cleanUrl);
        }

        // Order Success Modal close -> Review Modal or reload
        const orderSuccessModalEl = document.getElementById('orderSuccessModal');
        if (orderSuccessModalEl) {
            orderSuccessModalEl.addEventListener('hidden.bs.modal', function () {
                if (shouldOpenReviewOnClose) {
                    window.openReviewModal();
                } else {
                    window.location.reload();
                }
            });
        }
        const successContinueBtn = document.getElementById('success-continue-btn');
        if (successContinueBtn && orderSuccessModalEl && typeof bootstrap !== 'undefined') {
            successContinueBtn.addEventListener('click', function () {
                const modalInstance = bootstrap.Modal.getInstance(orderSuccessModalEl);
                if (modalInstance) modalInstance.hide();
            });
        }

        // Profile Dropdown Toggle
        const profileToggle = document.getElementById('profileDropdown');
        const profileMenu = document.getElementById('profileDropdownMenu');
        if (profileToggle && profileMenu) {
            profileToggle.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                profileMenu.classList.toggle('show');
            });
            document.addEventListener('click', function (e) {
                if (!profileToggle.contains(e.target) && !profileMenu.contains(e.target)) {
                    profileMenu.classList.remove('show');
                }
            });
        }
    });
})();
</script>
