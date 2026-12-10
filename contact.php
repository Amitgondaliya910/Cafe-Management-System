<?php   
include 'includes/header.php';
?>

<!-- Hero Banner -->
<section class="contact-hero position-relative">
    <div class="hero-overlay"></div>
    <div class="container position-relative z-1 text-center text-white" data-aos="fade-up">
        <h1 class="display-3 fw-bold mb-3" style="font-family: var(--font-heading);">Get in Touch</h1>
        <p class="lead fw-light mb-4" style="letter-spacing: 1px;">Have a question, reservation request, or feedback? We'd love to hear from you.</p>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section py-5" style="background-color: #FAF8F5;">
    <div class="container py-5">
        <div class="row g-5">
            <!-- Contact Information -->
            <div class="col-lg-5" data-aos="fade-right" data-aos-delay="100">
                <div class="mb-5">
                    <h6 class="text-primary text-uppercase fw-bold mb-2" style="letter-spacing: 2px;">Reach Out</h6>
                    <h2 class="fw-bold mb-4" style="font-family: var(--font-heading); color: var(--dark-color); font-size: 2.5rem;">We're Here for You</h2>
                    <p class="text-muted" style="line-height: 1.8;">Whether you have a question about our menu, want to book a table for a special event, or just want to say hello, we are always ready to assist you.</p>
                </div>

                <div class="contact-info-wrapper">
                    <!-- Info Item -->
                    <div class="info-card d-flex align-items-center mb-4">
                        <div class="info-icon-box me-4">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1" style="color: var(--dark-color);">Visit Us</h5>
                            <p class="text-muted mb-0">123 Cafe Street, Punagam<br>Surat, Gujarat 395010</p>
                        </div>
                    </div>
                    
                    <!-- Info Item -->
                    <div class="info-card d-flex align-items-center mb-4">
                        <div class="info-icon-box me-4">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1" style="color: var(--dark-color);">Call Us</h5>
                            <p class="text-muted mb-0">+91 97275 97275</p>
                        </div>
                    </div>

                    <!-- Info Item -->
                    <div class="info-card d-flex align-items-center mb-4">
                        <div class="info-icon-box me-4">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1" style="color: var(--dark-color);">Email Us</h5>
                            <p class="text-muted mb-0">support@cafepremium.com</p>
                        </div>
                    </div>

                    <!-- Info Item -->
                    <div class="info-card d-flex align-items-center">
                        <div class="info-icon-box me-4">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1" style="color: var(--dark-color);">Opening Hours</h5>
                            <p class="text-muted mb-0">Mon - Fri: 7:00 AM - 9:00 PM<br>Sat - Sun: 8:00 AM - 10:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7" data-aos="fade-left" data-aos-delay="200">
                <div class="contact-form-box p-4 p-md-5">
                    <h3 class="fw-bold mb-4" style="font-family: var(--font-heading); color: var(--dark-color);">Send a Message</h3>
                    <form action="contact.php" method="POST">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control custom-input" id="name" name="name" placeholder="Your Name" required autocomplete="off">
                                    <label for="name">Your Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control custom-input" id="email" name="email" placeholder="Your Email" required autocomplete="off">
                                    <label for="email">Your Email</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control custom-input" id="subject" name="subject" placeholder="Subject" required autocomplete="off">
                                    <label for="subject">Subject</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control custom-input" id="message" name="message" placeholder="Message" style="height: 150px" required></textarea>
                                    <label for="message">Your Message</label>
                                </div>
                            </div>
                                <div class="col-12 mt-4">
                                <button type="submit" class="btn w-100 btn-submit py-3">Send Message<i class="fa-solid fa-paper-plane ms-2"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Custom Styles for Contact Page -->
<style>
    /* Hero Banner */
    .contact-hero {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8rem 0 5rem 0;
        min-height: 50vh;
        background: url('https://images.unsplash.com/photo-1497935586351-b67a49e012bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover fixed;
    }
    .hero-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(15,12,10,0.75);
    }
    .breadcrumb-link {
        color: var(--primary-color);
        text-decoration: none;
        text-transform: uppercase;
        font-size: 0.85rem;
        font-weight: 600;
        letter-spacing: 1px;
    }

    /* Info Cards - Ultra Premium */
    .info-card {
        padding: 1.8rem;
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
        border: 1px solid rgba(255,255,255,0.6);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
        overflow: hidden;
    }
    .info-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 4px; height: 100%;
        background: var(--primary-color);
        transform: scaleY(0);
        transition: transform 0.4s ease;
        transform-origin: bottom;
    }
    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 50px rgba(212,163,115,0.08);
    }
    .info-card:hover::before {
        transform: scaleY(1);
    }
    .info-icon-box {
        width: 65px; height: 65px;
        background: #ffffff;
        color: var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 1.5rem;
        flex-shrink: 0;
        box-shadow: 0 5px 15px rgba(212,163,115,0.08);
        transition: all 0.4s ease;
    }
    .info-card:hover .info-icon-box {
        background: var(--primary-color);
        color: #ffffff;
        transform: rotate(10deg) scale(1.05);
    }

    /* Form Box - Glass/Plush effect */
    .contact-form-box {
        background: #ffffff;
        border-radius: 30px;
        box-shadow: 0 25px 60px rgba(0,0,0,0.05);
        border: 1px solid rgba(212,163,115,0.1);
        position: relative;
        overflow: hidden;
    }
    .contact-form-box::before {
        content: '';
        position: absolute;
        top: -50px; right: -50px;
        width: 150px; height: 150px;
        background: radial-gradient(circle, rgba(212,163,115,0.1) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
        z-index: 0;
    }
    
    /* Custom Floating Inputs */
    .custom-input {
        background: #FBF9F6 !important;
        border: 1px solid transparent !important;
        border-radius: 15px;
        color: var(--dark-color) !important;
        box-shadow: inset 0 2px 5px rgba(0,0,0,0.02) !important;
        font-family: 'Outfit', sans-serif;
        font-size: 1.05rem;
        transition: all 0.3s ease;
        padding-top: 1.6rem !important;
        padding-bottom: 0.6rem !important;
    }
    .custom-input:focus {
        background: #ffffff !important;
        border-color: rgba(212,163,115,0.4) !important;
        box-shadow: 0 5px 20px rgba(212,163,115,0.08) !important;
    }
    .form-floating label {
        color: #999;
        padding-left: 1.2rem;
        font-weight: 300;
    }
    
    /* Submit Button */
    .btn-submit {
        background-color: var(--primary-color);
        color: #ffffff;
        border-radius: 50rem;
        letter-spacing: 2px;
        border: none;
        box-shadow: 0 8px 25px rgba(212,163,115,0.3);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        font-size: 1.05rem;
    }
    .btn-submit:hover {
        background-color: #c89666;
        color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(212,163,115,0.4);
    }
    .btn-submit:active {
        transform: translateY(1px);
        box-shadow: 0 5px 15px rgba(212,163,115,0.2);
    }

    /* Map Styling */
    .styled-map {
        filter: grayscale(80%) sepia(20%) hue-rotate(5deg) contrast(100%);
        transition: filter 0.5s ease;
    }
    .styled-map:hover {
        filter: grayscale(0%) sepia(0%);
    }
</style>

<?php include 'includes/footer.php'; ?>
