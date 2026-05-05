<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
check_login();

include_once '../includes/header.php';

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Fetch user details
// Safely check for profile_photo column
$check_photo = $conn->query("SHOW COLUMNS FROM users LIKE 'profile_photo'");
$photo_exists = ($check_photo && $check_photo->num_rows > 0);

$sql = "SELECT id, name, email, created_at" . ($photo_exists ? ", profile_photo" : "") . " FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($conn, $_POST['name']);
    $email = sanitize($conn, $_POST['email']);
    $profile_photo = $user['profile_photo']; // Keep existing by default
    
    // Handle profile photo upload
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['profile_photo']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            if ($_FILES['profile_photo']['size'] <= 5000000) { // 5MB max
                // Create secure filename
                $new_filename = 'user_' . $user_id . '_' . time() . '.' . $ext;
                $upload_path = '../uploads/profiles/' . $new_filename;
                
                if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $upload_path)) {
                    // Delete old photo if exists
                    if (!empty($user['profile_photo']) && file_exists('../' . $user['profile_photo'])) {
                        unlink('../' . $user['profile_photo']);
                    }
                    $profile_photo = 'uploads/profiles/' . $new_filename;
                } else {
                    $error = "Failed to upload photo.";
                }
            } else {
                $error = "Photo must be less than 5MB.";
            }
        } else {
            $error = "Only JPG, JPEG, PNG, and WEBP images allowed.";
        }
    }
    
    // Check if email is already taken by another user
    if (empty($error)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $email, $user_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = "Email already in use by another account.";
        } else {
            // Update profile including photo
            $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, profile_photo = ? WHERE id = ?");
            $stmt->bind_param("sssi", $name, $email, $profile_photo, $user_id);
            
            if ($stmt->execute()) {
                $success = "Profile updated successfully!";
                $_SESSION['user_name'] = $name; // Update session
                // Refresh user data
                $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $user = $stmt->get_result()->fetch_assoc();
            } else {
                $error = "Failed to update profile.";
            }
        }
    }
}

// Calculate total bookings and spent
$stmt = $conn->prepare("SELECT COUNT(*) as total_bookings, SUM(final_amount) as total_spent FROM bookings WHERE user_id = ? AND payment_status = 'success'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
?>

<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div class="bg-black border-end border-secondary" id="sidebar-wrapper" style="width: 250px; min-height: 100vh;">
        <div class="sidebar-heading text-center py-4 primary-text fs-4 fw-bold text-uppercase border-bottom border-secondary">
            <i class="fas fa-user-circle me-2"></i>My Account
        </div>
        <div class="list-group list-group-flush my-3">
            <a href="dashboard.php" class="list-group-item list-group-item-action bg-transparent border-0 fw-bold">
                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
            </a>
            <a href="profile.php" class="list-group-item list-group-item-action bg-transparent text-warning border-0 fw-bold">
                <i class="fas fa-user me-2"></i>Profile
            </a>
            <a href="logout.php" class="list-group-item list-group-item-action bg-transparent text-danger border-0 fw-bold mt-5">
                <i class="fas fa-power-off me-2"></i>Logout
            </a>
        </div>
    </div>
    <!-- /#sidebar-wrapper -->

    <!-- Page Content -->
    <div id="page-content-wrapper" class="w-100">
        <div class="container-fluid px-4 py-5">
            <h2 class="fs-2 mb-4"><i class="fas fa-user me-3 text-warning"></i>My Profile</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <div class="row">
                <!-- Profile Info Card -->
                <div class="col-lg-4 mb-4">
                    <div class="card bg-dark border-secondary shadow-sm">
                        <div class="card-body text-center p-5">
                            <div class="mb-4">
                                <?php if (!empty($user['profile_photo']) && file_exists('../' . $user['profile_photo'])): ?>
                                    <img src="<?php echo BASE_URL . $user['profile_photo']; ?>" alt="Profile Photo" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #ffc107;">
                                <?php else: ?>
                                    <div class="rounded-circle bg-warning d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
                                        <i class="fas fa-user fa-4x text-dark"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <h4 class="mb-2"><?php echo htmlspecialchars($user['name']); ?></h4>
                            <p class="text-muted mb-3"><?php echo htmlspecialchars($user['email']); ?></p>
                            <span class="badge bg-<?php echo (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') ? 'danger' : 'primary'; ?> rounded-pill px-3 py-2">
                                <i class="fas fa-<?php echo (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') ? 'shield-alt' : 'user'; ?> me-1"></i>
                                <?php echo isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : 'User'; ?>
                            </span>
                            <hr class="my-4 border-secondary">
                            <div class="text-start">
                                <p class="mb-2"><i class="fas fa-calendar-alt text-warning me-2"></i><strong>Member Since:</strong></p>
                                <p class="text-muted"><?php echo date('F Y', strtotime($user['created_at'])); ?></p>
                                <p class="mb-2 mt-3"><i class="fas fa-ticket-alt text-warning me-2"></i><strong>Total Bookings:</strong></p>
                                <p class="text-muted"><?php echo $stats['total_bookings'] ?? 0; ?> tickets</p>
                                <p class="mb-2 mt-3"><i class="fas fa-wallet text-warning me-2"></i><strong>Total Spent:</strong></p>
                                <p class="text-muted">₨ <?php echo number_format($stats['total_spent'] ?? 0, 2); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Edit Profile Form -->
                <div class="col-lg-8 mb-4">
                    <div class="card bg-dark border-secondary shadow-sm">
                        <div class="card-header bg-black border-secondary">
                            <h5 class="mb-0"><i class="fas fa-edit me-2 text-warning"></i>Edit Profile</h5>
                        </div>
                        <div class="card-body p-4">
                            <form method="POST" action="" enctype="multipart/form-data">
                                <div class="mb-4">
                                    <label class="form-label text-light"><i class="fas fa-camera me-2"></i>Profile Photo</label>
                                    <input type="file" name="profile_photo" class="form-control" accept="image/*" onchange="previewProfilePhoto(event)">
                                    <div class="form-text text-muted">Upload JPG, JPEG, PNG or WEBP (Max 5MB)</div>
                                    <div id="photoPreview" class="mt-3" style="display: none;">
                                        <img id="previewImg" src="" alt="Preview" class="rounded" style="max-width: 200px; max-height: 200px;">
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label text-light"><i class="fas fa-user me-2"></i>Full Name</label>
                                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label text-light"><i class="fas fa-envelope me-2"></i>Email Address</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                </div>
                                

                                
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-warning btn-lg fw-bold">
                                        <i class="fas fa-save me-2"></i>Save Changes
                                    </button>
                                    <a href="dashboard.php" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Change Password Section -->
                    <div class="card bg-dark border-secondary shadow-sm mt-4">
                        <div class="card-header bg-black border-secondary">
                            <h5 class="mb-0"><i class="fas fa-lock me-2 text-warning"></i>Security</h5>
                        </div>
                        <div class="card-body p-4">
                            <p class="text-muted mb-3">Want to change your password?</p>
                            <button class="btn btn-outline-warning" onclick="alert('Password change feature coming soon! Please contact support if you need to reset your password.')">
                                <i class="fas fa-key me-2"></i>Change Password
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewProfilePhoto(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('photoPreview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}
</script>

<?php include_once '../includes/footer.php'; ?>
