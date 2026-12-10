<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $new_password = trim($_POST['new_password'] ?? '');

    if (!empty($email) && !empty($mobile) && !empty($new_password)) {
        // Check if admin exists with this email and mobile
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? AND mobile = ? LIMIT 1");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ss", $email, $mobile);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            
            if ($row = mysqli_fetch_assoc($res)) {
                $admin_id = $row['id'];
                // Update password
                $updateStmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
                if ($updateStmt) {
                    mysqli_stmt_bind_param($updateStmt, "si", $new_password, $admin_id);
                    if (mysqli_stmt_execute($updateStmt)) {
                        $message = "Password updated successfully! You can now login.";
                    } else {
                        $error = "Failed to update password. Try again.";
                    }
                    mysqli_stmt_close($updateStmt);
                }
            } else {
                $error = "No admin account found with this Email and Mobile Number.";
            }
            mysqli_stmt_close($stmt);
        }
    } else {
        $error = "All fields are required!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Admin Panel</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .admin-login-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            border: 1px solid rgba(212,163,115,0.2);
        }
        .admin-logo-icon {
            background: linear-gradient(135deg, #8b5a2b, #432820);
            width: 55px;
            height: 55px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin: 0 auto 15px auto;
            box-shadow: 0 8px 20px rgba(67, 40, 32, 0.25);
        }
        .custom-input-group {
            background-color: #fcf9f2;
            border: 1.5px solid rgba(212, 163, 115, 0.4);
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        .custom-input-group:focus-within {
            background-color: #fff;
            border-color: #D4A373;
            box-shadow: 0 0 0 4px rgba(212, 163, 115, 0.15);
        }
        .custom-input-group .input-group-text {
            background: transparent;
            border: none;
            padding-left: 15px;
            padding-right: 5px;
            color: #8c827a;
        }
        .custom-input-group .form-control {
            background: transparent;
            border: none;
            padding: 12px 15px 12px 10px;
            color: #1a1815;
            box-shadow: none !important;
        }

        /* 🛑 બ્રાઉઝરના ઓટોફિલ બેકગ્રાઉન્ડને દૂર કરવા માટે */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 30px #fcf9f2 inset !important;
            -webkit-text-fill-color: #1a1815 !important;
        }

        .btn-admin-login {
            background-color: #432820;
            color: white;
            font-weight: 700;
            padding: 12px;
            border-radius: 12px;
            border: none;
            width: 100%;
            transition: all 0.3s ease;
        }
        .btn-admin-login:hover {
            background-color: #2c1a14;
            box-shadow: 0 5px 15px rgba(67, 40, 32, 0.3);
        }
    </style>
</head>
<body>

    <div class="admin-login-card">
        <div class="text-center mb-4">
            <div class="admin-logo-icon">
                <i class="fa-solid fa-key"></i>
            </div>
            <h2 class="fw-bold mb-1" style="font-family: 'Playfair Display', serif; color: #432820;">Reset Password</h2>
            <p class="text-muted small">Verify your details to update admin password</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2 px-3 rounded-3 small text-center mb-3">
                <i class="fa-solid fa-circle-exclamation me-1"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($message)): ?>
            <div class="alert alert-success py-2 px-3 rounded-3 small text-center mb-3">
                <i class="fa-solid fa-circle-check me-1"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" autocomplete="off">
            <div class="mb-3">
                <label class="form-label fw-semibold small text-muted">Admin Email</label>
                <div class="custom-input-group">
                    <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="Enter admin email" autocomplete="off" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small text-muted">Registered Mobile Number</label>
                <div class="custom-input-group">
                    <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                    <input type="text" name="mobile" class="form-control" placeholder="8401093***" autocomplete="off" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold small text-muted">New Password</label>
                <div class="custom-input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="new_password" class="form-control" placeholder="Enter new password" autocomplete="new-password" required>
                </div>
            </div>

            <button type="submit" class="btn-admin-login mb-3">Update Password ➔</button>
        </form>

        <div class="text-center">
            <a href="login.php" class="text-decoration-none small fw-semibold" style="color: #8b5a2b;">← Back to Login</a>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>