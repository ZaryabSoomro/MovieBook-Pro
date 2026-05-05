<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
check_login();
is_admin();

include_once '../includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($conn, $_POST['name']);
    $price = (float)$_POST['price'];
    $description = isset($_POST['description']) ? sanitize($conn, $_POST['description']) : '';

    if (empty($name) || empty($price)) {
        $error = "Name and Price are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (name, price) VALUES (?, ?)");
        $stmt->bind_param("sd", $name, $price);
        
        if ($stmt->execute()) {
            $success = "Category added successfully!";
        } else {
            $error = "Error adding category: " . $conn->error;
        }
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card bg-dark border-secondary shadow-lg">
                <div class="card-header bg-black border-secondary d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-warning">Add Screen Category</h4>
                    <a href="categories.php" class="btn btn-outline-light btn-sm">Back</a>
                </div>
                <!-- ... error/success messages ... -->
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label text-light">Category Name</label>
                            <input type="text" name="name" class="form-control bg-black text-light border-secondary" placeholder="e.g. IMAX, Gold Class" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-light">Price (₨)</label>
                            <input type="number" step="0.01" name="price" class="form-control bg-black text-light border-secondary" required>
                        </div>
                        
                        <!-- Description removed as column doesn't exist -->

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning fw-bold">Add Category</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
