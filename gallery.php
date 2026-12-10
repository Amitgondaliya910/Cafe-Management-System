<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// ડેટાબેઝ કનેક્શન ફાઇલ ઇન્ક્લુડ કરો (જો પાથ અલગ હોય તો ચેન્જ કરી લેવો)
require_once 'includes/db.php'; 

include 'includes/header.php'; 
?>

<!-- Hero Section with Background Image -->
<section class="position-relative d-flex align-items-center justify-content-center text-center py-5" style="background: url('assets/images/hero-gallery.jpg') center/cover fixed; min-height: 55vh; margin-bottom: -50px; background-color: #2a2520;">
    <!-- Dark Gradient Overlay -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, rgba(15, 12, 10, 0.9) 0%, rgba(15, 12, 10, 0.4) 100%);"></div>
    <div class="container position-relative z-1" data-aos="fade-up" style="padding-top: 30px;">
        <h1 class="display-3 fw-bold text-white mb-3" style="font-family: var(--font-heading); letter-spacing: -1px;">
            The Art of <span class="text-primary" style="font-style: italic;">Coffee</span>
        </h1>
        <p class="lead text-light mx-auto mb-0" style="max-width: 600px; opacity: 0.85; font-weight: 300; line-height: 1.8;">
            Explore our gallery showcasing handcrafted coffee, delicious food, elegant interiors, and memorable moments at Cafe Premium.
        </p>
    </div>
</section>

<!-- Filter & Asymmetric Grid Gallery Section -->
<section class="section-padding" style="background-color: #fcf9f2; padding-top: 100px; padding-bottom: 80px;">
    <div class="container-fluid px-4 px-md-5">
        
        <!-- Category Filter -->
        <div class="d-flex flex-wrap justify-content-center gap-3 mb-5 pb-3" data-aos="fade-up">
            <button class="btn rounded-pill px-4 filter-btn active shadow-sm" data-filter="all">All</button>
            <button class="btn rounded-pill px-4 filter-btn shadow-sm" data-filter="coffee">Coffee</button>
            <button class="btn rounded-pill px-4 filter-btn shadow-sm" data-filter="food">Food</button>
            <button class="btn rounded-pill px-4 filter-btn shadow-sm" data-filter="desserts">Desserts</button>
            <button class="btn rounded-pill px-4 filter-btn shadow-sm" data-filter="interior">Interior</button>
            <button class="btn rounded-pill px-4 filter-btn shadow-sm" data-filter="kitchen">Kitchen</button>
            <button class="btn rounded-pill px-4 filter-btn shadow-sm" data-filter="events">Events</button>
        </div>

        <!-- Modern Editorial Asymmetric Grid -->
        <div class="asymmetric-grid" id="galleryGrid" data-aos="fade-up" data-aos-delay="100">
            <?php 
            // 🌟 ડેટાબેઝમાંથી ગેલરી ડેટા ફેચ કરવાની લોજિક
            $gallery_query = "SELECT * FROM gallery ORDER BY id DESC";
            $gallery_res = mysqli_query($conn, $gallery_query);

            if ($gallery_res && mysqli_num_rows($gallery_res) > 0) {
                while ($item = mysqli_fetch_assoc($gallery_res)) {
                    $img_raw = trim($item['image'] ?? '');
                    if (!empty($img_raw)) {
                        // જો લિંક http થી ચાલુ થતી હોય તો એ જ રાખો
                        if (strpos($img_raw, 'http') === 0) {
                            $image_path = $img_raw;
                        } else {
                            $clean_img = ltrim($img_raw, '/');
                            // જો પાથમાં પહેલેથી assets/ હોય તો એ જ વાપરો, બાકી ફોલ્ડરનું નામ જોડી દો
                            if (strpos($clean_img, 'assets/') === 0) {
                                $image_path = $clean_img;
                            } else {
                                $image_path = 'assets/images/gallery/' . $clean_img;
                            }
                        }
                    } else {
                        $image_path = 'assets/images/gallery/default.jpg';
                    }

                    $category = strtolower(trim($item['cat'] ?? 'coffee'));
                    $title = htmlspecialchars($item['title'] ?? 'Cafe Moment');
                    $type = htmlspecialchars($item['type'] ?? 'item-standard');
            ?>
            <div class="gallery-item <?php echo $type; ?> <?php echo $category; ?>">
                <a href="<?php echo htmlspecialchars($image_path); ?>" class="glightbox gallery-card d-block position-relative rounded-5 overflow-hidden h-100" data-gallery="premium-gallery" data-title="<?php echo $title; ?>">
                    <img src="<?php echo htmlspecialchars($image_path); ?>" alt="<?php echo $title; ?>" class="img-fluid w-100 h-100 object-fit-cover lazy-load" style="background-color: #e9e5db;" loading="lazy">
                    <!-- Frosted Glass Slide-Up Panel -->
                    <div class="gallery-glass-panel position-absolute w-100 d-flex align-items-center justify-content-between px-4 py-3">
                        <h5 class="text-white fw-bold mb-0" style="font-family: var(--font-heading); letter-spacing: 0.5px; text-shadow: 0 2px 4px rgba(0,0,0,0.3);"><?php echo $title; ?></h5>
                        <div class="glass-icon rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3);">
                            <i class="fa-solid fa-arrow-right text-white"></i>
                        </div>
                    </div>
                </a>
            </div>
            <?php 
                }
            } else {
            ?>
                <p class="text-center text-muted fw-light w-100" style="font-size: 1.1rem;">No gallery items found in database.</p>
            <?php } ?>
        </div>

    </div>
</section>

<!-- Luxury CTA Section -->
<section class="cta-banner py-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--dark-color), #0a0807);">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url('https://www.transparenttextures.com/patterns/stardust.png'); opacity: 0.15; z-index: 0;"></div>
    
    <div class="container position-relative z-1 text-center py-5" data-aos="zoom-in">
        <h2 class="display-4 fw-bold text-white mb-4" style="font-family: var(--font-heading); letter-spacing: -1px;">Ready to <span class="text-primary" style="font-style: italic;">Experience</span> It?</h2>
        <p class="lead text-light mb-5 mx-auto fw-light" style="max-width: 600px; opacity: 0.8; line-height: 1.8;">
            Step into our world of exceptional flavors and let us treat you to something extraordinary today. Reserve your spot or explore what's cooking.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="menu.php" class="btn btn-outline-light rounded-pill px-5 py-3 shadow-sm text-uppercase fw-bold" style="letter-spacing: 1px; border-width: 2px;"><i class="fa-solid fa-book-open me-2"></i> View Our Menu</a>
            <a href="index.php#contact" class="btn btn-primary custom-btn rounded-pill px-5 py-3 shadow-lg text-uppercase fw-bold" style="letter-spacing: 1px; border-width: 2px; border-color: var(--primary-color);"><i class="fa-solid fa-calendar-check me-2"></i> Book a Table</a>
        </div>
    </div>
</section>

<!-- Custom CSS & JS for Gallery -->
<style>
    /* Filter Button Styling */
    .filter-btn {
        border: 1.5px solid var(--primary-color) !important;
        color: var(--primary-color) !important;
        background: transparent !important;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }
    .filter-btn:hover, .filter-btn.active {
        background: var(--primary-color) !important;
        color: white !important;
        box-shadow: 0 5px 15px rgba(212,163,115,0.3) !important;
        transform: translateY(-2px);
    }
    
    /* Premium Uniform Flexbox Grid */
    .asymmetric-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 2rem;
        margin: 0 auto;
    }
    
    .gallery-item {
        flex: 0 0 calc(33.333% - 1.35rem);
        aspect-ratio: 1 / 1;
        transition: all 0.4s ease;
    }

    @media (max-width: 991px) {
        .gallery-item {
            flex: 0 0 calc(50% - 1rem);
        }
    }
    @media (max-width: 575px) {
        .gallery-item {
            flex: 0 0 100%;
        }
    }
    .gallery-item.hide {
        display: none !important;
    }
    
    .gallery-card {
        box-shadow: 0 15px 35px rgba(212, 163, 115, 0.1);
        transition: box-shadow 0.6s cubic-bezier(0.165, 0.84, 0.44, 1), transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .gallery-card:hover {
        box-shadow: 0 25px 50px rgba(212, 163, 115, 0.25);
        transform: translateY(-8px);
    }

    .gallery-card img {
        transition: transform 0.8s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    
    .gallery-glass-panel {
        bottom: 0; 
        left: 0; 
        background: rgba(20, 18, 15, 0.6);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        transform: translateY(100%);
        transition: transform 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    
    .gallery-card:hover img {
        transform: scale(1.05);
    }
    .gallery-card:hover .gallery-glass-panel {
        transform: translateY(0);
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof GLightbox !== 'undefined') {
            const lightbox = GLightbox({
                selector: '.glightbox',
                touchNavigation: true,
                loop: true,
                zoomable: true
            });
        }
        
        const filterBtns = document.querySelectorAll('.filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');
        
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                const filterValue = btn.getAttribute('data-filter');
                
                galleryItems.forEach(item => {
                    if (filterValue === 'all' || item.classList.contains(filterValue)) {
                        item.classList.remove('hide');
                        item.style.animation = 'none';
                        item.offsetHeight; 
                        item.style.animation = 'fadeInUp 0.6s ease forwards';
                    } else {
                        item.classList.add('hide');
                    }
                });
            });
        });
    });
</script>

<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<?php include 'includes/footer.php'; ?>