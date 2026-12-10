<?php $footer_base_dir = isset($base_dir) ? $base_dir : ''; ?>
    <!-- Footer -->
    <footer class="footer pt-5 pb-3 text-white" style="background-color: #2c251f;">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-4 col-md-6">
                    <a class="navbar-brand text-white fs-4 fw-bold mb-3 d-inline-flex align-items-center gap-2" href="<?php echo $footer_base_dir; ?>index.php">
                        <div style="background: linear-gradient(135deg, #c49a6c, #8b5a2b); width: 34px; height: 34px; border-radius: 8px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(139, 90, 43, 0.25);">
                            <i class="fa-solid fa-mug-hot" style="color: #ffffff; font-size: 0.9rem;"></i>
                        </div>
                        <span>CafePremium</span>
                    </a>
                    <p class="text-light-50 mb-3 pe-lg-4">Experience handcrafted coffee, delicious food, and memorable moments every day.</p>
                    <ul class="list-unstyled text-light-50 mb-4">
                        <li class="mb-2"><i class="fa-solid fa-location-dot me-2 text-primary"></i> Surat, Gujarat</li>
                        <li class="mb-2"><i class="fa-solid fa-phone me-2 text-primary"></i> +91 9876543210</li>
                        <li><i class="fa-solid fa-envelope me-2 text-primary"></i> support@cafepremium.com</li>
                    </ul>
                    <div class="social-links d-flex gap-2">
                        <a href="#" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6">
                    <h5 class="fw-bold mb-3">Quick Links</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="<?php echo $footer_base_dir; ?>index.php#home">Home</a></li>
                        <li><a href="<?php echo $footer_base_dir; ?>index.php#about">About Us</a></li>
                        <li><a href="<?php echo $footer_base_dir; ?>menu.php">Menu</a></li>
                        <li><a href="<?php echo $footer_base_dir; ?>index.php#gallery">Gallery</a></li>
                        <li><a href="<?php echo $footer_base_dir; ?>index.php#contact">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h5 class="fw-bold mb-3">Customer Services</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="<?php echo $footer_base_dir; ?>auth/login.php">My Account</a></li>
                        <li><a href="<?php echo $footer_base_dir; ?>auth/login.php">Track Order</a></li>
                        <li><a href="<?php echo $footer_base_dir; ?>auth/login.php">Reservations</a></li>
                        <li><a href="<?php echo $footer_base_dir; ?>auth/privacy.php">Privacy Policy</a></li>
                        <li><a href="<?php echo $footer_base_dir; ?>auth/terms.php">Terms & Conditions</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="fw-bold mb-3">Operating Hours</h5>
                    <ul class="list-unstyled text-light-50">
                        <li class="d-flex justify-content-between mb-2"><span>Mon - Fri:</span> <span>7:00 AM - 8:00 PM</span></li>
                        <li class="d-flex justify-content-between mb-2"><span>Saturday:</span> <span>8:00 AM - 9:00 PM</span></li>
                        <li class="d-flex justify-content-between"><span>Sunday:</span> <span>8:00 AM - 9:00 PM</span></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-top border-secondary pt-3 text-center">
                <p class="text-light-50 mb-0 small">&copy; 2024 Cafe Premium. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- GLightbox JS -->
    <script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if(typeof AOS !== 'undefined') {
                AOS.init({ once: true, duration: 800, offset: 100 });
            }
        });
    </script>
    <!-- Custom JS -->
    <script src="<?php echo $footer_base_dir; ?>assets/js/main.js"></script>
</body>
</html>
