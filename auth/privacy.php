<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base_dir = '../';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - Cafe Premium</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --primary: #D4A373;
            --bg-body: #f5f0e6;
            --text-dark: #1a1815;
        }
        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-dark);
            line-height: 1.7;
        }
        .policy-container {
            max-width: 900px;
            margin: 50px auto;
            background: #ffffff;
            border-radius: 24px;
            padding: 50px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.06);
            border: 1px solid rgba(212,163,115,0.2);
        }
        h1, h3 {
            font-family: 'Playfair Display', serif;
            color: #4e342e;
        }
        .policy-header {
            border-bottom: 2px solid #f0ebe1;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .back-btn {
            background-color: #5c3e35;
            color: white;
            border-radius: 12px;
            padding: 10px 24px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .back-btn:hover {
            background-color: #432820;
            color: white;
        }
    </style>
</head>
<body>

    <div class="container py-4">
        <div class="policy-container">
            <div class="policy-header text-center">
                <div style="background: linear-gradient(135deg, #c49a6c, #8b5a2b); width: 55px; height: 55px; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px auto; box-shadow: 0 8px 20px rgba(139, 90, 43, 0.25);">
                    <i class="fa-solid fa-shield-halved text-white fs-4"></i>
                </div>
                <h1 class="fw-bold mb-2">Privacy Policy</h1>
                <p class="text-muted small">Last updated: August 2026 | Cafe Premium Management System</p>
            </div>

            <div class="mb-4">
                <h3 class="fw-bold fs-4 mb-3"><i class="fa-solid fa-circle-check text-warning me-2 fs-6"></i>1. Information We Collect</h3>
                <p class="text-muted">When you register or interact with Cafe Premium, we collect personal details such as your full name, email address, mobile number, and delivery/table address. We also log order history and preferences to enhance your culinary experience.</p>
            </div>

            <div class="mb-4">
                <h3 class="fw-bold fs-4 mb-3"><i class="fa-solid fa-circle-check text-warning me-2 fs-6"></i>2. How We Use Your Data</h3>
                <p class="text-muted">Your information is strictly used to process your orders, manage your customer dashboard, provide instant status updates via our live tracker, and send important account or receipt notifications.</p>
            </div>

            <div class="mb-4">
                <h3 class="fw-bold fs-4 mb-3"><i class="fa-solid fa-circle-check text-warning me-2 fs-6"></i>3. Payment & Data Security</h3>
                <p class="text-muted">We implement robust database encryption and password hashing (using modern PHP password security protocols) to safeguard your credentials. Payment transactions processed through our system are handled with top-tier security standards.</p>
            </div>

            <div class="mb-4">
                <h3 class="fw-bold fs-4 mb-3"><i class="fa-solid fa-circle-check text-warning me-2 fs-6"></i>4. Cookies & Sessions</h3>
                <p class="text-muted">Our platform uses secure PHP sessions and cookies (such as "Remember Me" features) solely to keep you logged in and remember your preferences. We do not sell or share your personal data with third-party advertisers.</p>
            </div>

            <div class="text-center mt-5 pt-3 border-top">
                <a href="customer_register.php" class="back-btn"><i class="fa-solid fa-arrow-left me-2"></i> Back to Registration</a>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>