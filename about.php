<?php include 'includes/header.php'; ?>

<!-- Custom Enhancements for About Page -->
<style>
    /* Story Image */
    .story-hero-img {
        height: 450px;
        border: 4px solid white;
        box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        border-radius: 20px;
    }
    
    /* Mission & Vision Cards */
    .value-card {
        background: #ffffff;
        border: 1px solid rgba(212,163,115,0.2);
        border-radius: 24px;
        padding: 50px 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }
    .value-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: var(--secondary-color);
        opacity: 0;
        z-index: -1;
        transition: opacity 0.4s ease;
    }
    .value-card:hover {
        transform: translateY(-10px);
        border-color: var(--primary-color);
        box-shadow: 0 20px 40px rgba(212,163,115,0.15);
    }
    .value-card:hover::before {
        opacity: 0.3;
    }
    
    /* Kitchen Gallery */
    .kitchen-img-1 {
        height: 400px;
        border-radius: 20px;
    }
    .kitchen-img-2, .kitchen-img-3 {
        height: 250px;
        border-radius: 20px;
    }
    
    /* Team Cards */
    .team-avatar {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid white;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        margin-bottom: 25px;
        transition: transform 0.4s ease;
    }
    .team-card {
        background: white;
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 24px;
        padding: 40px 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        transition: all 0.3s ease;
    }
    .team-card:hover {
        box-shadow: 0 15px 40px rgba(212,163,115,0.15);
        transform: translateY(-8px);
    }
    .team-card:hover .team-avatar {
        transform: scale(1.08) rotate(3deg);
    }
    
    /* Quality Promise Glass */
    .glass-panel {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border-radius: 30px;
        padding: 60px;
        box-shadow: 0 25px 60px rgba(0,0,0,0.15);
        border: 1px solid rgba(255,255,255,0.5);
    }
    
    /* CTA Section */
    .cta-banner {
        background: url('https://images.unsplash.com/photo-1447933601403-0c6688de566e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover fixed;
        position: relative;
    }
    .cta-banner::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(30, 26, 22, 0.85); /* Deep rich coffee dark overlay */
    }
</style>

<!-- Internal Page Header (Distinct from Home Page) -->
<section class="position-relative d-flex align-items-center" style="background: var(--dark-color); min-height: 40vh; padding-top: 120px; padding-bottom: 60px; overflow: hidden; margin-bottom: -50px;">
    <!-- Subtle Pattern (No photography) -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url('https://www.transparenttextures.com/patterns/stardust.png'); opacity: 0.2; z-index: 0;"></div>
    
    <!-- Subtle Decorative Glow -->
    <div style="position: absolute; right: 10%; top: 20%; width: 200px; height: 200px; border-radius: 50%; background: var(--primary-color); opacity: 0.15; filter: blur(50px);"></div>
    <div style="position: absolute; left: 5%; bottom: -10%; width: 300px; height: 300px; border-radius: 50%; background: var(--primary-color); opacity: 0.05; filter: blur(60px);"></div>

    <div class="container position-relative z-1 text-center">
        <!-- Breadcrumb Navigation -->
        
        <h1 class="display-3 fw-bold text-white mb-3" style="font-family: var(--font-heading);">
            About <span class="text-primary" style="font-style: italic;">Cafe Premium</span>
        </h1>
        <p class="lead text-light mb-0 mx-auto" style="max-width: 600px; opacity: 0.8; font-weight: 300; line-height: 1.8;">
            More than just a cafe, Cafe Premium brings together handcrafted coffee, delicious cuisine, warm hospitality, and unforgettable experiences in one elegant destination.
        </p>
    </div>
</section>

<!-- Our Story Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center gx-lg-5">
            <div class="col-lg-5 mb-5 mb-lg-0 text-center">
                <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Cafe Interior" class="img-fluid object-fit-cover story-hero-img w-100">
            </div>
            <div class="col-lg-7 ps-lg-5">
                <h6 class="section-subtitle">The Beginning</h6>
                <h2 class="section-title mb-4">Where Every Cup <br>Tells a Story</h2>
                <p class="text-muted fs-5 mb-4" style="line-height: 1.8;">What started as a small dream in a quiet corner of the city has blossomed into a beloved sanctuary for coffee aficionados and food lovers.</p>
                <p class="text-muted mb-0" style="line-height: 1.8;">Our founders traveled the globe, exploring rich coffee cultures and traditional baking techniques. We brought those secrets back home, creating a space where modern elegance meets timeless flavor. Every detail, from our ethically sourced beans to our hand-crafted furniture, is designed to elevate your daily ritual.</p>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="section-padding" style="background-color: #fcf9f2;">
    <div class="container">
        <div class="text-center mb-5 pb-3">
            <h6 class="section-subtitle">Our Values</h6>
            <h2 class="section-title">Mission & Vision</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">The core principles that drive us to deliver excellence every single day.</p>
        </div>
        
        <div class="row g-5 justify-content-center">
            <div class="col-lg-5 col-md-6">
                <div class="value-card text-center h-100">
                    <div class="mb-4 d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 80px; height: 80px; background: var(--secondary-color); border-radius: 50%; color: var(--primary-color);">
                        <i class="fa-solid fa-bullseye fs-2"></i>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-family: var(--font-heading);">Our Mission</h3>
                    <p class="text-muted mb-0 fs-5" style="line-height: 1.7;">To meticulously source, roast, and serve the finest coffee while cultivating a warm, welcoming community environment where every guest feels valued.</p>
                </div>
            </div>
            <div class="col-lg-5 col-md-6">
                <div class="value-card text-center h-100">
                    <div class="mb-4 d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 80px; height: 80px; background: var(--secondary-color); border-radius: 50%; color: var(--primary-color);">
                        <i class="fa-solid fa-eye fs-2"></i>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-family: var(--font-heading);">Our Vision</h3>
                    <p class="text-muted mb-0 fs-5" style="line-height: 1.7;">To be recognized globally as the gold standard for cafe experiences, setting new benchmarks in sustainability, culinary excellence, and hospitality.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Inside Our Kitchen (Custom Generated Images) -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5 pb-2">
            <h6 class="section-subtitle">Behind The Scenes</h6>
            <h2 class="section-title">Inside Our Kitchen</h2>
        </div>
        
        <div class="row g-4 align-items-center">
            <div class="col-md-7">
                <img src="assets/images/inside_kitchen-1.jpg" alt="Commercial Kitchen" class="img-fluid w-100 object-fit-cover shadow-sm kitchen-img-1">
            </div>
            <div class="col-md-5 d-flex flex-column gap-4">
                <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Chefs cooking" class="img-fluid w-100 object-fit-cover shadow-sm kitchen-img-2">
                <img src="assets/images/inside_kitchen-2.jpg" alt="Bakery oven" class="img-fluid w-100 object-fit-cover shadow-sm kitchen-img-3">
            </div>
        </div>
    </div>
</section>

<!-- Meet Our Team (Fixed Contrast with bg-white) -->
<!-- Adding a subtle off-white background to fix the white-on-white card issue -->
<section class="section-padding" style="background-color: #fcf9f2;">
    <div class="container">
        <div class="text-center mb-5 pb-3">
            <h6 class="section-subtitle">The Masters</h6>
            <h2 class="section-title">Meet Our Team</h2>
            <p class="text-muted mx-auto" style="max-width: 500px;">The passionate experts who pour their hearts into every cup and craft every pastry to perfection.</p>
        </div>
        
        <div class="row g-4 justify-content-center">
            <!-- Team 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="team-card text-center h-100 d-flex flex-column align-items-center">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="team-avatar" alt="Tirth Sharma">
                    <h4 class="fw-bold mb-1" style="font-family: var(--font-heading);">Tirth Sharma</h4>
                    <p class="small fw-bold text-primary text-uppercase mb-3" style="letter-spacing: 1px;">Founder & Owner</p>
                    <p class="text-muted small mb-4 px-2" style="line-height: 1.6;">Passionate about delivering exceptional coffee, fresh food, and memorable experiences for every guest.</p>
                    <div class="d-flex justify-content-center gap-3 mt-auto">
                        <a href="#" class="text-muted hover-primary d-inline-flex align-items-center justify-content-center rounded-circle border shadow-sm" style="width: 40px; height: 40px; text-decoration: none; transition: all 0.3s ease;"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="text-muted hover-primary d-inline-flex align-items-center justify-content-center rounded-circle border shadow-sm" style="width: 40px; height: 40px; text-decoration: none; transition: all 0.3s ease;"><i class="fa-brands fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <!-- Team 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="team-card text-center h-100 d-flex flex-column align-items-center">
                    <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="team-avatar" alt="Aarav Patel">
                    <h4 class="fw-bold mb-1" style="font-family: var(--font-heading);">Aarav Patel</h4>
                    <p class="small fw-bold text-primary text-uppercase mb-3" style="letter-spacing: 1px;">Executive Pastry Chef</p>
                    <p class="text-muted small mb-4 px-2" style="line-height: 1.6;">Specializes in handcrafted espresso, latte art, and premium coffee brewing.</p>
                    <div class="d-flex justify-content-center gap-3 mt-auto">
                        <a href="#" class="text-muted hover-primary d-inline-flex align-items-center justify-content-center rounded-circle border shadow-sm" style="width: 40px; height: 40px; text-decoration: none; transition: all 0.3s ease;"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="text-muted hover-primary d-inline-flex align-items-center justify-content-center rounded-circle border shadow-sm" style="width: 40px; height: 40px; text-decoration: none; transition: all 0.3s ease;"><i class="fa-brands fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <!-- Team 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="team-card text-center h-100 d-flex flex-column align-items-center">
                    <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="team-avatar" alt="Krish Shah">
                    <h4 class="fw-bold mb-1" style="font-family: var(--font-heading);">Krish Shah</h4>
                    <p class="small fw-bold text-primary text-uppercase mb-3" style="letter-spacing: 1px;">Master Barista</p>
                    <p class="text-muted small mb-4 px-2" style="line-height: 1.6;">Creates artisan cakes, pastries, and desserts using fresh ingredients every day.</p>
                    <div class="d-flex justify-content-center gap-3 mt-auto">
                        <a href="#" class="text-muted hover-primary d-inline-flex align-items-center justify-content-center rounded-circle border shadow-sm" style="width: 40px; height: 40px; text-decoration: none; transition: all 0.3s ease;"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="text-muted hover-primary d-inline-flex align-items-center justify-content-center rounded-circle border shadow-sm" style="width: 40px; height: 40px; text-decoration: none; transition: all 0.3s ease;"><i class="fa-brands fa-facebook"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quality Promise -->
<section class="section-padding" style="background: url('https://images.unsplash.com/photo-1610889556528-9a770e32642f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover fixed;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="glass-panel text-center">
                    <h6 class="section-subtitle">No Compromises</h6>
                    <h2 class="section-title text-dark mb-4">Our Quality Promise</h2>
                    <p class="text-muted mb-5 mx-auto fs-5" style="max-width: 750px; line-height: 1.8;">We believe that greatness cannot be rushed. From partnering with fair-trade coffee estates to working with local organic dairy farmers, every ingredient that enters our doors meets the highest standards of quality.</p>
                    
                    <div class="row g-4 mt-2 border-top pt-5">
                        <div class="col-md-4">
                            <i class="fa-solid fa-leaf fs-1 mb-3 text-primary"></i>
                            <h4 class="fw-bold mb-2" style="font-family: var(--font-heading);">100% Organic</h4>
                            <p class="text-muted small">Locally sourced produce.</p>
                        </div>
                        <div class="col-md-4 border-start border-end">
                            <i class="fa-solid fa-fire-burner fs-1 mb-3 text-primary"></i>
                            <h4 class="fw-bold mb-2" style="font-family: var(--font-heading);">Daily Roasted</h4>
                            <p class="text-muted small">Fresh beans every morning.</p>
                        </div>
                        <div class="col-md-4">
                            <i class="fa-solid fa-hand-holding-heart fs-1 mb-3 text-primary"></i>
                            <h4 class="fw-bold mb-2" style="font-family: var(--font-heading);">Fair Trade</h4>
                            <p class="text-muted small">Equitable pay for all farmers.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action (Distinct from Footer) -->
<section class="section-padding cta-banner text-white text-center">
    <div class="container py-3 position-relative z-1">
        <h2 class="section-title text-white mb-4">Ready to Experience It?</h2>
        <p class="lead text-white mb-5 mx-auto" style="max-width: 600px; opacity: 0.9; font-weight: 300;">Step into our world of exceptional flavors and let us treat you to something extraordinary today.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="menu.php" class="btn btn-dark custom-btn rounded-pill px-5 py-3 shadow"><i class="fa-solid fa-book-open me-2"></i> View Our Menu</a>
            <a href="index.php#contact" class="btn btn-outline-light rounded-pill px-5 py-3 shadow"><i class="fa-solid fa-location-dot me-2"></i> Find Our Cafe</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
