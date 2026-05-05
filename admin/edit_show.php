<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
check_login();
is_admin();

include_once '../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: shows.php");
    exit();
}

$id = $_GET['id'];
$error = '';
$success = '';

// Fetch existing show details
$stmt = $conn->prepare("SELECT * FROM shows WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$show_data = $stmt->get_result()->fetch_assoc();

if (!$show_data) {
    echo "Show not found.";
    exit();
}

// Fetch Movies and Categories
$movies = $conn->query("SELECT id, title FROM movies ORDER BY title");
$categories = $conn->query("SELECT id, name, price FROM categories");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $movie_id = (int)$_POST['movie_id'];
    $category_id = (int)$_POST['category_id'];
    $show_date = sanitize($conn, $_POST['show_date']);
    $show_time = sanitize($conn, $_POST['show_time']);
    $total_seats = (int)$_POST['total_seats'];

    if (empty($movie_id) || empty($category_id) || empty($show_date) || empty($show_time)) {
        $error = "All fields are required.";
    } else {
        $sql = "UPDATE shows SET movie_id=?, category_id=?, show_date=?, show_time=?, total_seats=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iissii", $movie_id, $category_id, $show_date, $show_time, $total_seats, $id);
        
        if ($stmt->execute()) {
            $success = "Showtime updated successfully!";
            // Refresh data
            $stmt = $conn->prepare("SELECT * FROM shows WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $show_data = $stmt->get_result()->fetch_assoc();
        } else {
            $error = "Error updating show: " . $conn->error;
        }
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card bg-dark border-secondary shadow-lg">
                <div class="card-header bg-black border-secondary d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-warning"><i class="fas fa-edit me-2"></i>Edit Showtime</h4>
                    <a href="shows.php" class="btn btn-outline-light btn-sm"><i class="fas fa-arrow-left me-2"></i>Back</a>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label text-light">Select Movie</label>
                            <select name="movie_id" class="form-select bg-black text-light border-secondary" required>
                                <?php while($m = $movies->fetch_assoc()): ?>
                                    <option value="<?php echo $m['id']; ?>" <?php echo $show_data['movie_id'] == $m['id'] ? 'selected' : ''; ?>>
                                        <?php echo $m['title']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Screen Category</label>
                            <select name="category_id" class="form-select bg-black text-light border-secondary" required>
                                <?php while($c = $categories->fetch_assoc()): ?>
                                    <option value="<?php echo $c['id']; ?>" <?php echo $show_data['category_id'] == $c['id'] ? 'selected' : ''; ?>>
                                        <?php echo $c['name']; ?> - Rs <?php echo $c['price']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Show Date</label>
                                <input type="date" name="show_date" class="form-control bg-black text-light border-secondary" value="<?php echo $show_data['show_date']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Show Time</label>
                                <input type="time" name="show_time" class="form-control bg-black text-light border-secondary" value="<?php echo $show_data['show_time']; ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Total Seats</label>
                            <input type="number" name="total_seats" class="form-control bg-black text-light border-secondary" value="<?php echo $show_data['total_seats']; ?>" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning fw-bold">Update Show</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
