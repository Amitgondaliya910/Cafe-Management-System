<?php include 'includes/header.php'; ?>

<!-- Hero Section with Breadcrumb -->
<section class="faq-hero position-relative">
    <div class="faq-hero-overlay"></div>
    <div class="container position-relative z-1 text-center" data-aos="fade-up">
        <h1 class="hero-title">Frequently Asked <span>Questions</span></h1>
        <p class="hero-text">Find answers to common questions about our menu, online orders, payments, and cafe services.</p>
    </div>
</section>

<!-- Search & FAQ Section -->
<section class="faq-main position-relative overflow-hidden">
    <!-- Background abstract shapes for glassmorphism effect -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: url('https://www.transparenttextures.com/patterns/cubes.png'); opacity: 0.03; pointer-events: none;"></div>
    
    <div class="container position-relative z-1">
        
        <!-- Premium Search Bar -->
        <div class="row justify-content-center mb-5" data-aos="fade-up" data-aos-delay="100">
            <div class="col-lg-8 col-xl-7">
                <div class="premium-search-wrapper position-relative">
                    <div class="search-icon-box">
                        <i class="fa-solid fa-search"></i>
                    </div>
                    <input type="text" id="faqSearchInput" class="premium-search-input form-control" placeholder="What are you looking for?" autocomplete="off">
                    <div class="search-btn-box position-absolute end-0 top-50 translate-middle-y pe-2">
                        <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.9rem;">Search</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8" id="faqAccordionContainer">
                <?php
                $faq_categories = [
                    [
                        'icon' => 'fa-mug-hot',
                        'title' => 'General',
                        'id' => 'General',
                        'items' => [
                            ['q' => 'What are your operating hours?', 'a' => 'We are open Monday through Friday from 7:00 AM to 8:00 PM, and weekends from 8:00 AM to 9:00 PM.'],
                            ['q' => 'Do you offer free Wi-Fi?', 'a' => 'Yes, we provide complimentary high-speed Wi-Fi to all our guests.']
                        ]
                    ],
                    [
                        'icon' => 'fa-chair',
                        'title' => 'Table Booking',
                        'id' => 'TableBooking',
                        'items' => [
                            ['q' => 'Do I need to book a table in advance?', 'a' => 'Walk-ins are always welcome, but we recommend booking ahead during our busy weekend brunch hours (9 AM - 1 PM).'],
                            ['q' => 'How long can I keep my reserved table?', 'a' => 'Standard reservations are for 90 minutes to ensure all our guests get a chance to dine with us.']
                        ]
                    ],
                    [
                        'icon' => 'fa-utensils',
                        'title' => 'Menu & Food',
                        'id' => 'MenuFood',
                        'items' => [
                            ['q' => 'Do you have vegan and gluten-free options?', 'a' => 'Yes, we offer plant-based milks, vegan pastries, and several gluten-free bread choices for our sandwiches.'],
                            ['q' => 'Where do you source your coffee beans?', 'a' => 'Our beans are 100% ethically sourced and fair-trade from small-batch farms in Colombia and Ethiopia.']
                        ]
                    ],
                    [
                        'icon' => 'fa-bag-shopping',
                        'title' => 'Orders',
                        'id' => 'Orders',
                        'items' => [
                            ['q' => 'Can I place an order for pickup?', 'a' => 'Absolutely! You can order ahead via our website or mobile app for quick and easy pickup at the counter.'],
                            ['q' => 'Do you deliver?', 'a' => 'We currently partner with major delivery applications for local delivery within a 5-mile radius.']
                        ]
                    ],
                    [
                        'icon' => 'fa-credit-card',
                        'title' => 'Payments',
                        'id' => 'Payments',
                        'items' => [
                            ['q' => 'What payment methods do you accept?', 'a' => 'We accept all major credit cards, Apple Pay, Google Pay, and cash.'],
                            ['q' => 'Are my online payments secure?', 'a' => 'Yes, all online transactions are encrypted and processed through our highly secure payment gateway.']
                        ]
                    ],
                    [
                        'icon' => 'fa-user-circle',
                        'title' => 'Customer Account',
                        'id' => 'CustomerAccount',
                        'items' => [
                            ['q' => 'How do I create an account?', 'a' => 'You can easily create an account by clicking the "Register" button in the top right corner of our navigation menu.'],
                            ['q' => 'I forgot my password. What should I do?', 'a' => 'Click the "Forgot Password" link on the login page, and we will email you instructions to reset it safely.']
                        ]
                    ],
                    [
                        'icon' => 'fa-gift',
                        'title' => 'Offers & Rewards',
                        'id' => 'OffersRewards',
                        'items' => [
                            ['q' => 'Do you have a loyalty program?', 'a' => 'Yes! Join our Cafe Premium Rewards club. You earn points for every purchase which can be redeemed for free coffee and pastries.'],
                            ['q' => 'How do I apply a discount code?', 'a' => 'You can enter your discount or promo code during the checkout process before finalizing your online order.']
                        ]
                    ],
                    [
                        'icon' => 'fa-headset',
                        'title' => 'Contact & Support',
                        'id' => 'ContactSupport',
                        'items' => [
                            ['q' => 'How can I contact customer support?', 'a' => 'You can reach us via the Contact Us page, email us directly at support@cafepremium.com, or call us during business hours.'],
                            ['q' => 'How long does it take for support to reply?', 'a' => 'Our dedicated support team typically responds to all email inquiries within 24 business hours.']
                        ]
                    ]
                ];
                
                foreach ($faq_categories as $index => $cat): 
                    $delay = $index * 50; // Staggered animation
                ?>
                <div class="faq-category-block mb-5" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                    <h3 class="category-title"><i class="fa-solid <?php echo $cat['icon']; ?>"></i> <?php echo $cat['title']; ?></h3>
                    <div class="accordion custom-accordion" id="accordion<?php echo $cat['id']; ?>">
                        <?php foreach ($cat['items'] as $i => $item): $collapseId = "collapse" . $cat['id'] . $i; ?>
                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo $collapseId; ?>">
                                    <?php echo $item['q']; ?>
                                </button>
                            </h2>
                            <div id="<?php echo $collapseId; ?>" class="accordion-collapse collapse" data-bs-parent="#accordion<?php echo $cat['id']; ?>">
                                <div class="accordion-body faq-answer"><?php echo $item['a']; ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- No Results State (Hidden by default) -->
                <div id="noResults" class="text-center py-5 d-none">
                    <i class="fa-solid fa-search fs-1 text-muted mb-3 opacity-50"></i>
                    <h4 class="fw-bold" style="font-family: var(--font-heading); color: var(--dark-color);">No results found</h4>
                    <p class="text-muted">We couldn't find any FAQs matching your search.</p>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Contact Support CTA -->
<section class="cta-section pb-5 pt-0" style="background-color: #FAF8F5;">
    <div class="container" data-aos="zoom-in">
        <div class="cta-box text-center">
            <div class="cta-icon-wrapper mb-4">
                <i class="fa-regular fa-envelope"></i>
            </div>
            <h3 class="cta-title">Still need help?</h3>
            <p class="cta-text mx-auto mb-4">If you couldn't find the answer to your question, our dedicated support team is ready to assist you seven days a week.</p>
            <a href="contact.php" class="cta-custom-btn">Contact Support</a>
        </div>
    </div>
</section>  

<style>
    /* Hero Banner */
    .faq-hero {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 7rem 0 4rem 0;
        min-height: 45vh;
        background: url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover fixed;
    }
    .faq-hero-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(to right, rgba(15,12,10,0.9), rgba(15,12,10,0.7));
    }
    .breadcrumb-link {
        color: var(--primary-color);
        text-decoration: none;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 1px;
        font-size: 0.85rem;
    }
    .breadcrumb-active {
        color: #fff;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 1px;
        font-size: 0.85rem;
        opacity: 0.5;
    }
    .hero-title {
        font-family: var(--font-heading);
        font-size: 4rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 1rem;
    }
    .hero-title span {
        color: var(--primary-color);
        font-style: italic;
    }
    .hero-text {
        font-size: 1.15rem;
        color: rgba(255,255,255,0.8);
        max-width: 550px;
        margin: 0 auto;
        font-weight: 300;
        line-height: 1.7;
    }

    /* Main FAQ Section */
    .faq-main {
        background-color: #FAF8F5;
        padding: 5rem 0;
    }
    
    /* Premium Search Bar UI */
    .premium-search-wrapper {
        background: #ffffff;
        border-radius: 50rem;
        padding: 0.5rem;
        box-shadow: 0 10px 40px rgba(0,0,0,0.06);
        border: 1px solid rgba(212,163,115,0.2);
        transition: all 0.3s ease;
    }
    .premium-search-wrapper:focus-within {
        box-shadow: 0 15px 50px rgba(212,163,115,0.2);
        border-color: rgba(212,163,115,0.5);
    }
    .search-icon-box {
        position: absolute;
        left: 1.8rem;
        top: 50%;
        transform: translateY(-50%);
        color: #D4A373;
        font-size: 1.3rem;
        pointer-events: none;
    }
    .premium-search-input {
        width: 100%;
        border: none !important;
        background: transparent !important;
        padding: 1.2rem 8rem 1.2rem 4rem; /* Right padding to prevent text under button */
        font-size: 1.15rem;
        font-family: 'Outfit', sans-serif;
        color: var(--dark-color);
        box-shadow: none !important;
    }
    .premium-search-input:focus {
        outline: none !important;
        box-shadow: none !important;
        border: none !important;
        background: transparent !important;
    }
    .premium-search-input::placeholder {
        color: #a0a5aa;
        font-weight: 300;
    }
    .search-btn-box button {
        background-color: #D4A373 !important;
        border-color: #D4A373 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 15px rgba(212,163,115,0.3) !important;
        transition: all 0.3s ease;
    }
    .search-btn-box button:hover {
        background-color: #c89666 !important;
        border-color: #c89666 !important;
        box-shadow: 0 6px 20px rgba(212,163,115,0.4) !important;
    }

    /* Category Titles */
    .category-title {
        font-family: var(--font-heading);
        color: var(--dark-color);
        margin-bottom: 1.5rem;
        font-size: 1.8rem;
        display: flex;
        align-items: center;
        border-bottom: 1px solid rgba(212,163,115,0.2);
        padding-bottom: 0.8rem;
    }
    .category-title i {
        color: var(--primary-color);
        margin-right: 1rem;
        font-size: 1.5rem;
        background: rgba(212,163,115,0.1);
        width: 45px; height: 45px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 50%;
    }

    /* Luxury Accordion - Screenshot Match */
    .custom-accordion .accordion-item {
        background: #ffffff;
        border: 1px solid rgba(212,163,115,0.3) !important;
        margin-bottom: 1.2rem !important;
        border-radius: 12px !important;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03) !important;
        transition: all 0.3s ease;
    }
    .custom-accordion .accordion-item:hover {
        box-shadow: 0 8px 25px rgba(212,163,115,0.12) !important;
    }
    .custom-accordion .accordion-button {
        font-family: 'Outfit', sans-serif;
        font-size: 1.15rem;
        font-weight: 500;
        padding: 1.25rem 1.5rem;
        background: #ffffff;
        color: var(--dark-color);
        box-shadow: none !important;
        transition: all 0.3s ease;
    }
    .custom-accordion .accordion-button:not(.collapsed) {
        color: #ffffff;
        background-color: var(--primary-color);
        font-weight: 600;
        box-shadow: none !important;
    }
    .custom-accordion .accordion-body {
        font-family: 'Outfit', sans-serif;
        font-size: 1.05rem;
        color: #444;
        background: #ffffff;
        padding: 1.5rem;
        line-height: 1.8;
    }
    
    /* Default chevron icon (Caramel colored) */
    .custom-accordion .accordion-button::after {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23D4A373'%3E%3Cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
        transition: transform 0.3s ease;
    }
    /* Open chevron icon (White colored) */
    .custom-accordion .accordion-button:not(.collapsed)::after {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ffffff'%3E%3Cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
        transform: rotate(-180deg);
    }

    /* Luxury CTA Section */
    .cta-box {
        background: #ffffff;
        border: 1px solid rgba(212,163,115,0.15);
        border-radius: 24px;
        padding: 5rem 3rem;
        box-shadow: 0 20px 50px rgba(0,0,0,0.04);
        position: relative;
        overflow: hidden;
        transition: all 0.4s ease;
    }
    .cta-box:hover {
        transform: translateY(-4px);
        box-shadow: 0 25px 60px rgba(212,163,115,0.08);
    }
    .cta-box:active {
        transform: translateY(0);
        box-shadow: 0 15px 40px rgba(212,163,115,0.05);
    }
    .cta-box::before {
        content: '';
        position: absolute;
        top: 0; left: 0; height: 4px;
        width: 0; /* Initially hidden */
        background: #D4A373;
        transition: width 0.5s ease-in-out;
    }
    .cta-box:hover::before, .cta-box:active::before {
        width: 100%; /* Runs across the top */
    }
    .cta-icon-wrapper {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 70px; height: 70px;
        background: #FAF8F5;
        color: #D4A373;
        font-size: 1.8rem;
        border-radius: 50%;
        box-shadow: 0 10px 25px rgba(212,163,115,0.15);
        transition: all 0.4s ease;
    }
    .cta-box:hover .cta-icon-wrapper {
        transform: scale(1.1) rotate(5deg);
        background: #D4A373;
        color: #ffffff;
    }
    .cta-title {
        font-family: var(--font-heading);
        font-weight: 700;
        font-size: 2.5rem;
        color: var(--dark-color);
        margin-bottom: 1rem;
    }
    .cta-text {
        color: #555;
        font-size: 1.1rem;
        max-width: 500px;
        line-height: 1.7;
    }
    .cta-custom-btn {
        display: inline-block;
        background-color: #D4A373;
        color: #ffffff;
        padding: 1rem 3rem;
        border-radius: 50rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 8px 20px rgba(212,163,115,0.3);
        transition: all 0.3s ease;
        border: 2px solid #D4A373;
    }
    .cta-custom-btn:hover {
        background-color: #ffffff;
        color: #D4A373;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(212,163,115,0.4);
    }
    .cta-custom-btn:active {
        transform: translateY(1px);
        box-shadow: 0 4px 15px rgba(212,163,115,0.2);
    }
</style>

<!-- Live Search JavaScript -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById('faqSearchInput');
        const categoryBlocks = document.querySelectorAll('.faq-category-block');
        const noResults = document.getElementById('noResults');

        if(searchInput) {
            searchInput.addEventListener('input', function(e) {
                const term = e.target.value.toLowerCase().trim();
                let hasVisibleResults = false;

                categoryBlocks.forEach(block => {
                    const items = block.querySelectorAll('.faq-item');
                    let blockHasMatch = false;

                    items.forEach(item => {
                        const question = item.querySelector('.faq-question').textContent.toLowerCase();
                        const answer = item.querySelector('.faq-answer').textContent.toLowerCase();
                        
                        if (question.includes(term) || answer.includes(term)) {
                            item.style.display = 'block';
                            blockHasMatch = true;   
                            hasVisibleResults = true;
                        } else {
                            item.style.display = 'none';
                        }
                    });

                    // Hide the whole category if no questions match inside it
                    if (blockHasMatch) {
                        block.style.display = 'block';
                    } else {
                        block.style.display = 'none';
                    }
                });

                // Show or hide "No Results" message
                if (hasVisibleResults || term === '') {
                    noResults.classList.add('d-none');
                } else {
                    noResults.classList.remove('d-none');
                }
            });
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
