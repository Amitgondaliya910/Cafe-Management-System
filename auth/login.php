<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

$error = '';
$email = ''; // કૂકીમાંથી ઈમેઈલ ફેચ કરવાનું અહીંથી કાઢી નાખ્યું છે, જેથી બોક્સ હંમેશા ખાલી રહેશે

// Allowlisted redirect target for seamless post-login flows (e.g. guest Add-to-Cart -> Login -> Customer Menu)
$allowed_redirects = ['customer_menu', 'menu'];
$raw_redirect = $_POST['redirect'] ?? $_GET['redirect'] ?? '';
$redirect = in_array($raw_redirect, $allowed_redirects, true) ? $raw_redirect : '';
$claim_offer = intval($_POST['claim_offer'] ?? $_GET['claim_offer'] ?? 0);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // 🔍 Proper PHP Validation Checks
    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } 
    elseif (strpos($email, ' ') !== false) {
        $error = "Email address cannot contain spaces.";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address format.";
    } 
    else {
        $email = strtolower($email);

        // ⚡ Secure query with Prepared Statement (ડેટાબેઝમાંથી role પણ ફેચ કરો)
        $stmt = mysqli_prepare($conn, "SELECT id, user_id, first_name, password, role, address, city, status FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        
        if (mysqli_stmt_num_rows($stmt) == 1) {
            mysqli_stmt_bind_result($stmt, $db_id, $db_user_id, $db_first_name, $db_password, $db_role, $db_address, $db_city, $db_status);
            mysqli_stmt_fetch($stmt);
            
            // Check if account is active
            if ($db_status !== 'active') {
                $error = "Your account has been deactivated or suspended. Please contact support.";
            } else {
                // Verify password (supports both new hashes and old plain-text like admin123)
                $is_valid_password = false;
                if (password_verify($password, $db_password)) {
                    $is_valid_password = true;
                } elseif ($password === $db_password) {
                    // Legacy plain-text password matched. Upgrade it to a secure hash automatically.
                    $is_valid_password = true;
                    $new_hash = password_hash($password, PASSWORD_DEFAULT);
                    $update_stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
                    mysqli_stmt_bind_param($update_stmt, "si", $new_hash, $db_id);
                    mysqli_stmt_execute($update_stmt);
                    mysqli_stmt_close($update_stmt);
                }

                if ($is_valid_password) {
                    // Successful login
                    // session_regenerate_id(true); // 👈 આ લાઇન હટાવી દીધી છે જેથી અલગ-અલગ રોલના સેશન એકબીજા સાથે ક્લેશ ન થાય

                    // 🔐 Role-Based & Separate Session Keys (દરેક રોલ માટે અલગ સેશન્સ)
                    if ($db_role === 'staff') {
                        $_SESSION['staff_id'] = $db_id;
                        $_SESSION['staff_uid'] = $db_user_id;
                        $_SESSION['staff_name'] = $db_first_name;
                        $_SESSION['staff_role'] = 'staff';
                        $_SESSION['staff_email'] = $email;
                    } elseif ($db_role === 'admin') {
                        $_SESSION['admin_id'] = $db_id;
                        $_SESSION['admin_uid'] = $db_user_id;
                        $_SESSION['admin_name'] = $db_first_name;
                        $_SESSION['admin_role'] = 'admin';
                        $_SESSION['admin_email'] = $email;
                    } else {
                        $_SESSION['user_id'] = $db_id;
                        $_SESSION['user_uid'] = $db_user_id;
                        $_SESSION['first_name'] = $db_first_name;
                        $_SESSION['role'] = 'customer';
                        $_SESSION['user_email'] = $email;
                    }
                    
                    // 🍪 Remember Me Cookie Handling
                    if (isset($_POST['remember'])) {
                        setcookie('cafe_user_email', $email, time() + (86400 * 30), "/");
                    } else {
                        if (isset($_COOKIE['cafe_user_email'])) {
                            setcookie('cafe_user_email', '', time() - 3600, "/");
                        }
                    }

                    // 🚀 Redirect based on Role from Database
                    if ($db_role === 'staff') {
                        header("Location: ../staff/s_dashboard.php");
                    } elseif ($db_role === 'admin') {
                        header("Location: ../admin/dashboard.php");
                    } else {
                        if ($redirect === 'customer_menu') {
                            $target = "../customer/customer_menu.php?from_cart=1";
                            if ($claim_offer > 0) {
                                $target .= "&claim_offer=" . $claim_offer;
                            }
                            header("Location: " . $target);
                        } elseif ($redirect === 'menu') {
                            $target = "../menu.php?from_cart=1";
                            if ($claim_offer > 0) {
                                $target .= "&claim_offer=" . $claim_offer;
                            }
                            header("Location: " . $target);
                        } elseif (empty($db_address) || empty($db_city)) {
                            header("Location: ../customer/profile.php");
                        } else {
                            header("Location: ../customer/dashboard.php");
                        }
                    }
                    exit;
                } else {
                    $error = "Invalid email or password.";
                }
            }
        } else {
            $error = "Invalid email or password.";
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
    <title>Sign In - Cafe Premium</title>
    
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
    /* Professional Custom Error Box Styling */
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
    
    .custom-input-group {
        position: relative;
        margin-bottom: 1.5rem;
    }

    .custom-input-group .form-control {
        padding-left: 48px !important;
        padding-right: 48px !important;
        height: 52px;
        border-radius: 14px;
    }

    .custom-input-group .input-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #888;
        font-size: 1rem;
        pointer-events: none;
        z-index: 5;
        margin-top: 12px;
    }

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

    input:-webkit-autofill,
    input:-webkit-autofill:hover, 
    input:-webkit-autofill:focus {
        -webkit-box-shadow: 0 0 0 30px #ffffff inset !important;
        -webkit-text-fill-color: #1a1815 !important;
    }

    input[type="password"]::-ms-reveal,
    input[type="password"]::-ms-clear {
        display: none;
    }
</style>
</head>
<body class="auth-page">

    <div class="premium-card">
        <div class="text-center">
            <a href="../index.php" class="text-decoration-none d-flex align-items-center justify-content-center gap-3 mb-4">
                <div style="background: linear-gradient(135deg, #c49a6c, #8b5a2b); width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 15px rgba(139, 90, 43, 0.25);">
                    <i class="fa-solid fa-mug-hot" style="color: #ffffff; font-size: 1.3rem;"></i>
                </div>
                <h1 class="mb-0" style="font-family: 'Playfair Display', serif; color: #2c251f; font-weight: 700; font-size: 2rem; letter-spacing: -0.5px;">CafePremium</h1>
            </a>
            
            <h2 class="mb-3" style="font-family: 'Playfair Display', serif; color: #2c251f; font-weight: 700; font-size: 2.2rem;">Welcome Back!</h2>

            <div class="mb-5 pb-2">
                <span class="badge rounded-pill" style="background-color: #f7eadc; color: #a67c52; font-weight: 600; letter-spacing: 1.5px; padding: 10px 24px; font-size: 0.7rem; text-transform: uppercase;">
                    Sign in to your account
                </span>
            </div>
        </div>

        <?php if(!empty($error)): ?>
            <div class="custom-error-box" role="alert">
                <i class="fa-solid fa-circle-exclamation fs-5"></i>
                <div class="flex-grow-1"><?php echo $error; ?></div>
            </div>
        <?php elseif(isset($_GET['registered']) && $_GET['registered'] == 1): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm rounded-4 border-0 mb-4" role="alert" style="background-color: #f0fdf4; color: #15803d;">
                <i class="fa-solid fa-circle-check fs-5 me-3"></i>
                <div class="fw-semibold" style="font-size: 0.95rem;">Registration successful! Please login.</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form action="" method="POST" autocomplete="off">
            <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">
            <input type="hidden" name="claim_offer" value="<?php echo $claim_offer > 0 ? $claim_offer : ''; ?>">
            
            <div class="custom-input-group">
                <label>Email Address <span class="text-danger">*</span></label>
                <input type="email" class="form-control" name="email" placeholder="name@example.com" value="" autocomplete="new-email" required>
                <i class="fa-regular fa-envelope input-icon"></i>
            </div>
            
            <div class="custom-input-group mb-3">
                <label>Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" name="password" id="passwordField" placeholder="Enter your password" autocomplete="new-password" required>
                <i class="fa-solid fa-lock input-icon"></i>
                <button type="button" class="password-toggle-btn" id="togglePasswordBtn" onclick="togglePasswordVisibility()">
                    <i class="fa-regular fa-eye" id="eyeIcon"></i>
                </button>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
                <div class="form-check d-flex align-items-center mb-0">
                    <input class="form-check-input me-2 mt-0" type="checkbox" id="remember" name="remember" required>
                    <label class="form-check-label text-muted" for="remember" style="font-size: 1.05rem; font-weight: 500; cursor: pointer; color: #444 !important;">
                        Remember me <span class="text-danger">*</span>
                    </label>
                </div>
                <a href="forgot-password.php" class="forgot-password" style="font-size: 1.05rem; font-weight: 600; color: #c49a6c;">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-register">Sign In</button>
            
        </form>

        <div class="text-center mt-4 pt-4 border-top" style="border-color: #f0ebe1 !important;">
            <p class="text-muted mb-0" style="font-size: 0.95rem;">Don't have an account? <a href="customer_register.php" class="login-link">Create Account</a></p>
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