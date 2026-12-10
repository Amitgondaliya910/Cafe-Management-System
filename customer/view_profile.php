<?php
session_start();

require_once '../includes/db.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../auth/login.php");
    exit;
}

$session_user_id = $_SESSION['user_id'];
$base_dir = '../';

// Fetch current user data
$stmt = mysqli_prepare($conn, "SELECT user_id, first_name, last_name, email, mobile, gender, date_of_birth, address, city, state, pincode, profile_photo, status, created_at FROM users WHERE id = ?");
$db_customer_id = $db_first_name = $db_last_name = $db_email = $db_mobile = $db_gender = $db_dob = $db_address = $db_city = $db_state = $db_pincode = $db_photo = $db_status = $db_created_at = '';

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $session_user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $db_customer_id, $db_first_name, $db_last_name, $db_email, $db_mobile, $db_gender, $db_dob, $db_address, $db_city, $db_state, $db_pincode, $db_photo, $db_status, $db_created_at);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
}

$full_name = trim($db_first_name . ' ' . $db_last_name);
$member_since = $db_created_at ? date('d M Y', strtotime($db_created_at)) : 'N/A';
$dob_formatted = $db_dob ? date('d M Y', strtotime($db_dob)) : 'Not Provided';

// Check for success message
$success_message = '';
if (isset($_SESSION['profile_success'])) {
    $success_message = $_SESSION['profile_success'];
    unset($_SESSION['profile_success']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Cafe Premium</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <link rel="stylesheet" href="customer.css">
</head>
<body>

    <!-- Simple Navbar -->
    <nav class="simple-navbar">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="dashboard.php" class="navbar-brand-custom">
                <div class="brand-icon"><i class="fa-solid fa-mug-hot"></i></div>
                CafePremium
            </a>
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px; font-weight: 500;">
                <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="profile-container">
            
            <!-- Banner Header -->
            <div class="cover-banner">
                <div class="cover-content-wrapper">
                    <div class="avatar-circle">
                        <?php if($db_photo): ?>
                            <img src="../<?php echo htmlspecialchars($db_photo); ?>" alt="Profile Photo" style="cursor: pointer; transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'" onclick="openPhotoModal()">
                        <?php else: ?>
                            <span><?php echo strtoupper(substr($db_first_name, 0, 1)); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <a href="update_profile.php" class="btn-edit-profile" style="position: absolute; bottom: 20px; right: 30px;">
                    <i class="fa-solid fa-pen-to-square"></i> Edit profile
                </a>
            </div>

            <!-- Main Layout -->
            <div class="main-content">
                <div class="detail-card">
                    <!-- Personal Details -->
                    <div class="section-block">
                        <div class="card-header-title">
                            <i class="fa-regular fa-user"></i> Personal Details
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">First Name</div>
                            <div class="detail-value"><?php echo htmlspecialchars($db_first_name); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Last Name</div>
                            <div class="detail-value"><?php echo htmlspecialchars($db_last_name ?: '-'); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Gender</div>
                            <div class="detail-value"><?php echo htmlspecialchars($db_gender ?: 'Not Provided'); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Date of Birth</div>
                            <div class="detail-value"><?php echo htmlspecialchars($dob_formatted); ?></div>
                        </div>
                    </div>

                    <!-- Contact Details -->
                    <div class="section-block">
                        <div class="card-header-title">
                            <i class="fa-solid fa-phone"></i> Contact Details
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Email Address</div>
                            <div class="detail-value text-break"><?php echo htmlspecialchars($db_email); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Mobile Number</div>
                            <div class="detail-value"><?php echo htmlspecialchars($db_mobile ?: 'Not Provided'); ?></div>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="section-block">
                        <div class="card-header-title">
                            <i class="fa-solid fa-location-dot"></i> Address
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Street Address</div>
                            <div class="detail-value"><?php echo htmlspecialchars($db_address ?: 'Not Provided'); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">City</div>
                            <div class="detail-value"><?php echo htmlspecialchars($db_city ?: '-'); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">State</div>
                            <div class="detail-value"><?php echo htmlspecialchars($db_state ?: '-'); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Pincode</div>
                            <div class="detail-value"><?php echo htmlspecialchars($db_pincode ?: '-'); ?></div>
                        </div>
                    </div>

                    <!-- Account Settings -->
                    <div class="section-block">
                        <div class="card-header-title">
                            <i class="fa-solid fa-shield-halved"></i> Account Settings
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Customer ID</div>
                            <div class="detail-value text-uppercase fw-bold"><?php echo htmlspecialchars($db_customer_id); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Member Since</div>
                            <div class="detail-value"><?php echo htmlspecialchars($member_since); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Status</div>
                            <div class="detail-value">
                                <span class="badge-status">
                                    <i class="fa-solid fa-circle" style="font-size: 0.5rem;"></i> <?php echo ucfirst(htmlspecialchars($db_status ?: 'Active')); ?>
                                </span>
                            </div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Email Verified</div>
                            <div class="detail-value">
                                <span class="badge-verified">
                                    <i class="fa-solid fa-circle-check"></i> Verified
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- Photo View Modal -->
    <div class="modal fade" id="photoViewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: transparent; border: none; box-shadow: none;">
                <div class="modal-header border-0 p-0" style="position: absolute; right: -15px; top: -15px; z-index: 1050;">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="background-color: rgba(0,0,0,0.6); border-radius: 50%; opacity: 1; padding: 12px;"></button>
                </div>
                <div class="modal-body text-center p-0">
                    <img id="fullSizePhoto" src="" alt="Full Profile Photo" style="max-width: 100%; max-height: 85vh; border-radius: 50%; border: 6px solid white; box-shadow: 0 15px 40px rgba(0,0,0,0.4); aspect-ratio: 1/1; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        function openPhotoModal() {
            const imgSrc = document.querySelector('.avatar-circle img').src;
            document.getElementById('fullSizePhoto').src = imgSrc;
            const photoModal = new bootstrap.Modal(document.getElementById('photoViewModal'));
            photoModal.show();
        }

        <?php if($success_message): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                customClass: {
                    popup: 'colored-toast'
                },
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: 'success',
                title: '<?php echo addslashes($success_message); ?>',
                background: '#ffffff',
                color: '#2D2A26',
                iconColor: '#D4A373'
            });
        });
        <?php endif; ?>
    </script>
</body>
</html>
