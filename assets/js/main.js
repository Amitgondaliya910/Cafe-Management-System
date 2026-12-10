/**
 * Sip & Savor Cafe - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Navbar Scroll Effect
    const navbar = document.getElementById('navbar');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // Smooth Scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            
            // Skip if just '#'
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                e.preventDefault();
                
                // Update active class on click immediately
                document.querySelectorAll('.navbar-nav .nav-link').forEach(nav => nav.classList.remove('active'));
                this.classList.add('active');
                
                // Close mobile menu if open
                const navbarToggler = document.querySelector('.navbar-toggler');
                const navbarCollapse = document.querySelector('.navbar-collapse');
                if (navbarCollapse.classList.contains('show')) {
                    navbarToggler.click();
                }
                
                // Offset for fixed navbar
                const offset = 80;
                const elementPosition = targetElement.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - offset;
                
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Initialize Bootstrap tooltips if any exist in the future
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    if (tooltipTriggerList.length > 0) {
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    }
    
    // Testimonial Carousel Auto-Play configuration
    const testimonialCarousel = document.getElementById('testimonialCarousel');
    if (testimonialCarousel) {
        new bootstrap.Carousel(testimonialCarousel, {
            interval: 5000,
            wrap: true,
            touch: true
        });
    }

    // Initialize GLightbox
    if (typeof GLightbox !== 'undefined') {
        const lightbox = GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: true,
            autoplayVideos: true
        });
    }

    // Number Counter Animation
    const counters = document.querySelectorAll('.counter');
    const speed = 200; // The lower the slower

    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;

            // Lower inc to slow and higher to speed up
            const inc = target / speed;

            // Check if target is reached
            if (count < target) {
                // Add inc to count and output in counter
                counter.innerText = Math.ceil(count + inc);
                // Call function every ms
                setTimeout(updateCount, 15);
            } else {
                counter.innerText = target;
            }
        };
        
        updateCount();
    });

    // ==========================================================================
    // Menu Page Filtering Logic
    // ==========================================================================
    const searchInput = document.getElementById('menuSearch');
    if (searchInput) {
        const filterBtns = document.querySelectorAll('.filter-btn');
        const menuItems = document.querySelectorAll('.menu-grid-item');
        const noItemsMessage = document.getElementById('noItemsMessage');

        function filterMenu() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            const activeCategory = document.querySelector('.filter-btn.active').getAttribute('data-filter');
            let visibleCount = 0;

            menuItems.forEach(item => {
                const itemCategory = item.getAttribute('data-category');
                const itemName = item.querySelector('.card-title').innerText.toLowerCase();
                const itemDesc = item.querySelector('.card-text').innerText.toLowerCase();
                
                const categoryMatch = (activeCategory === 'all' || itemCategory === activeCategory);
                const searchMatch = (searchTerm === '' || itemName.includes(searchTerm) || itemDesc.includes(searchTerm));

                if (categoryMatch && searchMatch) {
                    item.style.display = 'block';
                    // Add a small fade-in animation
                    item.style.animation = 'fadeIn 0.5s ease forwards';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                    item.style.animation = 'none';
                }
            });

            if(visibleCount === 0) {
                noItemsMessage.classList.remove('d-none');
            } else {
                noItemsMessage.classList.add('d-none');
            }
        }

        // Category Filter Click Event
        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                filterBtns.forEach(b => b.classList.remove('active', 'btn-dark'));
                filterBtns.forEach(b => b.classList.add('btn-outline-dark'));
                
                this.classList.remove('btn-outline-dark');
                this.classList.add('active', 'btn-dark');
                
                filterMenu();
            });
        });

        // Make 'All Items' visually active initially
        const initialActive = document.querySelector('.filter-btn.active');
        if(initialActive) {
            initialActive.classList.remove('btn-outline-dark');
            initialActive.classList.add('btn-dark');
        }

        searchInput.addEventListener('input', filterMenu);
    }

    // ==========================================================================
    // Dynamic Active Nav Link Highlighting (ScrollSpy & Page URL)
    // ==========================================================================
    const sections = document.querySelectorAll('section[id], header[id]');
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    
    function highlightActiveLink() {
        let scrollY = window.pageYOffset;
        let currentSectionId = '';
        
        // Find which section is currently on screen
        sections.forEach(section => {
            const sectionTop = section.offsetTop - 150; // offset for navbar
            const sectionHeight = section.offsetHeight;
            if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
                currentSectionId = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => link.classList.remove('active'));

        let foundMatch = false;
        
        // Match section by ID
        if (currentSectionId) {
            navLinks.forEach(link => {
                const href = link.getAttribute('href');
                if (href && href.includes('#' + currentSectionId)) {
                    link.classList.add('active');
                    foundMatch = true;
                }
            });
        }

        // Fallback for non-section pages (like menu.php) or top of index.php
        if (!foundMatch) {
            const currentPath = window.location.pathname;
            
            navLinks.forEach(link => {
                const href = link.getAttribute('href');
                if (href && !href.includes('#')) {
                    if (currentPath.endsWith(href.split('/').pop())) {
                        link.classList.add('active');
                        foundMatch = true;
                    }
                }
            });
            
            // Special case for index.php top
            if (!foundMatch && (currentPath.endsWith('/') || currentPath.endsWith('index.php'))) {
                if (scrollY < 150) {
                    navLinks.forEach(link => {
                        if (link.getAttribute('href').includes('#home')) {
                            link.classList.add('active');
                        }
                    });
                }
            }
        }
    }
    
    // Call on scroll and initially on load
    window.addEventListener('scroll', highlightActiveLink);
    highlightActiveLink();
});
