<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
check_login();
is_admin();

include_once '../includes/header.php';

$error = '';
$success = '';

// Fetch Movies and Categories fo dropdowns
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
        $sql = "INSERT INTO shows (movie_id, category_id, show_date, show_time, total_seats) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iissi", $movie_id, $category_id, $show_date, $show_time, $total_seats);
        
        if ($stmt->execute()) {
            $success = "Showtime added successfully!";
        } else {
            $error = "Error adding show: " . $conn->error;
        }
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card bg-dark border-secondary shadow-lg">
                <div class="card-header bg-black border-secondary d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-warning"><i class="fas fa-calendar-plus me-2"></i>Add New Showtime</h4>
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
                                <option value="">-- Choose a Movie --</option>
                                <?php while($m = $movies->fetch_assoc()): ?>
                                    <option value="<?php echo $m['id']; ?>"><?php echo $m['title']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Screen Category</label>
                            <select name="category_id" class="form-select bg-black text-light border-secondary" required>
                                <option value="">-- Choose Screen --</option>
                                <?php while($c = $categories->fetch_assoc()): ?>
                                    <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?> - Rs<?php echo $c['price']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Show Date</label>
                                <input type="date" name="show_date" class="form-control bg-black text-light border-secondary" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Show Time</label>
                                <input type="time" name="show_time" class="form-control bg-black text-light border-secondary" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Total Seats</label>
                            <input type="number" name="total_seats" class="form-control bg-black text-light border-secondary" value="100" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning fw-bold">Add Show</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


