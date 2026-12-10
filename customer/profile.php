<?php
session_start();
require_once '../includes/db.php';

// 🔌 ૧. જો યુઝર લૉગિન ન હોય તો લૉગિન પેજ પર રીડાયરેક્ટ કરવું
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$first_name = $_SESSION['first_name'] ?? 'Customer';
$base_dir = '../';
$success = '';
$error = '';

// 📝 ૨. જો ફોર્મ સબમિટ (Save કે Skip) થાય તો
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'skip') {
        header("Location: dashboard.php");
        exit;
    }

    $gender = $_POST['gender'] ?? null;
    $dob = $_POST['date_of_birth'] ?? null;
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $pincode = trim($_POST['pincode'] ?? '');
    
    $remove_photo = isset($_POST['remove_photo']) && $_POST['remove_photo'] == '1';
    
    // Photo Upload Handling
    $photo_path = null;
    if (!$remove_photo && isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/profiles/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_tmp = $_FILES['profile_photo']['tmp_name'];
        $file_name = $_FILES['profile_photo']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_ext, $allowed_ext)) {
            $new_file_name = 'user_' . $user_id . '_' . time() . '.' . $file_ext;
            $destination = $upload_dir . $new_file_name;
            
            if (move_uploaded_file($file_tmp, $destination)) {
                // DB માં સ્ટોર થતો પાથ
                $photo_path = 'uploads/profiles/' . $new_file_name;
            } else {
                $error = "Failed to upload profile photo.";
            }
        } else {
            $error = "Invalid file type. Only JPG, JPEG, PNG, WEBP and GIF are allowed.";
        }
    }

    if (empty($error)) {
        if (empty($address) || empty($city) || empty($state) || empty($pincode) || empty($gender) || empty($dob)) {
            $error = "Please fill all the required fields.";
        } else {
            if ($remove_photo) {
                $stmt = mysqli_prepare($conn, "UPDATE users SET gender=?, date_of_birth=?, address=?, city=?, state=?, pincode=?, profile_photo=NULL WHERE id=?");
                mysqli_stmt_bind_param($stmt, "ssssssi", $gender, $dob, $address, $city, $state, $pincode, $user_id);
            } elseif ($photo_path) {
                $stmt = mysqli_prepare($conn, "UPDATE users SET gender=?, date_of_birth=?, address=?, city=?, state=?, pincode=?, profile_photo=? WHERE id=?");
                mysqli_stmt_bind_param($stmt, "sssssssi", $gender, $dob, $address, $city, $state, $pincode, $photo_path, $user_id);
            } else {
                $stmt = mysqli_prepare($conn, "UPDATE users SET gender=?, date_of_birth=?, address=?, city=?, state=?, pincode=? WHERE id=?");
                mysqli_stmt_bind_param($stmt, "ssssssi", $gender, $dob, $address, $city, $state, $pincode, $user_id);
            }
            
            if ($stmt && mysqli_stmt_execute($stmt)) {
                $_SESSION['profile_success'] = "Profile updated successfully!";
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Failed to update profile. Please try again.";
            }
            if ($stmt) mysqli_stmt_close($stmt);
        }
    }
}

// 🎯 ૩. ડેટાબેઝમાંથી યુઝરનો જૂનો ડેટા ફેચ કરો
$db_gender = $db_dob = $db_address = $db_city = $db_state = $db_pincode = $db_photo = '';
$stmt = mysqli_prepare($conn, "SELECT gender, date_of_birth, address, city, state, pincode, profile_photo FROM users WHERE id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $db_gender, $db_dob, $db_address, $db_city, $db_state, $db_pincode, $db_photo);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
}

// 🔌 ડેટાબેઝમાંથી profile_photo સાથે વિગતો લાવો
$db_photo = '';
$stmtUser = mysqli_prepare($conn, "SELECT first_name, last_name, profile_photo FROM users WHERE id = ?");
if ($stmtUser) {
    mysqli_stmt_bind_param($stmtUser, "i", $user_id);
    mysqli_stmt_execute($stmtUser);
    mysqli_stmt_bind_result($stmtUser, $db_fname, $db_lname, $db_photo);
    mysqli_stmt_fetch($stmtUser);
    mysqli_stmt_close($stmtUser);
}

// 🔍 ઈમેજ પાથ (customer/ ફોલ્ડરની બહાર જઈને uploads/ માં જવા માટે ../ લગાડવું પડે)
$display_photo_url = '';
if (!empty($db_photo)) {
    if (file_exists('../' . $db_photo)) {
        $display_photo_url = '../' . $db_photo;
    } elseif (file_exists($db_photo)) {
        $display_photo_url = $db_photo;
    }
}

$is_profile_completed = !empty($db_address) && !empty($db_city);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Profile - Cafe Premium</title>
    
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
    <link rel="stylesheet" href="customer.css?v=1.3">

    <style>
        .upload-btn-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
        }
        .upload-btn-wrapper input[type=file] {
            font-size: 100px;
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            cursor: pointer;
            height: 100%;
            width: 100%;
        }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center my-5">
        <div class="profile-card">
            <div class="profile-card-header">
                <div class="profile-icon-wrapper">
                    <i class="fa-regular fa-id-badge"></i>
                </div>
                <h1 class="profile-title">Complete Your Profile</h1>
                <p class="profile-subtitle">Just a few more details to help us deliver your favorite orders perfectly.</p>
            </div>

            <?php if($error): ?>
                <div class="alert alert-danger rounded-3" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="alert alert-success rounded-3" role="alert">
                    <i class="fa-solid fa-check-circle me-2"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data" id="profileForm">
                <input type="hidden" name="remove_photo" id="removePhotoInput" value="0">
                
                <!-- Photo Upload -->
                <div class="photo-upload-wrapper position-relative">
                    <div class="photo-preview" id="photoPreview" onclick="openPhotoModal()" title="Click to preview">
                        <?php if (!empty($display_photo_url)): ?>
                            <img src="<?php echo htmlspecialchars($display_photo_url); ?>" alt="Profile Photo" style="width:100%; height:100%; object-fit:cover;">
                        <?php else: ?>
                            <i class="fa-regular fa-user"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1" style="color: #4a453f;">Profile Photo</h6>
                        <p class="text-muted small mb-2">Upload a picture (JPG, PNG, WEBP).</p>
                        <div class="d-flex align-items-center gap-2">
                            <div class="upload-btn-wrapper">
                                <button type="button" class="btn btn-sm rounded-pill px-3 fw-medium" style="border: 1px solid #D4A373; color: #D4A373; background: #fff;">Choose File</button>
                                <input type="file" name="profile_photo" id="profile_photo" accept="image/*" onchange="previewImage(this)">
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-medium" onclick="removePhoto()" id="removePhotoBtn" style="<?php echo empty($display_photo_url) ? 'display: none;' : ''; ?>">Remove</button>
                        </div>
                    </div>
                </div>

                <!-- Gender & DOB -->
                <div class="row g-3 mb-4">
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
                        <input type="date" name="date_of_birth" class="form-control" value="<?php echo htmlspecialchars($db_dob); ?>" required>
                    </div>
                </div>

                <!-- Address Fields -->
                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label class="form-label">Street Address</label>
                        <input type="text" name="address" class="form-control" placeholder="123 Coffee St, Apt 4B" value="<?php echo htmlspecialchars($db_address); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" placeholder="City" value="<?php echo htmlspecialchars($db_city); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">State</label>
                        <input type="text" name="state" class="form-control" placeholder="State" value="<?php echo htmlspecialchars($db_state); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Pincode</label>
                        <input type="text" name="pincode" class="form-control" placeholder="123456" value="<?php echo htmlspecialchars($db_pincode); ?>" required>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top">
    <?php if ($is_profile_completed): ?>
        <!-- જો પ્રોફાઇલ પહેલેથી બનેલી હોય તો Cancel બટન -->
        <a href="dashboard.php" class="btn btn-outline-secondary rounded-pill px-4 fw-medium">
            <i class="fa-solid fa-arrow-left me-2"></i> Cancel
        </a>
    <?php else: ?>
        <!-- જો નવી જ પ્રોફાઇલ હોય તો જ Skip બટન દેખાય -->
        <button type="submit" name="action" value="skip" class="btn btn-skip" formnovalidate>
            Skip for now
        </button>
    <?php endif; ?>

    <button type="submit" name="action" value="save" class="btn btn-cafe">
        Save Profile <i class="fa-solid fa-check ms-2"></i>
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