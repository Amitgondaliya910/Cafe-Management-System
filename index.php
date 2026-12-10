<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'includes/header.php';
require_once 'includes/db.php';

// 🛒 Claim Offer Click થતાં જ લૉગિન ચેક કરીને સીધા menu.php પર મોકલો
if (isset($_GET['claim_offer_id'])) {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
        echo "<script>window.location.href='auth/login.php';</script>";
        exit();
    }

    $offer_id = intval($_GET['claim_offer_id']);
    if ($offer_id > 0) {
        // ⚡ અહીં claim_offer_id ના બદલે claim_offer મોકલો
        echo "<script>window.location.href='menu.php?claim_offer=" . $offer_id . "';</script>";
        exit();
    }
}

$show_login_modal = false;
$show_success_modal = false;

// 📩 Contact Us Form Submit Logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_contact_message'])) {
    if (!isset($_SESSION['user_id'])) {
        $show_login_modal = true;
    } else {
        $c_name = mysqli_real_escape_string($conn, $_POST['c_name']);
        $c_email = mysqli_real_escape_string($conn, $_POST['c_email']);
        $c_subject = mysqli_real_escape_string($conn, $_POST['c_subject']);
        $c_message = mysqli_real_escape_string($conn, $_POST['c_message']);

        $insert_msg = "INSERT INTO contact_messages (name, email, subject, message) VALUES ('$c_name', '$c_email', '$c_subject', '$c_message')";
        if (mysqli_query($conn, $insert_msg)) {
            $show_success_modal = true; 
        } else {
            echo "<script>alert('Error sending message. Please try again.');</script>";
        }
    }
}

//Today's Special / Offers

$special_offer = null;
$current_day = date('l'); 

$offerQuery = "SELECT * FROM offers WHERE status = 'active' AND day_name = '$current_day' LIMIT 1";
$offerRes = mysqli_query($conn, $offerQuery);

if ($offerRes && mysqli_num_rows($offerRes) > 0) {
    $special_offer = mysqli_fetch_assoc($offerRes);
} else {
    $fallbackQuery = "SELECT * FROM offers WHERE status = 'active' ORDER BY id DESC LIMIT 1";
    $fallbackRes = mysqli_query($conn, $fallbackQuery);
    if ($fallbackRes && mysqli_num_rows($fallbackRes) > 0) {
        $special_offer = mysqli_fetch_assoc($fallbackRes);
    }
}

$offer_item_images = [];
if ($special_offer) {
    $s_off_id = intval($special_offer['id']);
    $ci_q = mysqli_query($conn, "SELECT m.image_url FROM offer_items oi JOIN menu_items m ON oi.menu_item_id = m.id WHERE oi.offer_id = $s_off_id");
    if ($ci_q) {
        while ($ci_r = mysqli_fetch_assoc($ci_q)) {
            $i_raw = trim($ci_r['image_url'] ?? '');
            if (!empty($i_raw)) {
                if (strpos($i_raw, 'http://') === 0 || strpos($i_raw, 'https://') === 0) {
                    $offer_item_images[] = $i_raw;
                } else {
                    $clean_i = ltrim($i_raw, '/');
                    $offer_item_images[] = (strpos($clean_i, 'uploads/') === 0) ? $clean_i : 'uploads/' . $clean_i;
                }
            }
        }
    }
}

$final_banner_img = '';
if (!empty($special_offer['img_url'])) {
    $db_img = trim($special_offer['img_url']);
    if (count($offer_item_images) > 1 && (strpos($db_img, 'strawberry') !== false || count($offer_item_images) >= 2)) {
        $final_banner_img = '';
    } else {
        if (strpos($db_img, 'http://') === 0 || strpos($db_img, 'https://') === 0) {
            $final_banner_img = $db_img;
        } else {
            $clean_img = ltrim($db_img, '/');
            $final_banner_img = (strpos($clean_img, 'uploads/') === 0) ? $clean_img : 'uploads/' . $clean_img;
        }
    }
}

$imgCount = count($offer_item_images);
$isMultiple = ($imgCount >= 2 && empty($final_banner_img));

// 📊 1. Total Happy Customers 
$cust_query = "SELECT COUNT(*) as total_reviews FROM customer_reviews";
$cust_res = mysqli_query($conn, $cust_query);
$cust_row = mysqli_fetch_assoc($cust_res);
$total_happy_customers = $cust_row['total_reviews'] ?? 50;

// 📊 2. Total Menu Items (કેટેગરી કે કેટલોગ ટેબલમાંથી આઇટમ્સ ગણવા માટે - તમારા ટેબલનું નામ 'catalog' હોય તો એ મુજબ ચેન્જ કરવું)
$menu_query = "SELECT COUNT(*) as total_menu FROM menu_items"; 
$menu_res = mysqli_query($conn, $menu_query);
$menu_row = mysqli_fetch_assoc($menu_res);
$total_menu_items = $menu_row['total_menu'] ?? 50;

?>

<!-- ===================== OFFERS CSS ===================== -->
<style>
/* ---- Section Base ---- */
.offers-section {
    background: linear-gradient(135deg, #0d0d0d 0%, #1a1207 50%, #0d0d0d 100%);
    position: relative;
    overflow: hidden;
    padding: 80px 0;
}
.offers-section::before {
    content: '';
    position: absolute;
    top: -120px; left: -120px;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(197,143,60,0.12) 0%, transparent 70%);
    pointer-events: none;
}
.offers-section::after {
    content: '';
    position: absolute;
    bottom: -100px; right: -100px;
    width: 350px; height: 350px;
    background: radial-gradient(circle, rgba(197,143,60,0.08) 0%, transparent 70%);
    pointer-events: none;
}

/* ---- Left Text Side ---- */
.offer-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(197,143,60,0.12);
    border: 1px solid rgba(197,143,60,0.35);
    border-radius: 50px;
    padding: 6px 16px;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 1.8px;
    text-transform: uppercase;
    color: #c58f3c;
    margin-bottom: 20px;
}
.offer-eyebrow .dot-pulse {
    width: 8px; height: 8px;
    background: #c58f3c;
    border-radius: 50%;
    animation: pulse-dot 1.4s ease-in-out infinite;
}
@keyframes pulse-dot {
    0%,100%{ transform:scale(1); opacity:1; }
    50%{ transform:scale(1.6); opacity:0.5; }
}
.offer-title {
    font-size: clamp(1.8rem, 3.5vw, 2.8rem);
    font-weight: 800;
    line-height: 1.2;
    color: #fff;
    margin-bottom: 16px;
}
.offer-title span { color: #c58f3c; }
.offer-desc {
    color: rgba(255,255,255,0.62);
    font-size: 1rem;
    line-height: 1.7;
    margin-bottom: 28px;
}

/* ---- Countdown ---- */
.offer-countdown {
    display: flex;
    gap: 12px;
    margin-bottom: 32px;
}
.timer-unit {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(197,143,60,0.25);
    border-radius: 12px;
    padding: 12px 18px;
    text-align: center;
    min-width: 68px;
    backdrop-filter: blur(6px);
    transition: border-color 0.3s;
}
.timer-unit:hover { border-color: rgba(197,143,60,0.6); }
.timer-unit .num {
    display: block;
    font-size: 1.7rem;
    font-weight: 800;
    color: #c58f3c;
    line-height: 1;
}
.timer-unit .lbl {
    font-size: 0.62rem;
    font-weight: 600;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.4);
    margin-top: 4px;
    display: block;
}

/* ---- CTA Button ---- */
.offer-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #c58f3c, #e8b86d);
    color: #0d0d0d;
    font-weight: 700;
    font-size: 0.95rem;
    padding: 14px 32px;
    border-radius: 50px;
    border: none;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 8px 30px rgba(197,143,60,0.35);
}
.offer-cta-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 40px rgba(197,143,60,0.5);
    color: #0d0d0d;
}
.offer-cta-btn .btn-arrow {
    width: 28px; height: 28px;
    background: rgba(0,0,0,0.18);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    transition: transform 0.3s;
}
.offer-cta-btn:hover .btn-arrow { transform: translateX(4px); }

/* ---- Right Image Panel ---- */
.offer-image-panel {
    position: relative;
    border-radius: 24px;
    overflow: visible;
}

/* -- Discount Badge -- */
.offer-badge {
    position: absolute;
    top: -18px;
    right: -18px;
    width: 80px; height: 80px;
    background: linear-gradient(135deg, #c58f3c, #e8b86d);
    border-radius: 50%;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    z-index: 10;
    box-shadow: 0 8px 24px rgba(197,143,60,0.5);
    animation: badge-bounce 2.5s ease-in-out infinite;
}
@keyframes badge-bounce {
    0%,100%{ transform: rotate(-8deg) scale(1); }
    50%{ transform: rotate(8deg) scale(1.05); }
}
.offer-badge .badge-pct {
    font-size: 1.2rem;
    font-weight: 900;
    color: #0d0d0d;
    line-height: 1;
}
.offer-badge .badge-off {
    font-size: 0.55rem;
    font-weight: 700;
    color: #0d0d0d;
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* ============================================================
   SINGLE IMAGE DESIGN
   ============================================================ */
.offer-single-wrap {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(197,143,60,0.18);
}
.offer-single-wrap img.offer-main-img {
    width: 100%;
    height: 380px;
    object-fit: cover;
    display: block;
    transition: transform 0.5s ease;
}
.offer-single-wrap:hover img.offer-main-img { transform: scale(1.04); }
.offer-single-overlay {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.72) 0%, transparent 100%);
    padding: 24px 20px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.offer-single-overlay .tag-pill {
    background: rgba(197,143,60,0.85);
    color: #0d0d0d;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    padding: 5px 14px;
    border-radius: 50px;
}
.offer-single-overlay .tag-label {
    color: rgba(255,255,255,0.85);
    font-size: 0.85rem;
    font-weight: 500;
}
/* glow ring behind single image */
.offer-single-glow {
    position: absolute;
    inset: -2px;
    border-radius: 26px;
    background: linear-gradient(135deg, rgba(197,143,60,0.4), transparent 60%);
    z-index: -1;
    pointer-events: none;
}

/* ============================================================
   MULTI IMAGE DESIGN  (2 or 3 items)
   ============================================================ */
.offer-multi-wrap {
    border-radius: 24px;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(197,143,60,0.18);
    padding: 28px 24px;
    backdrop-filter: blur(12px);
    min-height: 360px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

/* -- Layout: 2 images -- */
.multi-layout-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    width: 100%;
}
.multi-layout-2 .mi-card {
    border-radius: 18px;
    overflow: hidden;
    position: relative;
    aspect-ratio: 1/1;
    background: #111;
}
.multi-layout-2 .mi-card img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
    display: block;
}
.multi-layout-2 .mi-card:hover img { transform: scale(1.08); }
.multi-layout-2 .mi-card .mi-shine {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(197,143,60,0.18) 0%, transparent 60%);
    pointer-events: none;
}
.multi-layout-2 .mi-card .mi-ring {
    position: absolute;
    inset: 0;
    border-radius: 18px;
    border: 2px solid rgba(197,143,60,0.4);
    pointer-events: none;
    transition: border-color 0.3s;
}
.multi-layout-2 .mi-card:hover .mi-ring { border-color: rgba(197,143,60,0.85); }

/* -- Layout: 3 images -- */
.multi-layout-3 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    grid-template-rows: auto auto;
    gap: 14px;
    width: 100%;
}
.multi-layout-3 .mi-card {
    border-radius: 16px;
    overflow: hidden;
    position: relative;
    background: #111;
}
.multi-layout-3 .mi-card img {
    width: 100%; height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
}
.multi-layout-3 .mi-card:hover img { transform: scale(1.08); }
.multi-layout-3 .mi-card.mi-large {
    grid-column: 1 / -1;
    aspect-ratio: 16/7;
}
.multi-layout-3 .mi-card.mi-small {
    aspect-ratio: 4/3;
}
.multi-layout-3 .mi-card .mi-shine {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(197,143,60,0.15) 0%, transparent 60%);
    pointer-events: none;
}
.multi-layout-3 .mi-card .mi-ring {
    position: absolute;
    inset: 0;
    border-radius: 16px;
    border: 2px solid rgba(197,143,60,0.35);
    pointer-events: none;
    transition: border-color 0.3s;
}
.multi-layout-3 .mi-card:hover .mi-ring { border-color: rgba(197,143,60,0.8); }

/* -- 4+ images fallback: 2x2 grid -- */
.multi-layout-4plus {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    width: 100%;
}
.multi-layout-4plus .mi-card {
    border-radius: 14px;
    overflow: hidden;
    position: relative;
    aspect-ratio: 1/1;
    background: #111;
}
.multi-layout-4plus .mi-card img {
    width: 100%; height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
}
.multi-layout-4plus .mi-card:hover img { transform: scale(1.08); }
.multi-layout-4plus .mi-card .mi-ring {
    position: absolute; inset: 0;
    border-radius: 14px;
    border: 2px solid rgba(197,143,60,0.35);
    pointer-events: none;
}
.multi-layout-4plus .mi-more-overlay {
    position: absolute; inset: 0;
    background: rgba(0,0,0,0.55);
    display: flex; align-items: center; justify-content: center;
    border-radius: 14px;
    font-size: 1.4rem;
    font-weight: 800;
    color: #fff;
}

/* decorative dots */
.offer-deco-dots {
    position: absolute;
    top: 10px; left: -30px;
    display: grid;
    grid-template-columns: repeat(4, 8px);
    gap: 6px;
    opacity: 0.25;
    pointer-events: none;
}
.offer-deco-dots span {
    width: 8px; height: 8px;
    background: #c58f3c;
    border-radius: 50%;
    display: block;
}
</style>

    <!-- Hero Section -->
    <section id="home" class="hero-section d-flex align-items-center">
        <div class="hero-overlay"></div>
        <div class="container position-relative z-1">
            <div class="row align-items-center">
                <div class="col-lg-8 col-md-10 mx-auto mx-lg-0 text-center text-lg-start">
                    <div class="hero-content-box">
                        <span class="badge premium-badge mb-3">Est. 2024</span>
                        <h1 class="display-3 fw-bold text-white mb-4 hero-title">
                            Discover Your <span class="text-highlight">Favorite</span> Cafe Experience.
                        </h1>
                        <p class="lead text-light mb-5 hero-subtitle mx-auto mx-lg-0">
                            Indulge in artisanal meals, decadent pastries, premium beverages, and a cozy atmosphere waiting just for you. Your ultimate escape starts here.
                        </p>
                        <div class="hero-btns">
                            <a href="#menu" class="btn btn-primary custom-btn rounded-pill px-5 py-3 me-3 mb-3 mb-sm-0 shadow">Explore Menu <i class="fa-solid fa-arrow-right ms-2"></i></a>
                            <a href="#about" class="btn btn-outline-light rounded-pill px-5 py-3 shadow">Our Story</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <a href="#categories" class="scroll-indicator text-decoration-none">
            <span class="small text-uppercase text-white-50 tracking-wide mb-2" style="font-size: 0.75rem; letter-spacing: 1px;">Scroll to Explore</span>
            <div class="mouse-icon">
                <div class="wheel"></div>
            </div>
        </a>
    </section>

    <!-- Statistics Section -->
<section class="statistics-section py-5 bg-darker border-bottom border-primary border-opacity-25">
    <div class="container text-white">
        <div class="row text-center align-items-center g-4">
            
            <!-- Happy Customers (ডેટાબેઝમાંથી ડાયનેમિક) -->
            <div class="col-6 col-md-3 position-relative">
                <h2 class="display-4 fw-bold text-primary mb-1"><span class="counter" data-target="<?php echo $total_happy_customers; ?>">0</span><span class="text-white">+</span></h2>
                <p class="text-uppercase tracking-wide mb-0 text-light-50 small fw-bold">Happy Customers</p>
                <div class="d-none d-md-block position-absolute top-50 end-0 translate-middle-y h-50 border-end border-1 border-secondary opacity-50"></div>
            </div>

            <!-- Menu Items (ડેટાબેઝમાંથી ડાયનેમિક) -->
            <div class="col-6 col-md-3 position-relative">
                <h2 class="display-4 fw-bold text-primary mb-1"><span class="counter" data-target="<?php echo $total_menu_items; ?>">0</span><span class="text-white">+</span></h2>
                <p class="text-uppercase tracking-wide mb-0 text-light-50 small fw-bold">Menu Items</p>
                <div class="d-none d-md-block position-absolute top-50 end-0 translate-middle-y h-50 border-end border-1 border-secondary opacity-50"></div>
            </div>

            <!-- Professional Staff (સ્ટેટિક રાખવું હોય તો) -->
            <div class="col-6 col-md-3 position-relative">
                <h2 class="display-4 fw-bold text-primary mb-1"><span class="counter" data-target="15">0</span><span class="text-white">+</span></h2>
                <p class="text-uppercase tracking-wide mb-0 text-light-50 small fw-bold">Professional Staff</p>
                <div class="d-none d-md-block position-absolute top-50 end-0 translate-middle-y h-50 border-end border-1 border-secondary opacity-50"></div>
            </div>

            <!-- Organic Coffee (ફિક્સ્ડ 100%) -->
            <div class="col-6 col-md-3">
                <h2 class="display-4 fw-bold text-primary mb-1"><span class="counter" data-target="100">0</span><span class="text-white">%</span></h2>
                <p class="text-uppercase tracking-wide mb-0 text-light-50 small fw-bold">Organic Coffee</p>
            </div>

        </div>
    </div>
</section>

    <!-- Featured Categories -->
    <section class="section-padding bg-light" id="categories">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="section-subtitle">Discover</h6>
                <h2 class="section-title">Find Your Favorite</h2>
            </div>
            <div class="row g-4">
                <?php
                // ડેટાબેઝમાંથી ફ્ક્ત એ જ કેટેગરીઝ ફેચ કરો જેને એડમિન દ્વારા હોમપેજ પર બતાવવા માટે સિલેક્ટ કરી છે (show_on_home = 1)
                $cat_query = "SELECT * FROM categories WHERE status = 'active' AND show_on_home = 1 ORDER BY id ASC LIMIT 4";
                $cat_res = mysqli_query($conn, $cat_query);

                if ($cat_res && mysqli_num_rows($cat_res) > 0) {
                    while ($cat = mysqli_fetch_assoc($cat_res)) {
                        $cat_name = $cat['category_name'];
                        // જો એડમિન દ્વારા કસ્ટમ ટાઇટલ આપેલું હોય તો તે વાપરો, નહીંતર મૂળ કેટેગરી નામ
                        $display_title = !empty($cat['display_title']) ? $cat['display_title'] : $cat_name;
                        
                        // ઈમેજ પાથ હેન્ડલિંગ (લોકલ ફોલ્ડર assets/images/find_your_favorite/ અથવા CDN લિંક)
                        $raw_img = trim($cat['image_url'] ?? '');
                        if (!empty($raw_img)) {
                            if (strpos($raw_img, 'http://') === 0 || strpos($raw_img, 'https://') === 0) {
                                $cat_img_path = $raw_img;
                            } else {
                                $clean_c = ltrim($raw_img, '/');
                                // જો પાથમાં પહેલેથી assets/ ના હોય તો ઉમેરી દો
                                if (strpos($clean_c, 'assets/') === 0) {
                                    $cat_img_path = $clean_c;
                                } else {
                                    $cat_img_path = 'assets/images/find_your_favorite/' . basename($clean_c);
                                }
                            }
                        } else {
                            $cat_img_path = "https://images.unsplash.com/photo-1511920170033-f8396924c348?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80";
                        }
                ?>
                <div class="col-md-4">
                    <div class="category-card">
                        <img src="<?php echo htmlspecialchars($cat_img_path); ?>" alt="<?php echo htmlspecialchars($display_title); ?>" class="img-fluid" onerror="this.src='https://images.unsplash.com/photo-1511920170033-f8396924c348?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'">
                        <div class="category-content">
                            <h3><?php echo htmlspecialchars($display_title); ?></h3>
                            <a href="menu.php?categories=<?php echo urlencode($cat_name); ?>" class="explore-link">Explore <i class="fa-solid fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                <?php 
                    }
                } else {
                    // Fallback જો કોઈ કેટેગરી હોમપેજ માટે સિલેક્ટ ન થઈ હોય
                    echo '<div class="col-12 text-center text-muted"><p>No featured categories available at the moment.</p></div>';
                }
                ?>
            </div>
        </div>
    </section>


<!-- ===================== OFFERS HTML ===================== -->
<section class="section-padding offers-section" id="offers">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- ===== LEFT: Text ===== -->
            <div class="col-lg-5">
                <div class="offer-eyebrow">
                    <span class="dot-pulse"></span>
                    Today's Special &nbsp;·&nbsp; <?php echo $current_day; ?>
                </div>

                <h2 class="offer-title">
                    <?php echo htmlspecialchars($special_offer['offer_title'] ?? "Today's <span>Special</span> Deal"); ?>
                </h2>

                <p class="offer-desc">
                    <?php echo htmlspecialchars($special_offer['description'] ?? "Get 50% off your second cup of our signature Ethiopian dark roast, plus a complimentary chocolate croissant."); ?>
                </p>

                <!-- Countdown -->
                <div class="offer-countdown">
                    <div class="timer-unit">
                        <span class="num" id="c-hours">00</span>
                        <span class="lbl">Hours</span>
                    </div>
                    <div class="timer-unit">
                        <span class="num" id="c-mins">00</span>
                        <span class="lbl">Mins</span>
                    </div>
                    <div class="timer-unit">
                        <span class="num" id="c-secs">00</span>
                        <span class="lbl">Secs</span>
                    </div>
                </div>

                <a href="menu.php?claim_offer=<?php echo $special_offer['id'] ?? 0; ?>" class="offer-cta-btn">
                    Claim This Offer
                    <span class="btn-arrow"><i class="fa-solid fa-arrow-right fa-xs"></i></span>
                </a>
            </div>

            <!-- ===== RIGHT: Image Panel ===== -->
            <div class="col-lg-7">
                <div class="offer-image-panel">

                    <!-- Discount Badge -->
                    <div class="offer-badge">
                        <span class="badge-pct">
                            <?php echo !empty($special_offer['discount']) ? '-'.intval($special_offer['discount']).'%' : '-50%'; ?>
                        </span>
                        <span class="badge-off">OFF</span>
                    </div>

                    <!-- Decorative dots -->
                    <div class="offer-deco-dots">
                        <?php for($d=0;$d<16;$d++) echo '<span></span>'; ?>
                    </div>

                    <?php if (!$isMultiple): ?>
                        <!-- ===========================
                             SINGLE IMAGE LAYOUT
                             =========================== -->
                        <?php
                            $singleImg = !empty($final_banner_img)
                                ? $final_banner_img
                                : (!empty($offer_item_images[0]) ? $offer_item_images[0] : 'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');
                            $fallbackImg = 'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
                        ?>
                        <div class="offer-single-wrap">
                            <div class="offer-single-glow"></div>
                            <img
                                src="<?php echo htmlspecialchars($singleImg); ?>"
                                alt="<?php echo htmlspecialchars($special_offer['offer_title'] ?? 'Special Offer'); ?>"
                                class="offer-main-img"
                                onerror="this.src='<?php echo $fallbackImg; ?>'"
                            >
                            <div class="offer-single-overlay">
                                <span class="tag-pill">Limited Time</span>
                                <span class="tag-label">Offer valid till midnight</span>
                            </div>
                        </div>

                    <?php elseif ($imgCount === 2): ?>
                        <!-- ===========================
                             2-IMAGE LAYOUT
                             =========================== -->
                        <div class="offer-multi-wrap">
                            <div class="multi-layout-2">
                                <?php foreach($offer_item_images as $i => $src): ?>
                                <div class="mi-card">
                                    <img src="<?php echo htmlspecialchars($src); ?>"
                                         alt="Offer Item <?php echo $i+1; ?>"
                                         onerror="this.src='https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=400&q=80'">
                                    <div class="mi-shine"></div>
                                    <div class="mi-ring"></div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                    <?php elseif ($imgCount === 3): ?>
                        <!-- ===========================
                             3-IMAGE LAYOUT (1 big + 2 small)
                             =========================== -->
                        <div class="offer-multi-wrap">
                            <div class="multi-layout-3">
                                <!-- First image spans full width (hero) -->
                                <div class="mi-card mi-large">
                                    <img src="<?php echo htmlspecialchars($offer_item_images[0]); ?>"
                                         alt="Offer Item 1"
                                         onerror="this.src='https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=600&q=80'">
                                    <div class="mi-shine"></div>
                                    <div class="mi-ring"></div>
                                </div>
                                <!-- Second and third side by side -->
                                <?php for($i=1; $i<=2; $i++): ?>
                                <div class="mi-card mi-small">
                                    <img src="<?php echo htmlspecialchars($offer_item_images[$i]); ?>"
                                         alt="Offer Item <?php echo $i+1; ?>"
                                         onerror="this.src='https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=400&q=80'">
                                    <div class="mi-shine"></div>
                                    <div class="mi-ring"></div>
                                </div>
                                <?php endfor; ?>
                            </div>
                        </div>

                    <?php else: ?>
                        <!-- ===========================
                             4+ IMAGE LAYOUT (2x2, rest hidden)
                             =========================== -->
                        <div class="offer-multi-wrap">
                            <div class="multi-layout-4plus">
                                <?php foreach(array_slice($offer_item_images, 0, 4) as $i => $src): ?>
                                <div class="mi-card">
                                    <img src="<?php echo htmlspecialchars($src); ?>"
                                         alt="Offer Item <?php echo $i+1; ?>"
                                         onerror="this.src='https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=400&q=80'">
                                    <div class="mi-ring"></div>
                                    <?php if ($i === 3 && $imgCount > 4): ?>
                                        <div class="mi-more-overlay">+<?php echo $imgCount - 4; ?></div>
                                    <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                    <?php endif; ?>

                </div><!-- /offer-image-panel -->
            </div>

        </div>
    </div>
</section>


    <!-- Popular Menu Preview -->
    <section class="section-padding bg-light" id="menu">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="section-subtitle">Our Menu</h6>
                <h2 class="section-title">Popular Choices</h2>
            </div>
            
            <div class="row g-4">
                <?php
                // ડેટાબેઝમાંથી પોપ્યુલર અથવા લેટેસ્ટ ૪ મેનુ આઇટમ્સ ફેચ કરો
                $popular_query = "SELECT * FROM menu_items WHERE availability = 'available' ORDER BY rating DESC, id DESC LIMIT 4";
                $popular_res = mysqli_query($conn, $popular_query);

                if ($popular_res && mysqli_num_rows($popular_res) > 0) {
                    while ($pop_item = mysqli_fetch_assoc($popular_res)) {
                        // ઈમેજ પાથ હેન્ડલિંગ (એડમિન પેનલ જેવું જ સચોટ લોજિક)
                        $p_img_raw = trim($pop_item['image_url'] ?? '');
                        if (!empty($p_img_raw)) {
                            if (strpos($p_img_raw, 'http://') === 0 || strpos($p_img_raw, 'https://') === 0) {
                                $p_img_path = $p_img_raw;
                            } else {
                                $clean_p = ltrim($p_img_raw, '/');
                                $p_img_path = (strpos($clean_p, 'uploads/') === 0) ? $clean_p : 'uploads/' . $clean_p;
                            }
                        } else {
                            $p_img_path = 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80';
                        }
                ?>
                <div class="col-lg-6">
                    <div class="menu-item d-flex align-items-center">
                        <img src="<?php echo htmlspecialchars($p_img_path); ?>" alt="<?php echo htmlspecialchars($pop_item['title']); ?>" class="menu-img" onerror="this.src='https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80'">
                        <div class="menu-info flex-grow-1 ms-3">
                            <div class="d-flex justify-content-between border-bottom border-dashed pb-2 mb-2">
                                <h4 class="mb-0 fw-bold"><?php echo htmlspecialchars($pop_item['title']); ?></h4>
                                <h4 class="mb-0 text-primary fw-bold">₹<?php echo number_format($pop_item['price'], 2); ?></h4>
                            </div>
                            <p class="text-muted mb-0"><?php echo htmlspecialchars($pop_item['description']); ?></p>
                        </div>
                    </div>
                </div>
                <?php 
                    }
                } else {
                    echo '<div class="col-12 text-center text-muted"><p>No popular items available at the moment.</p></div>';
                }
                ?>
            </div>
            
            <div class="text-center mt-5">
            <a href="menu.php" class="btn btn-outline-dark rounded-pill px-5 py-3 fw-bold custom-btn">View Full Menu <i class="fa-solid fa-arrow-right ms-2"></i></a>
        </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="section-padding bg-light" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Cafe Interior" class="img-fluid rounded-4 shadow-sm">
                </div>
                <div class="col-lg-5 offset-lg-1">
                    <h6 class="section-subtitle text-start">Why Choose Us</h6>
                    <h2 class="section-title text-start mb-4">We Serve The Best Coffee In Town.</h2>
                    <p class="text-muted mb-4">Our passion for coffee drives us to source the finest organic beans globally. We believe in quality, sustainability, and creating a space where community thrives.</p>
                    
                    <div class="feature-item d-flex align-items-start mb-3">
                        <div class="feature-icon me-3">
                            <i class="fa-solid fa-seedling"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">100% Organic Beans</h5>
                            <p class="text-muted mb-0">Sourced responsibly from fair-trade farms.</p>
                        </div>
                    </div>
                    
                    <div class="feature-item d-flex align-items-start mb-3">
                        <div class="feature-icon me-3">
                            <i class="fa-solid fa-mug-hot"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Expert Baristas</h5>
                            <p class="text-muted mb-0">Crafted with precision and love by professionals.</p>
                        </div>
                    </div>
                    
                    <div class="feature-item d-flex align-items-start">
                        <div class="feature-icon me-3">
                            <i class="fa-solid fa-wifi"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Cozy Ambiance</h5>
                            <p class="text-muted mb-0">Free fast Wi-Fi and comfortable seating.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="section-padding" id="how-it-works">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="section-subtitle">Process</h6>
                <h2 class="section-title">How It Works</h2>
            </div>
            
            <div class="row position-relative process-row">
                <div class="col-md-4 text-center mb-4 mb-md-0 process-step">
                    <div class="process-icon-wrap mx-auto mb-4">
                        <i class="fa-solid fa-mobile-screen process-icon"></i>
                        <span class="process-number">01</span>
                    </div>
                    <h4 class="fw-bold">Easy Ordering</h4>
                    <p class="text-muted px-3">Order via our app or walk in and browse our digital menu.</p>
                </div>
                
                <div class="col-md-4 text-center mb-4 mb-md-0 process-step">
                    <div class="process-icon-wrap mx-auto mb-4">
                        <i class="fa-solid fa-blender process-icon"></i>
                        <span class="process-number">02</span>
                    </div>
                    <h4 class="fw-bold">Freshly Prepared</h4>
                    <p class="text-muted px-3">Your order is handcrafted instantly with fresh ingredients.</p>
                </div>
                
                <div class="col-md-4 text-center process-step">
                    <div class="process-icon-wrap mx-auto mb-4">
                        <i class="fa-solid fa-face-smile process-icon"></i>
                        <span class="process-number">03</span>
                    </div>
                    <h4 class="fw-bold">Enjoy & Relax</h4>
                    <p class="text-muted px-3">Pick up your order and enjoy the perfect taste in our lounge.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Customer Testimonials -->
    <section class="section-padding bg-light testimonials-section position-relative pb-5">
        <div class="container position-relative z-1">
            <div class="text-center mb-5">
                <h6 class="section-subtitle text-primary">Testimonials</h6>
                <h2 class="section-title text-dark">What Our Customers Say</h2>
            </div>
            
            <div class="marquee-wrapper mt-5 overflow-hidden position-relative">
                <div class="marquee-content d-flex align-items-stretch">
                    <?php
                    // ડેટાબેઝમાંથી ફક્ત એ જ રિવ્યુઝ ફેચ કરો જેને એડમિન દ્વારા હોમપેજ પર બતાવવા માટે સિલેક્ટ કર્યા છે (show_on_home = 1)
                    $reviews_query = "SELECT r.*, u.first_name, u.last_name, u.profile_photo 
                                     FROM customer_reviews r 
                                     LEFT JOIN users u ON r.user_id = u.id 
                                     WHERE r.show_on_home = 1 
                                     ORDER BY r.id DESC LIMIT 5";
                    $reviews_res = mysqli_query($conn, $reviews_query);

                    $reviews_array = [];
                    if ($reviews_res && mysqli_num_rows($reviews_res) > 0) {
                        while ($rev = mysqli_fetch_assoc($reviews_res)) {
                            $reviews_array[] = $rev;
                        }
                    }

                    // જો ડેટાબેઝમાં ફીચર્ડ રિવ્યુઝ હોય તો ડાયનેમિક બતાવો, નહીંતર ડિફોલ્ટ સેટ્સ બતાવો
                    if (!empty($reviews_array)) {
                        // ઇન્ફિનિટીવ સ્ક્રોલ લૂપ સરસ રીતે કામ કરે તે માટે એરેને બે વાર પ્રિન્ટ કરીએ છીએ
                        $loop_data = array_merge($reviews_array, $reviews_array);

                        foreach ($loop_data as $rev) {
                            $r_name = trim(($rev['first_name'] ?? '') . ' ' . ($rev['last_name'] ?? ''));
                            if (empty($r_name)) {
                                $r_name = !empty($rev['email']) ? explode('@', $rev['email'])[0] : 'Valued Customer';
                            }

                            // યુઝર ફોટો પાથ હેન્ડલિંગ
                            $r_photo = trim($rev['profile_photo'] ?? '');
                            if (!empty($r_photo)) {
                                if (strpos($r_photo, 'http://') === 0 || strpos($r_photo, 'https://') === 0) {
                                    $r_img_path = $r_photo;
                                } else {
                                    $clean_rp = ltrim($r_photo, '/');
                                    $r_img_path = (strpos($clean_rp, 'uploads/') === 0) ? $clean_rp : 'uploads/' . $clean_rp;
                                }
                            } else {
                                $r_img_path = "https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80";
                            }

                            $rating = intval($rev['rating'] ?? 5);
                            $comment = trim($rev['comment'] ?? 'Amazing experience and wonderful ambiance!');
                            $tag = trim($rev['tags'] ?? 'Verified Customer');
                    ?>
                    <!-- 🌟 d-flex flex-column justify-content-between ઉમેરવાથી બધા કાર્ડ સરખી હાઇટ અને ફોટો એક જ લેવલે રહેશે -->
                    <div class="testimonial-card position-relative bg-white p-4 p-md-5 rounded-4 shadow-lg text-center mx-3 d-flex flex-column justify-content-between" style="border-top: 4px solid var(--primary-color); width: 400px; min-height: 340px; flex-shrink: 0;">
                        <i class="fa-solid fa-quote-right position-absolute top-0 end-0 mt-4 me-4" style="font-size: 3rem; opacity: 0.05; color: var(--dark-color);"></i>
                        
                        <div>
                            <div class="mb-3" style="color: var(--primary-color); font-size: 1.1rem;">
                                <?php 
                                for ($s = 1; $s <= 5; $s++) {
                                    if ($s <= $rating) {
                                        echo '<i class="fa-solid fa-star"></i>';
                                    } else {
                                        echo '<i class="fa-regular fa-star"></i>';
                                    }
                                }
                                ?>
                            </div>
                            <p class="font-italic mb-4 text-dark fs-6 position-relative z-1">"<?php echo htmlspecialchars($comment); ?>"</p>
                        </div>

                        <!-- Bottom Author Details (Always aligned at bottom) -->
                        <div>
                            <img src="<?php echo htmlspecialchars($r_img_path); ?>" alt="User" class="rounded-circle mb-3 shadow-sm" width="60" height="60" style="object-fit: cover; border: 3px solid var(--primary-color);" onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80'">
                            <h6 class="text-dark fw-bold mb-0 font-heading"><?php echo htmlspecialchars($r_name); ?></h6>
                            <p class="text-muted small mb-0 text-uppercase tracking-wide" style="font-size: 0.75rem;"><?php echo htmlspecialchars($tag); ?></p>
                        </div>
                    </div>
                    <?php 
                        }
                    } else {
                        // Fallback static cards if no featured reviews found in DB
                    ?>
                    <div class="testimonial-card position-relative bg-white p-4 p-md-5 rounded-4 shadow-lg text-center mx-3 d-flex flex-column justify-content-between" style="border-top: 4px solid var(--primary-color); width: 400px; min-height: 340px; flex-shrink: 0;">
                        <i class="fa-solid fa-quote-right position-absolute top-0 end-0 mt-4 me-4" style="font-size: 3rem; opacity: 0.05; color: var(--dark-color);"></i>
                        <div>
                            <div class="mb-3" style="color: var(--primary-color); font-size: 1.1rem;">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                            </div>
                            <p class="font-italic mb-4 text-dark fs-6 position-relative z-1">"The best caramel macchiato I've ever had! The ambiance is perfect for getting work done or just chilling with friends. Highly recommended!"</p>
                        </div>
                        <div>
                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="User" class="rounded-circle mb-3 shadow-sm" width="60" height="60" style="object-fit: cover; border: 3px solid var(--primary-color);">
                            <h6 class="text-dark fw-bold mb-0 font-heading">Sarah Jenkins</h6>
                            <p class="text-muted small mb-0 text-uppercase tracking-wide" style="font-size: 0.75rem;">Regular Customer</p>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Preview -->
    <section class="section-padding" id="gallery">
        <div class="container-fluid px-lg-5">
            <div class="text-center mb-5">
                <h6 class="section-subtitle">Moments</h6>
                <h2 class="section-title">Gallery Preview</h2>
            </div>
            
            <div class="row g-2 gallery-grid">
                <div class="col-md-6 col-lg-3">
                    <div class="gallery-item">
                        <a href="https://images.unsplash.com/photo-1497935586351-b67a49e012bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" class="glightbox" data-gallery="cafe-gallery">
                            <img src="https://images.unsplash.com/photo-1497935586351-b67a49e012bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Gallery Image 1" class="img-fluid w-100">
                            <div class="gallery-overlay">
                                <i class="fa-solid fa-magnifying-glass-plus"></i>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="gallery-item">
                        <a href="https://images.unsplash.com/photo-1559525839-b184a4d698c7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" class="glightbox" data-gallery="cafe-gallery">
                            <img src="https://images.unsplash.com/photo-1559525839-b184a4d698c7?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Gallery Image 2" class="img-fluid w-100">
                            <div class="gallery-overlay">
                                <i class="fa-solid fa-magnifying-glass-plus"></i>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="gallery-item">
                        <a href="https://images.unsplash.com/photo-1600093463592-8e36ae95ef56?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" class="glightbox" data-gallery="cafe-gallery">
                            <img src="https://images.unsplash.com/photo-1600093463592-8e36ae95ef56?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Gallery Image 3" class="img-fluid w-100">
                            <div class="gallery-overlay">
                                <i class="fa-solid fa-magnifying-glass-plus"></i>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="gallery-item">
                        <a href="https://images.unsplash.com/photo-1525610553991-2bede1a236e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" class="glightbox" data-gallery="cafe-gallery">
                            <img src="https://images.unsplash.com/photo-1525610553991-2bede1a236e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Gallery Image 4" class="img-fluid w-100">
                            <div class="gallery-overlay">
                                <i class="fa-solid fa-magnifying-glass-plus"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="gallery.php" class="btn btn-outline-dark rounded-pill px-4">View All</a>
            </div>
        </div>
    </section>

    <!-- FAQs -->
    <section class="section-padding bg-light" id="faqs">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-5">
                        <h6 class="section-subtitle">Got Questions?</h6>
                        <h2 class="section-title">Frequently Asked Questions</h2>
                    </div>
                    
                    <div class="accordion custom-accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false">
                                    How can I place an order?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Browse our menu, add your favorite items to the cart, proceed to checkout, and confirm your order.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false">
                                    Do I need to create an account before ordering?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes. Customers need to register and log in to place orders, track order status, and view order history.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false">
                                    What payment methods do you accept?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We accept Cash, UPI, Debit/Credit Cards, and other available payment options.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false">
                                    Can I cancel my order?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Orders can be cancelled only if they are still in the "Pending" status. Once preparation begins, cancellation is not available.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false">
                                    How can I track my order?
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    After placing an order, you can check its status from the "My Orders" section.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6" aria-expanded="false">
                                    Do you offer home delivery?
                                </button>
                            </h2>
                            <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Delivery availability depends on your location. You can also choose takeaway during checkout.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7" aria-expanded="false">
                                    Are there any special offers or discounts?
                                </button>
                            </h2>
                            <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes. We regularly provide seasonal offers, combo deals, and promotional discounts.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq8" aria-expanded="false">
                                    How can I contact customer support?
                                </button>
                            </h2>
                            <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    You can reach us through the Contact page, email, or phone for any assistance.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact & Newsletter -->
    <section class="section-padding" id="contact" style="background-color: #fcfbf9;">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5">
                    <span class="badge text-uppercase mb-4 px-3 py-2 rounded-pill" style="background-color: #faebd7; color: #a67c52; letter-spacing: 1.5px; font-weight: 600;">Contact Us</span>
                    <h2 class="fw-bold mb-4 font-heading" style="color: #2c251f; font-size: 2.5rem;">Get In Touch</h2>
                    <p class="text-muted mb-5" style="line-height: 1.8;">Have questions or want to make a reservation? Drop us a message, or visit us in person!</p>
                    
                    <div class="contact-info-block mb-4 d-flex align-items-start">
                        <div class="contact-icon me-4 flex-shrink-0" style="background-color: #faebd7; color: #a67c52; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #2c251f;">Our Location</h6>
                            <p class="text-muted mb-0 small">123 Cafe Street, Punagam<br>Surat, Gujarat 395010</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-block mb-4 d-flex align-items-start">
                        <div class="contact-icon me-4 flex-shrink-0" style="background-color: #faebd7; color: #a67c52; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #2c251f;">Call Us</h6>
                            <p class="text-muted mb-0 small">+91 97275 97275</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-block mb-4 d-flex align-items-start">
                        <div class="contact-icon me-4 flex-shrink-0" style="background-color: #faebd7; color: #a67c52; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #2c251f;">Email Us</h6>
                            <p class="text-muted mb-0 small">support@cafepremium.com</p> 
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-7">
                    <div class="contact-form-wrapper p-4 p-md-5 rounded-4 bg-white shadow-sm border-0">
                        <h4 class="fw-bold mb-4 font-heading" style="color: #2c251f; font-size: 1.5rem;">Send us a message</h4>
                        <form action="" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="text" name="c_name" class="form-control bg-light border-0 py-3 px-4" placeholder="Your Name" required style="background-color: #FAFAF8 !important; border-radius: 8px;">
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="c_email" class="form-control bg-light border-0 py-3 px-4" placeholder="Your Email" required style="background-color: #FAFAF8 !important; border-radius: 8px;">
                                </div>
                                <div class="col-12">
                                    <input type="text" name="c_subject" class="form-control bg-light border-0 py-3 px-4" placeholder="Subject" style="background-color: #FAFAF8 !important; border-radius: 8px;">
                                </div>
                                <div class="col-12">
                                    <textarea name="c_message" class="form-control bg-light border-0 py-3 px-4" rows="5" placeholder="Message" required style="background-color: #FAFAF8 !important; border-radius: 8px;"></textarea>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" name="send_contact_message" class="btn btn-primary custom-btn w-100 py-3 fw-bold" style="border-radius: 20px; font-size: 1.05rem;">Send Message<i class="fa-solid fa-paper-plane ms-2"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Newsletter -->
            <div class="newsletter-wrapper mt-5 p-5 rounded-4 text-center text-white position-relative shadow-lg" style="background-color: var(--primary-color);">
                <div class="position-relative z-1">
                    <i class="fa-regular fa-envelope mb-3" style="font-size: 3rem; opacity: 0.9;"></i>
                    <h3 class="fw-bold mb-3 font-heading">Subscribe To Our Newsletter</h3>
                    <p class="mb-4" style="color: rgba(255,255,255,0.85);">Get updates on new menu items, special offers, and events.</p>
                    <form class="newsletter-form d-flex mx-auto shadow-sm rounded-pill bg-white p-1" style="max-width: 500px;">
                        <input type="email" class="form-control rounded-pill border-0 px-4 shadow-none text-dark" placeholder="Enter your email address" required style="background: transparent;">
                        <button class="btn btn-dark rounded-pill px-4 fw-bold" type="submit">Subscribe </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- ✅ Success Message Modal (Matching with Add to Cart / Login Design) -->
<div class="modal fade" id="successMessageModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="background-color: #FAF6F0; border-radius: 28px; padding: 1.5rem;">
      
      <!-- Header / Close Icon -->
      <div class="modal-header border-0 pb-0 justify-content-between align-items-center">
        <h5 class="modal-title fw-bold d-flex align-items-center gap-2 m-0" id="successModalLabel" style="font-family: 'Playfair Display', serif; color: #2C221E; font-size: 1.25rem;">
          <i class="fa-solid fa-circle-check text-success"></i> Success
        </h5>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Body Content (Checkmark Icon & Text) -->
      <div class="modal-body text-center py-4">
        <div class="mb-3">
          <i class="fa-solid fa-paper-plane" style="font-size: 3.5rem; color: #2E6B34;"></i>
        </div>
        <h3 class="fw-bold mb-2" style="font-family: 'Playfair Display', serif; color: #2C221E; font-size: 1.5rem;">
          Message Sent Successfully! <span style="font-size: 1.2rem;">✨</span>
        </h3>
        <p class="text-muted small px-3 mb-0" style="line-height: 1.6; font-size: 0.9rem;">
          Thank you for reaching out to us. Our cafe support team will get back to you shortly.
        </p>
      </div>

      <!-- Footer Button (Okay / Close) -->
      <div class="modal-footer border-0 justify-content-center pb-2">
        <button type="button" class="btn rounded-pill px-5 py-2 fw-semibold text-white" data-bs-dismiss="modal" style="background-color: #4A3B32; font-size: 0.9rem;">
          Okay, Thank You!
        </button>
      </div>

    </div>
  </div>
</div>

<!-- ⚡ Midnight Countdown Timer Script -->
<script>
function updateCountdown() {
    const now = new Date();
    const midnight = new Date(now.getFullYear(), now.getMonth(), now.getDate(), 24, 0, 0);
    const diff = midnight - now;

    if (diff <= 0) {
        window.location.reload();
        return;
    }

    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((diff % (1000 * 60)) / 1000);

    const hElem = document.getElementById('c-hours');
    const mElem = document.getElementById('c-mins');
    const sElem = document.getElementById('c-secs');

    if(hElem) hElem.innerText = String(hours).padStart(2, '0');
    if(mElem) mElem.innerText = String(minutes).padStart(2, '0');
    if(sElem) sElem.innerText = String(seconds).padStart(2, '0');
}

setInterval(updateCountdown, 1000);
updateCountdown();
</script>

<!-- ⚡ JavaScript to trigger Modal automatically if user is not logged in -->
<?php if ($show_success_modal): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var successModal = new bootstrap.Modal(document.getElementById('successMessageModal'));
    successModal.show();
});
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>