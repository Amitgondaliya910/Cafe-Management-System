<?php
session_start();

require_once '../includes/db.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$first_name = $_SESSION['first_name'] ?? 'Customer';
$base_dir = '../';
$success = '';
$error = '';

// Check if profile is incomplete, if so redirect to profile.php 
$stmt = mysqli_prepare($conn, "SELECT address, city FROM users WHERE id = ?");
$db_address = $db_city = '';
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $db_address, $db_city);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    
    if (empty($db_address) || empty($db_city)) {
        header("Location: profile.php");
        exit;
    }
}

// Generate CSRF token if not set
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Process the form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = "Invalid request token. Please try again.";
    } else {
        if (isset($_POST['action']) && $_POST['action'] === 'skip') {
            header("Location: dashboard.php");
            exit;
        }

        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $mobile = trim($_POST['mobile'] ?? '');
        $gender = $_POST['gender'] ?? '';
        $dob = $_POST['date_of_birth'] ?? '';
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $pincode = trim($_POST['pincode'] ?? '');
        
        $remove_photo = isset($_POST['remove_photo']) && $_POST['remove_photo'] === '1';
        
        // Strict Validation
        $allowed_genders = ['Male', 'Female', 'Other'];
        if (!in_array($gender, $allowed_genders)) {
            $error = "Invalid gender selected.";
        }
        
        if (empty($error) && !preg_match("/^\d{4}-\d{2}-\d{2}$/", $dob)) {
            $error = "Invalid date of birth format.";
        }
        
        if (empty($error) && (strlen($address) < 5)) {
            $error = "Address must be at least 5 characters long.";
        }
        
        if (empty($error) && (!preg_match("/^[a-zA-Z\s]{2,50}$/", $city) || !preg_match("/^[a-zA-Z\s]{2,50}$/", $state))) {
            $error = "City and State must contain only letters and spaces (2-50 characters).";
        }

        if (empty($error) && !preg_match("/^\d{5,6}$/", $pincode)) {
            $error = "Pincode must be 5 or 6 digits.";
        }
        
        // Handle File Upload
        $photo_path = null;
        if (empty($error) && !$remove_photo && isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/profiles/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_tmp = $_FILES['profile_photo']['tmp_name'];
            $file_size = $_FILES['profile_photo']['size'];
            
            // Validate file size (2MB max)
            if ($file_size > 2 * 1024 * 1024) {
                $error = "Profile photo must be 2MB or less.";
            } else {
                // Validate MIME type securely
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime_type = finfo_file($finfo, $file_tmp);
                finfo_close($finfo);
                
                $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif'];
                if (in_array($mime_type, $allowed_mimes)) {
                    // Extract safe extension and generate secure filename
                    $file_ext = '';
                    if ($mime_type === 'image/jpeg') $file_ext = 'jpg';
                    elseif ($mime_type === 'image/png') $file_ext = 'png';
                    elseif ($mime_type === 'image/gif') $file_ext = 'gif';
                    
                    $new_file_name = 'user_' . $user_id . '_' . bin2hex(random_bytes(8)) . '.' . $file_ext;
                    $destination = $upload_dir . $new_file_name;
                    
                    if (move_uploaded_file($file_tmp, $destination)) {
                        $photo_path = 'uploads/profiles/' . $new_file_name;
                    } else {
                        $error = "Failed to upload profile photo. Server error.";
                    }
                } else {
                    $error = "Invalid file type. Only genuine JPG, PNG, and GIF images are allowed.";
                }
            }
        } elseif (empty($error) && isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] !== UPLOAD_ERR_OK && $_FILES['profile_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
            $error = "File upload error occurred (Code: " . $_FILES['profile_photo']['error'] . ").";
        }

        if (empty($error)) {
            // Prepared statement logic
            if ($remove_photo) {
                $sql = "UPDATE users SET first_name=?, last_name=?, email=?, mobile=?, gender=?, date_of_birth=?, address=?, city=?, state=?, pincode=?, profile_photo=NULL WHERE id=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ssssssssssi", $first_name, $last_name, $email, $mobile, $gender, $dob, $address, $city, $state, $pincode, $user_id);
            } elseif ($photo_path) {
                $sql = "UPDATE users SET first_name=?, last_name=?, email=?, mobile=?, gender=?, date_of_birth=?, address=?, city=?, state=?, pincode=?, profile_photo=? WHERE id=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "sssssssssssi", $first_name, $last_name, $email, $mobile, $gender, $dob, $address, $city, $state, $pincode, $photo_path, $user_id);
            } else {
                $sql = "UPDATE users SET first_name=?, last_name=?, email=?, mobile=?, gender=?, date_of_birth=?, address=?, city=?, state=?, pincode=? WHERE id=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ssssssssssi", $first_name, $last_name, $email, $mobile, $gender, $dob, $address, $city, $state, $pincode, $user_id);
            }
            
            if ($stmt && mysqli_stmt_execute($stmt)) {
                $_SESSION['first_name'] = $first_name; // Update session name
                $_SESSION['profile_success'] = "Profile updated successfully!";
                
                $redirect_url = isset($_POST['redirect']) && !empty($_POST['redirect']) ? $_POST['redirect'] : 'view_profile.php';
                header("Location: " . $redirect_url);
                exit;
            } else {
                $error = "Database error. Failed to update profile.";
            }
            if ($stmt) mysqli_stmt_close($stmt);
        }
    }
}

// Fetch current user data to see if anything needs to be pre-filled
$stmt = mysqli_prepare($conn, "SELECT first_name, last_name, email, mobile, gender, date_of_birth, address, city, state, pincode, profile_photo FROM users WHERE id = ?");
$db_first_name = $db_last_name = $db_email = $db_mobile = $db_gender = $db_dob = $db_address = $db_city = $db_state = $db_pincode = $db_photo = '';
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $db_first_name, $db_last_name, $db_email, $db_mobile, $db_gender, $db_dob, $db_address, $db_city, $db_state, $db_pincode, $db_photo);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile - Cafe Premium</title>
    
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

    <link rel="stylesheet" href="customer.css">
</head>
<body>

    <div class="container d-flex justify-content-center">
        <div class="profile-card">
            <div class="profile-card-header">
                <div class="profile-icon-wrapper">
                    <i class="fa-regular fa-id-badge"></i>
                </div>
                <h1 class="profile-title">Update Your Profile</h1>
                <p class="profile-subtitle">Keep your details up to date for a better experience.</p>
            </div>

            <?php if($error): ?>
                <div class="alert alert-danger rounded-3" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data" id="profileForm">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="remove_photo" id="removePhotoInput" value="0">
                
                <!-- Photo Upload -->
                <div class="photo-upload-wrapper position-relative">
                    <div class="photo-preview" id="photoPreview" onclick="openPhotoModal()" title="Click to preview">
                        <?php if($db_photo): ?>
                            <img src="../<?php echo htmlspecialchars($db_photo); ?>" alt="Profile">
                        <?php else: ?>
                            <i class="fa-regular fa-user"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1" style="color: #4a453f;">Profile Photo</h6>
                        <p class="text-muted small mb-2">Upload a picture (JPG, PNG).</p>
                        <div class="d-flex align-items-center gap-2">
                            <div class="upload-btn-wrapper">
                                <button type="button" class="btn btn-sm rounded-pill px-3 fw-medium" style="border: 1px solid #D4A373; color: #D4A373;">Choose File</button>
                                <input type="file" name="profile_photo" id="profile_photo" accept="image/*" onchange="previewImage(this)">
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-medium" onclick="removePhoto()" id="removePhotoBtn" style="<?php echo $db_photo ? '' : 'display: none;'; ?>">Remove</button>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">First Name <span class="text-danger">*</span></label>
                        <input type="text" name="first_name" class="form-control" placeholder="John" value="<?php echo htmlspecialchars($db_first_name ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Last Name <span class="text-muted text-lowercase" style="font-size: 0.9rem; letter-spacing: normal; text-transform: none;">(optional)</span></label>
                        <input type="text" name="last_name" class="form-control" placeholder="Doe" value="<?php echo htmlspecialchars($db_last_name ?? ''); ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" value="<?php echo htmlspecialchars($db_email ?? ''); ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                        <input type="tel" name="mobile" class="form-control" placeholder="+91 9429835012" value="<?php echo htmlspecialchars($db_mobile ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select" required>
                            <option value="">Select Gender</option>
                            <option value="Male" <?php echo ($db_gender === 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo ($db_gender === 'Female') ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo ($db_gender === 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="date_of_birth" class="form-control" value="<?php echo htmlspecialchars($db_dob ?? ''); ?>" required>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label class="form-label">Street Address</label>
                        <input type="text" name="address" class="form-control" placeholder="123 Coffee St, Apt 4B" value="<?php echo htmlspecialchars($db_address ?? ''); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" placeholder="City" value="<?php echo htmlspecialchars($db_city ?? ''); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">State</label>
                        <input type="text" name="state" class="form-control" placeholder="State" value="<?php echo htmlspecialchars($db_state ?? ''); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Pincode</label>
                        <input type="text" name="pincode" class="form-control" placeholder="123456" value="<?php echo htmlspecialchars($db_pincode ?? ''); ?>" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top">
                    <a href="view_profile.php" class="btn btn-outline-secondary px-4 rounded-3 fw-medium d-flex align-items-center">Cancel</a>
                    <button type="submit" name="action" value="save" class="btn btn-cafe px-4">
                        Update Profile <i class="fa-solid fa-check ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Photo Preview Modal -->
    <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="background: transparent;">
                <div class="modal-body text-center p-0 position-relative">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close" style="z-index: 10;"></button>
                    <img src="" id="modalImg" class="img-fluid rounded-4 shadow-lg" style="max-height: 80vh; object-fit: contain;">
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('photoPreview');
                    preview.innerHTML = `<img src="${e.target.result}" alt="Preview" style="width:100%; height:100%; object-fit:cover;">`;
                }
                reader.readAsDataURL(file);
                
                const removeBtn = document.getElementById('removePhotoBtn');
                if (removeBtn) removeBtn.style.display = 'inline-block';
                document.getElementById('removePhotoInput').value = '0';
            }
        }

        function removePhoto() {
            document.getElementById('removePhotoInput').value = '1';
            document.getElementById('photoPreview').innerHTML = '<i class="fa-regular fa-user"></i>';
            document.getElementById('profile_photo').value = '';
            const removeBtn = document.getElementById('removePhotoBtn');
            if (removeBtn) removeBtn.style.display = 'none';
        }

        function openPhotoModal() {
            const previewImg = document.querySelector('#photoPreview img');
            if (previewImg) {
                document.getElementById('modalImg').src = previewImg.src;
                const photoModal = new bootstrap.Modal(document.getElementById('photoModal'));
                photoModal.show();
            }
        }
    </script>
</body>
</html>
