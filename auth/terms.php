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
    <title>Terms of Service - Cafe Premium</title>
    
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
                    <i class="fa-solid fa-mug-hot text-white fs-4"></i>
                </div>
                <h1 class="fw-bold mb-2">Terms of Service</h1>
                <p class="text-muted small">Last updated: August 2026 | Cafe Premium Management System</p>
            </div>

            <div class="mb-4">
                <h3 class="fw-bold fs-4 mb-3"><i class="fa-solid fa-circle-check text-warning me-2 fs-6"></i>1. Acceptance of Terms</h3>
                <p class="text-muted">Welcome to Cafe Premium. By accessing our platform, registering an account, or placing orders for our artisanal beverages and meals, you agree to comply with and be bound by these Terms of Service. Please read them carefully.</p>
            </div>

            <div class="mb-4">
                <h3 class="fw-bold fs-4 mb-3"><i class="fa-solid fa-circle-check text-warning me-2 fs-6"></i>2. User Accounts & Security</h3>
                <p class="text-muted">To enjoy a seamless ordering experience, you may create a customer account. You are entirely responsible for maintaining the confidentiality of your password and account credentials. Cafe Premium will not be liable for any loss arising from unauthorized account usage.</p>
            </div>

            <div class="mb-4">
                <h3 class="fw-bold fs-4 mb-3"><i class="fa-solid fa-circle-check text-warning me-2 fs-6"></i>3. Orders, Payments & Pricing</h3>
                <p class="text-muted">All food and beverage orders placed through our digital menu are subject to availability. Prices are listed in Indian Rupees (₹) and include applicable taxes. We support secure payment methods including online gateways, UPI, and Cash on Delivery / Counter Checkout. Once an order enters the "Preparing" stage, cancellations are managed per our store policy.</p>
            </div>

            <div class="mb-4">
                <h3 class="fw-bold fs-4 mb-3"><i class="fa-solid fa-circle-check text-warning me-2 fs-6"></i>4. Intellectual Property</h3>
                <p class="text-muted">All content on this platform—including menu item designs, logos, typography, backend scripts, and dashboard layouts—is the exclusive property of Cafe Premium and protected by copyright laws.</p>
            </div>

            <div class="text-center mt-5 pt-3 border-top">
                <a href="customer_register.php" class="back-btn"><i class="fa-solid fa-arrow-left me-2"></i> Back to Registration</a>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>