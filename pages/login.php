<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';

redirect_if_logged_in();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($conn, $_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        // Fetch known columns. Checking if profile_photo exists (safely)
        $sql = "SELECT id, name, password, email";
        
        // We added profile_photo earlier, but let's be safe
        $check_photo = $conn->query("SHOW COLUMNS FROM users LIKE 'profile_photo'");
        if ($check_photo && $check_photo->num_rows > 0) {
            $sql .= ", profile_photo";
        }
        
        $sql .= " FROM users WHERE email = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Login success
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['profile_photo'] = $user['profile_photo'] ?? null;

                // Detect role based on hardcoded admin email
                if ($user['email'] === 'admin@moviebook.com') {
                    $_SESSION['role'] = 'admin';
                    header("Location: " . BASE_URL . "admin/dashboard.php");
                } else {
                    $_SESSION['role'] = 'user';
                    header("Location: " . BASE_URL . "index.php");
                }
                exit();
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "No account found with this email.";
        }
        $stmt->close();
    }
}

include_once '../includes/header.php';
?>

<div class="container d-flex align-items-center justify-content-center min-vh-75 py-5">
    <div class="card shadow-lg border-0" style="max-width: 400px; width: 100%;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <i class="fas fa-user-circle text-warning fa-3x mb-3"></i>
                <h2 class="fw-bold">Welcome Back</h2>
                <p class="text-secondary small">Login to access your bookings</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show text-small" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" name="email" placeholder="" required>
                    <label for="email">Email Address</label>
                </div>
                <div class="form-floating mb-3 position-relative">
                    <input type="password" class="form-control" id="password" name="password" placeholder="" required>
                    <label for="password">Password</label>
                    <span class="position-absolute top-50 end-0 translate-middle-y me-3 cursor-pointer text-muted" onclick="togglePassword('password', this)" style="cursor: pointer;">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label small text-secondary" for="remember">Remember me</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold py-2 mb-3">Login</button>
            </form>
            
            <div class="text-center">
                <p class="small text-secondary mb-0">Don't have an account? <a href="register.php" class="text-warning text-decoration-none fw-bold">Sign Up</a></p>
            </div>
        </div>
    </div>
</div>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap');

/* already have DM Sans — replace it everywhere with Outfit */
.auth-card, .auth-input, .auth-label, .auth-subtitle,
.auth-footer-text, .remember-wrap label, .alert-auth, .input-hint {
    font-family: 'Outfit', sans-serif !important;
}

.auth-brand {
    font-family: 'Bebas Neue', sans-serif !important;
    letter-spacing: 4px;
    font-size: 2.2rem;
}

.btn-auth {
    font-family: 'Bebas Neue', sans-serif !important;
    letter-spacing: 3px;
    font-size: 1.15rem;
}

.auth-label {
    font-weight: 600;
    letter-spacing: 1.8px;
    font-size: 0.7rem;
}

.auth-subtitle {
    font-weight: 300;
    letter-spacing: 3px;
    font-size: 0.78rem;
}
</style>
<script>
function togglePassword(inputId, icon) {
    const input = document.getElementById(inputId);
    const i = icon.querySelector('i');
    if (input.type === "password") {
        input.type = "text";
        i.classList.remove('fa-eye');
        i.classList.add('fa-eye-slash');
    } else {
        input.type = "password";
        i.classList.remove('fa-eye-slash');
        i.classList.add('fa-eye');
    }
}
</script>

<?php include_once '../includes/footer.php'; ?>
