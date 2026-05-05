<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';

redirect_if_logged_in();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($conn, $_POST['name']);
    $email = sanitize($conn, $_POST['email']);
    $password = $_POST['password'];
    $dob = sanitize($conn, $_POST['dob']);

    // Basic validation
    if (empty($name) || empty($email) || empty($password) || empty($dob)) {
        $error = "All fields are required.";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, dob) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $hashed_password, $dob);

            if ($stmt->execute()) {
                $success = "Registration successful! You can now <a href='login.php'>login</a>.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
        $stmt->close();
    }
}

include_once '../includes/header.php';
?>

<div class="container d-flex align-items-center justify-content-center min-vh-75 py-5">
    <div class="card shadow-lg border-0" style="max-width: 500px; width: 100%;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <i class="fas fa-user-plus text-warning fa-3x mb-3"></i>
                <h2 class="fw-bold">Create Account</h2>
                <p class="text-secondary small">Join MovieBook Pro today</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show text-small" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show text-small" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="name" name="name" placeholder="" required>
                    <label for="name">Full Name</label>
                </div>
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
                <div class="form-floating mb-3">
                    <input type="date" class="form-control" id="dob" name="dob" required>
                    <label for="dob">Date of Birth</label>
                    <div class="form-text text-muted ms-2"><i class="fas fa-info-circle me-1"></i>Required for age-based discounts.</div>
                </div>
                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold py-2 mb-3">Register</button>
            </form>
            
            <div class="text-center">
                <p class="small text-secondary mb-0">Already have an account? <a href="login.php" class="text-warning text-decoration-none fw-bold">Login</a></p>
            </div>
        </div>
    </div>
</div>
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
