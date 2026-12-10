<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

$error   = '';
$success = '';
$email   = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');

    // 🔍 Validation Checks
    if (empty($email)) {
        $error = "Please enter your email address.";
    } elseif (strpos($email, ' ') !== false) {
        $error = "Email address cannot contain spaces.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address format.";
    } else {
        $email = strtolower($email);

        // Check if email exists and account is active
        $stmt = mysqli_prepare($conn, "SELECT id, status FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) == 1) {
            mysqli_stmt_bind_result($stmt, $db_id, $db_status);
            mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);

            if ($db_status !== 'active') {
                $error = "Your account has been deactivated or suspended. Please contact support.";
            } else {
                // ✅ FIX: Generate a secure random token (not session-only)
                $rawToken    = bin2hex(random_bytes(32));           // 64-char hex token
                $hashedToken = hash('sha256', $rawToken);           // Store only the hash in DB
                $expiresAt   = date('Y-m-d H:i:s', time() + 3600); // 1-hour expiry

                // Save hashed token + expiry in DB
                $tokenStmt = mysqli_prepare($conn, "UPDATE users SET reset_token = ?, reset_token_expires = ? WHERE id = ?");
                mysqli_stmt_bind_param($tokenStmt, "ssi", $hashedToken, $expiresAt, $db_id);
                mysqli_stmt_execute($tokenStmt);
                mysqli_stmt_close($tokenStmt);

                // Build reset link — pass the raw token + email via URL
                // ⚠️ DEV MODE: redirect directly. PRODUCTION: send link via email instead.
                $resetLink = "reset-password.php?token=" . urlencode($rawToken) . "&email=" . urlencode($email);
                header("Location: " . $resetLink);
                exit;
            }
        } else {
            mysqli_stmt_close($stmt);
            $error = "No account found with this email address.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Cafe Premium</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
    /* Professional Custom Error Box Styling (Matched with login.php) */
    .custom-error-box {
        background-color: #fdf2f2;
        border: 1px solid #f8d7da;
        color: #dc3545;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 0.95rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.08);
        margin-bottom: 1.5rem;
    }
    
    /* Custom Input Group Layout */
    .custom-input-group {
        position: relative;
        margin-bottom: 1.5rem;
    }

    /* Input Fields Styling */
    .custom-input-group .form-control {
        padding-left: 48px !important;
        padding-right: 18px !important;
        height: 52px;
        border-radius: 14px;
    }

    /* Left Icon (Envelope) - Absolute Centering */
    .custom-input-group .input-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #888;
        font-size: 1rem;
        pointer-events: none;
        z-index: 5;
        margin-top: 12px; /* લેબલની જગ્યા સંભાળવા માટે */
    }

    /* Back to Login Link Styling */
    .back-to-login {
        font-size: 1.05rem;
        font-weight: 600;
        color: #c49a6c;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .back-to-login:hover {
        color: #8b5a2b;
        text-decoration: underline;
    }
    </style>
</head>
<body class="auth-page">

    <div class="premium-card">
        <div class="text-center">
            <!-- Brand Logo & Name -->
            <a href="../index.php" class="text-decoration-none d-flex align-items-center justify-content-center gap-3 mb-4">
                <div style="background: linear-gradient(135deg, #c49a6c, #8b5a2b); width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 15px rgba(139, 90, 43, 0.25);">
                    <i class="fa-solid fa-mug-hot" style="color: #ffffff; font-size: 1.3rem;"></i>
                </div>
                <h1 class="mb-0" style="font-family: 'Playfair Display', serif; color: #2c251f; font-weight: 700; font-size: 2rem; letter-spacing: -0.5px;">CafePremium</h1>
            </a>
            
            <!-- Main Heading -->
            <h2 class="mb-3" style="font-family: 'Playfair Display', serif; color: #2c251f; font-weight: 700; font-size: 2rem;">Forgot Password?</h2>

            <!-- Description -->
            <p class="text-muted mb-4" style="font-size: 0.95rem; font-weight: 400; line-height: 1.5;">
                Don't worry! Enter your registered email address below and we'll help you reset your password.
            </p>
        </div>

        <?php if(!empty($error)): ?>
            <!-- Professional Custom Error Box -->
            <div class="custom-error-box" role="alert">
                <i class="fa-solid fa-circle-exclamation fs-5"></i>
                <div class="flex-grow-1"><?php echo htmlspecialchars($error); ?></div>
            </div>
        <?php elseif(isset($_GET['expired'])): ?>
            <div class="custom-error-box" role="alert">
                <i class="fa-solid fa-clock-rotate-left fs-5"></i>
                <div class="flex-grow-1">Your password reset link has <strong>expired or is invalid</strong>. Please request a new one.</div>
            </div>
        <?php endif; ?>


        <form action="" method="POST" autocomplete="off" novalidate>
            
            <div class="custom-input-group">
                <label>Email Address <span class="text-danger">*</span></label>
                <input type="email" class="form-control" name="email" placeholder="name@example.com" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                <i class="fa-regular fa-envelope input-icon"></i>
            </div>

            <button type="submit" class="btn-register mb-3">Send Reset Link</button>
            
        </form>

        <!-- Back to Login Row -->
        <div class="text-center mt-3">
            <a href="login.php" class="back-to-login">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Sign In
            </a>
        </div>

        <div class="text-center mt-4 pt-4 border-top" style="border-color: #f0ebe1 !important;">
            <p class="text-muted mb-0" style="font-size: 0.95rem;">Don't have an account? <a href="customer_register.php" class="login-link">Create Account</a></p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>