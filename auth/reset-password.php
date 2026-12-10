<?php
// reset-password.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

// ✅ FIX: Validate token from URL, not just session
$rawToken = trim($_GET['token'] ?? '');
$email    = strtolower(trim($_GET['email'] ?? ''));

$tokenValid = false;
$userId     = 0;

if (!empty($rawToken) && !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $hashedToken = hash('sha256', $rawToken);

    // Look up user by email and check token hash + expiry
    $chkStmt = mysqli_prepare($conn, "SELECT id, reset_token, reset_token_expires FROM users WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($chkStmt, "s", $email);
    mysqli_stmt_execute($chkStmt);
    mysqli_stmt_bind_result($chkStmt, $db_id, $db_token, $db_expires);
    if (mysqli_stmt_fetch($chkStmt)) {
        // Token must match AND not be expired
        if (hash_equals($db_token ?? '', $hashedToken) && strtotime($db_expires) > time()) {
            $tokenValid = true;
            $userId     = $db_id;
        }
    }
    mysqli_stmt_close($chkStmt);
}

// If token is invalid or expired, reject
if (!$tokenValid) {
    header("Location: forgot-password.php?expired=1");
    exit();
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    if (empty($password)) {
        $error = "Please enter a new password.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        $new_password = password_hash($password, PASSWORD_DEFAULT);

        // Update password AND clear the reset token so it can't be reused
        $stmt = mysqli_prepare($conn, "UPDATE users SET password = ?, reset_token = NULL, reset_token_expires = NULL WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $new_password, $userId);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            // Clear any leftover session reset data
            unset($_SESSION['reset_email']);
            header("Location: login.php?success=1");
            exit();
        } else {
            $error = "Something went wrong; please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Cafe Premium</title>
    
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
        padding-right: 48px !important;
        height: 52px;
        border-radius: 14px;
    }

    /* Left Icon (Lock) - Absolute Centering */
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

    /* Password Toggle Eye Icon Button - Absolute Centering */
    .password-toggle-btn {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #888;
        cursor: pointer;
        z-index: 10;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 12px;
    }
    .password-toggle-btn:hover {
        color: #c49a6c;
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
            <h2 class="mb-3" style="font-family: 'Playfair Display', serif; color: #2c251f; font-weight: 700; font-size: 2rem;">New Password</h2>

            <!-- Description -->
            <p class="text-muted mb-4" style="font-size: 0.95rem; font-weight: 400; line-height: 1.5;">
                Please enter a secure new password for your account.
            </p>
        </div>

        <?php if(!empty($error)): ?>
            <!-- Professional Custom Error Box -->
            <div class="custom-error-box" role="alert">
                <i class="fa-solid fa-circle-exclamation fs-5"></i>
                <div class="flex-grow-1"><?php echo htmlspecialchars($error); ?></div>
            </div>
        <?php endif; ?>

        <form action="" method="POST" autocomplete="off" novalidate>
            
            <div class="custom-input-group mb-4">
                <label>New Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" name="password" id="passwordField" placeholder="Enter new password" required>
                <i class="fa-solid fa-lock input-icon"></i>
                <button type="button" class="password-toggle-btn" id="togglePasswordBtn" onclick="togglePasswordVisibility()">
                    <i class="fa-regular fa-eye" id="eyeIcon"></i>
                </button>
            </div>

            <button type="submit" class="btn-register">Update Password</button>
            
        </form>

        <div class="text-center mt-4 pt-4 border-top" style="border-color: #f0ebe1 !important;">
            <p class="text-muted mb-0" style="font-size: 0.95rem;">Remembered your password? <a href="login.php" class="login-link">Sign In</a></p>
        </div>
    </div>

    <!-- Bootstrap JS & Password Toggle Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePasswordVisibility() {
            const passwordField = document.getElementById("passwordField");
            const eyeIcon = document.getElementById("eyeIcon");
            
            if (passwordField.type === "password") {
                passwordField.type = "text";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            } else {
                passwordField.type = "password";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            }
        }
    </script>
</body>
</html>