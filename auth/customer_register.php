<?php
//session_start();
require_once '../includes/db.php';

$error = '';
$success = '';

// 🌟 ફોર્મ સબમિટ થયા પછી પણ ડેટા યાદ રાખવા માટેના વેરિયેબલ્સ
$first_name = '';
$last_name = '';
$email = '';
$mobile = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Sanitize and retrieve inputs
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $mobile = trim($_POST['mobile'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // 2. Validate inputs securely with 10-digit mobile check
    if (empty($first_name) || empty($email) || empty($mobile) || empty($password) || empty($confirm_password)) {
        $error = "Please fill all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (!preg_match('/^[0-9]{10}$/', $mobile)) {
        $error = "Mobile number must be exactly 10 digits.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // 3. Use Prepared Statements to prevent SQL Injection
        $check_stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? OR mobile = ?");
        mysqli_stmt_bind_param($check_stmt, "ss", $email, $mobile);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);
        
        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = "Email or Mobile is already registered.";
        } else {
            // 4. Securely insert new user
            $user_id = 'CUS' . strtoupper(substr(uniqid(), -6));
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'customer';

            $insert_stmt = mysqli_prepare($conn, "INSERT INTO users (user_id, first_name, last_name, email, mobile, password, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($insert_stmt, "sssssss", $user_id, $first_name, $last_name, $email, $mobile, $hashed_password, $role);
            
            if (mysqli_stmt_execute($insert_stmt)) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                error_log("Registration Error: " . mysqli_stmt_error($insert_stmt));
                $error = "An error occurred during registration. Please try again later.";
            }
            mysqli_stmt_close($insert_stmt);
        }
        mysqli_stmt_close($check_stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Cafe Premium</title>
    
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
        /* Input Fields Styling for Toggle Button Space */
        .custom-input-group .form-control {
            padding-right: 48px !important;
        }

        /* Password Toggle Eye Icon Button */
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

        /* 🛑 બ્રાઉઝરના ઓટોફિલ બેકગ્રાઉન્ડને દૂર કરવા માટે */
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
        <div class="text-center mb-2">
            <a href="../index.php" class="text-decoration-none d-flex align-items-center justify-content-center gap-3 mb-4">
                <div style="background: linear-gradient(135deg, #c49a6c, #8b5a2b); width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 15px rgba(139, 90, 43, 0.25);">
                    <i class="fa-solid fa-mug-hot" style="color: #ffffff; font-size: 1.3rem;"></i>
                </div>
                <h1 class="mb-0" style="font-family: 'Playfair Display', serif; color: #2c251f; font-weight: 700; font-size: 2.2rem; letter-spacing: -0.5px;">CafePremium</h1>
            </a>
            <span class="badge text-uppercase mb-2 px-3 py-2 rounded-pill" style="background-color: #faebd7; color: #a67c52; letter-spacing: 1.5px; font-weight: 600; font-family: 'Outfit', sans-serif;">Create Customer Account</span>
            <h1 class="auth-heading">Join Us</h1>
            <p class="auth-subheading">Create an account to skip the line, earn rewards, and discover new favorites.</p>
        </div>

        <?php if($error): ?>
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center shadow-sm rounded-4 border-0 mb-4" role="alert" style="background-color: #fdf2f2; color: #dc3545;">
                <i class="fa-solid fa-circle-exclamation fs-5 me-3"></i>
                <div class="fw-semibold" style="font-size: 0.95rem;"><?php echo $error; ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php elseif($success): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm rounded-4 border-0 mb-4" role="alert" style="background-color: #f0fdf4; color: #15803d;">
                <i class="fa-solid fa-circle-check fs-5 me-3"></i>
                <div class="fw-semibold" style="font-size: 0.95rem;"><?php echo $success; ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form action="" method="POST" autocomplete="off">
            <div class="row gx-3">
                <div class="col-sm-6">
                    <div class="custom-input-group">
                        <label>First Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="first_name" placeholder="John" value="<?php echo htmlspecialchars($first_name); ?>" autocomplete="off" required>
                        <i class="fa-regular fa-user input-icon"></i>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="custom-input-group">
                        <label>Last Name <span class="text-muted text-lowercase" style="font-size: 0.9rem; letter-spacing: normal; text-transform: none;">(optional)</span></label>
                        <input type="text" class="form-control" name="last_name" placeholder="Doe" value="<?php echo htmlspecialchars($last_name); ?>" autocomplete="off">
                        <i class="fa-regular fa-user input-icon"></i>
                    </div>
                </div>
            </div>
            
            <div class="custom-input-group">
                <label>Email Address <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="email" placeholder="name@example.com" value="<?php echo htmlspecialchars($email); ?>" autocomplete="off" required>
                <i class="fa-regular fa-envelope input-icon"></i>
            </div>
            
            <div class="custom-input-group">
                <label>Mobile Number <span class="text-danger">*</span></label>
                <input type="tel" class="form-control" name="mobile" placeholder="9429835012" value="<?php echo htmlspecialchars($mobile); ?>" maxlength="10" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" required>
                <i class="fa-solid fa-phone input-icon"></i>
            </div>

            <!-- Password Field with Toggle Eye Icon -->
            <div class="custom-input-group">
                <label>Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" name="password" id="passwordField" placeholder="Create a strong password" autocomplete="new-password" required>
                <i class="fa-solid fa-lock input-icon"></i>
                <button type="button" class="password-toggle-btn" onclick="toggleVisibility('passwordField', 'eyeIcon1')">
                    <i class="fa-regular fa-eye" id="eyeIcon1"></i>
                </button>
            </div>

            <!-- Confirm Password Field with Toggle Eye Icon -->
            <div class="custom-input-group mb-4">
                <label>Confirm Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" name="confirm_password" id="confirmPasswordField" placeholder="Confirm your password" autocomplete="new-password" required>
                <i class="fa-solid fa-check-double input-icon"></i>
                <button type="button" class="password-toggle-btn" onclick="toggleVisibility('confirmPasswordField', 'eyeIcon2')">
                    <i class="fa-regular fa-eye" id="eyeIcon2"></i>
                </button>
            </div>

            <div class="form-check mb-4 mt-2 d-flex align-items-center">
                <input class="form-check-input me-2 mt-0" type="checkbox" id="terms" required style="cursor: pointer; width: 1.1rem; height: 1.1rem; border-color: #d1cbc1;">
                <label class="form-check-label text-muted" for="terms" style="font-size: 0.9rem; font-weight: 500; text-transform: none; letter-spacing: normal; cursor: pointer;">
                    I agree to the <a href="terms.php" class="login-link">Terms of Service</a> and <a href="privacy.php" class="login-link">Privacy Policy <span class="text-danger">*</span></a>
                </label>
            </div>

            <button type="submit" class="btn-register">Create Account</button>
        </form>

        <div class="text-center mt-4 pt-3 border-top" style="border-color: #f0ebe1 !important;">
            <p class="text-muted mb-0" style="font-size: 0.95rem;">Already have an account? <a href="login.php" class="login-link">Sign In</a></p>
        </div>
    </div>

    <!-- Bootstrap JS & Password Toggle Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleVisibility(fieldId, iconId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(iconId);
            
            if (field.type === "password") {
                field.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                field.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>
</body>
</html>