<?php
// 🔌 ૧. જો સેશન ઓલરેડી ચાલુ ના હોય તો જ સેશન સ્ટાર્ટ કરવું
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Premium</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- GLightbox CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .navbar-brand h2 {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 2rem;
        color: #ffffff !important; 
    }
    .navbar-brand h2 span {
        color: #d4a373 !important; 
        font-weight: 700;
    }
        </style>
</head>
<body>

    <!-- Navbar -->
<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
    <nav class="navbar navbar-expand-lg fixed-top custom-navbar" id="navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <div style="background: linear-gradient(135deg, #c49a6c, #8b5a2b); width: 34px; height: 34px; border-radius: 8px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(139, 90, 43, 0.25);">
                    <i class="fa-solid fa-mug-hot" style="color: #ffffff; font-size: 0.9rem;"></i>
                </div>
                <h2>Cafe<span>Premium</span></h2>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars text-light"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'index.php') ? 'active' : ''; ?>" href="index.php#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'about.php') ? 'active' : ''; ?>" href="about.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'menu.php') ? 'active' : ''; ?>" href="menu.php">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'gallery.php') ? 'active' : ''; ?>" href="gallery.php">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'faqs.php') ? 'active' : ''; ?>" href="faqs.php">FAQs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'contact.php') ? 'active' : ''; ?>" href="contact.php">Contact Us</a>
                    </li>
                </ul>
                
                <!-- 🎯 DYNAMIC USER AUTH SECTION -->
<div class="nav-right d-flex gap-3 align-items-center">
    <?php if (isset($_SESSION['user_id']) || isset($_SESSION['customer_id']) || (isset($_SESSION['role']) && $_SESSION['role'] === 'customer')): ?>
        
        <?php if ($current_page === 'menu.php'): ?>
            <button type="button" onclick="openCartModal()" class="btn btn-outline-light rounded-pill px-3 fw-semibold d-flex align-items-center gap-2" style="padding-top: 0.55rem; padding-bottom: 0.55rem; border-width: 1.5px; border-color: rgba(212,163,115,0.6);">
                <i class="fa-solid fa-cart-shopping" style="color: #d4a373;"></i>
                <span>Cart</span>
                <span id="cart-count-badge" class="badge rounded-pill" style="background: #d4a373; color: #1e1a16;">0</span>
            </button>
        <?php endif; ?>

        <!-- 🟢 My Profile બટન હંમેશા દેખાશે -->
        <a href="customer/dashboard.php" class="btn btn-outline-light rounded-pill px-4 fw-semibold d-flex align-items-center gap-2" style="padding-top: 0.6rem; padding-bottom: 0.6rem; border-width: 1.5px;">
            <i class="fa-solid fa-user"></i> My Profile
        </a>

       
        <!-- 🟢 index.php per logout button hide-->
        <?php 
        if ($current_page !== 'index.php'): 
        ?>
            <a href="auth/logout.php" class="btn btn-danger rounded-pill px-4 fw-semibold shadow-sm d-flex align-items-center gap-2" style="padding-top: 0.6rem; padding-bottom: 0.6rem;">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        <?php endif; ?>

    <?php else: ?>

        <!-- 🔴 જો યુઝર લૉગિન ન હોય તો માત્ર Login & Register બટન્સ દેખાશે -->
        <a href="auth/login.php" class="btn btn-outline-light rounded-pill px-4 fw-semibold" style="padding-top: 0.6rem; padding-bottom: 0.6rem; border-width: 1.5px;">Login</a>
        <a href="auth/customer_register.php" class="btn btn-primary custom-btn rounded-pill px-4 fw-semibold shadow-sm" style="padding-top: 0.6rem; padding-bottom: 0.6rem; border: 1.5px solid var(--primary-color);">Register <i class="fa-solid fa-arrow-right ms-1" style="font-size: 0.85em;"></i></a>                
    
    <?php endif; ?>
</div>

            </div>
        </div>
    </nav>