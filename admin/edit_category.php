<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
check_login();
is_admin();

include_once '../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: categories.php");
    exit();
}

$id = $_GET['id'];
$error = '';
$success = '';

$stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$category = $stmt->get_result()->fetch_assoc();

if (!$category) {
    echo "Category not found.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($conn, $_POST['name']);
    $price = (float)$_POST['price'];
    $description = isset($_POST['description']) ? sanitize($conn, $_POST['description']) : '';

    if (empty($name) || empty($price)) {
        $error = "Name and Price are required.";
    } else {
        $stmt = $conn->prepare("UPDATE categories SET name=?, price=? WHERE id=?");
        $stmt->bind_param("sdi", $name, $price, $id);
        
        if ($stmt->execute()) {
            $success = "Category updated successfully!";
            // Refresh
            $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $category = $stmt->get_result()->fetch_assoc();
        } else {
            $error = "Error updating category: " . $conn->error;
        }
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card bg-dark border-secondary shadow-lg">
                <div class="card-header bg-black border-secondary d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-warning">Edit Category</h4>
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
                            <input type="text" name="name" class="form-control bg-black text-light border-secondary" value="<?php echo $category['name']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-light">Price (Rs)</label>
                            <input type="number" step="0.01" name="price" class="form-control bg-black text-light border-secondary" value="<?php echo $category['price']; ?>" required>
                        </div>
                        
                        <!-- Description removed -->

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning fw-bold">Update Category</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
