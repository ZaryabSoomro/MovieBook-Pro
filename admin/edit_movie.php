<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
check_login();
is_admin();

include_once '../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: movies.php");
    exit();
}

$id = $_GET['id'];
$error = '';
$success = '';

// Fetch existing movie details
$stmt = $conn->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$movie = $stmt->get_result()->fetch_assoc();

if (!$movie) {
    echo "Movie not found.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($conn, $_POST['title']);
    $genre = sanitize($conn, $_POST['genre']);
    $duration = (int)$_POST['duration'];
    $language = sanitize($conn, $_POST['language']);
    $badge = sanitize($conn, $_POST['badge'] ?? '');
    $trailer_url = sanitize($conn, $_POST['trailer_url'] ?? '');
    $release_date = sanitize($conn, $_POST['release_date']);
    $description = sanitize($conn, $_POST['description']);
    $poster = $movie['poster']; // Default to existing

    // Handle File Upload
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['poster']['name'];
        $filetype = $_FILES['poster']['type'];
        $filesize = $_FILES['poster']['size'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            if ($filesize < 5000000) { 
                $new_filename = uniqid('poster_', true) . "." . $ext;
                $upload_dir = '../assets/images/uploads/';
                
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
                
                if (move_uploaded_file($_FILES['poster']['tmp_name'], $upload_dir . $new_filename)) {
                    $poster = 'assets/images/uploads/' . $new_filename;
                } else {
                    $error = "Failed to upload image.";
                }
            } else {
                $error = "File is too large.";
            }
        }
    } elseif (!empty($_POST['poster_url'])) {
        $poster = sanitize($conn, $_POST['poster_url']);
    }
    
    // Handle Trailer Video Upload (Optional)
    if (isset($_FILES['trailer_video']) && $_FILES['trailer_video']['error'] === 0) {
        $allowed_video = ['mp4', 'webm', 'ogg', 'avi', 'mov'];
        $video_filename = $_FILES['trailer_video']['name'];
        $video_ext = strtolower(pathinfo($video_filename, PATHINFO_EXTENSION));
        
        if (in_array($video_ext, $allowed_video)) {
            if ($_FILES['trailer_video']['size'] < 100000000) { // 100MB limit
                $new_video_filename = uniqid('trailer_', true) . "." . $video_ext;
                $video_upload_dir = '../uploads/trailers/';
                
                // Ensure directory exists
                if (!is_dir($video_upload_dir)) {
                    mkdir($video_upload_dir, 0777, true);
                }
                
                if (move_uploaded_file($_FILES['trailer_video']['tmp_name'], $video_upload_dir . $new_video_filename)) {
                    // Delete old trailer video if it exists and is a local file
                    if (!empty($movie['trailer_url']) && strpos($movie['trailer_url'], 'uploads/trailers/') !== false) {
                        $old_video_path = '../' . $movie['trailer_url'];
                        if (file_exists($old_video_path)) {
                            unlink($old_video_path);
                        }
                    }
                    $trailer_url = 'uploads/trailers/' . $new_video_filename; // Override URL with local path
                } else {
                    $error = "Failed to upload trailer video.";
                }
            } else {
                $error = "Trailer video is too large. Max 100MB.";
            }
        } else {
            $error = "Invalid video file type. Only MP4, WEBM, OGG, AVI, MOV allowed.";
        }
    }
    // If no video uploaded, trailer_url from form will be used (YouTube URL or existing)

    if (empty($error)) {
        // Update movie including badge and trailer_url fields
        $sql = "UPDATE movies SET title=?, genre=?, duration=?, language=?, badge=?, trailer_url=?, release_date=?, description=?, poster=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssissssssi", $title, $genre, $duration, $language, $badge, $trailer_url, $release_date, $description, $poster, $id);
        
        if ($stmt->execute()) {
            $success = "Movie updated successfully!";
            // Refresh data
            $stmt = $conn->prepare("SELECT * FROM movies WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $movie = $stmt->get_result()->fetch_assoc();
        } else {
            $error = "Error updating movie: " . $conn->error;
        }
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card bg-dark border-secondary shadow-lg">
                <div class="card-header bg-black border-secondary d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-warning"><i class="fas fa-edit me-2"></i>Edit Movie</h4>
                    <a href="movies.php" class="btn btn-outline-light btn-sm"><i class="fas fa-arrow-left me-2"></i>Back</a>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label text-light">Movie Title</label>
                            <input type="text" name="title" class="form-control bg-black text-light border-secondary" value="<?php echo $movie['title']; ?>" required>
                        </div>
                        
                        
                        <div class="mb-3">
                            <label class="form-label text-light"><i class="fas fa-play-circle me-2"></i>Trailer (Choose One)</label>
                            
                            <!-- Current Trailer -->
                            <?php if (!empty($movie['trailer_url'])): ?>
                                <div class="alert alert-info">
                                    <small>Current: 
                                        <?php 
                                        if (strpos($movie['trailer_url'], 'uploads/trailers/') !== false) {
                                            echo 'Local Video: ' . basename($movie['trailer_url']);
                                        } else {
                                            echo 'YouTube URL: ' . htmlspecialchars($movie['trailer_url']);
                                        }
                                        ?>
                                    </small>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Option 1: YouTube URL -->
                            <div class="mb-2">
                                <label class="form-label text-light small">YouTube URL</label>
                                <input type="url" name="trailer_url" class="form-control bg-black text-light border-secondary" value="<?php echo htmlspecialchars($movie['trailer_url'] ?? ''); ?>" placeholder="https://www.youtube.com/watch?v=...">
                            </div>
                            
                            <!-- Option 2: Upload New Video -->
                            <div>
                                <label class="form-label text-light small">OR Upload New Video File</label>
                                <input type="file" name="trailer_video" class="form-control bg-black text-light border-secondary" accept="video/*">
                                <div class="form-text text-muted">MP4, WEBM, OGG, AVI, MOV (Max 100MB). Uploading new video will replace existing.</div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Genre</label>
                                <input type="text" name="genre" class="form-control bg-black text-light border-secondary" value="<?php echo $movie['genre']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Duration (mins)</label>
                                <input type="number" name="duration" class="form-control bg-black text-light border-secondary" value="<?php echo $movie['duration']; ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Language</label>
                                <select name="language" class="form-select bg-black text-light border-secondary">
                                    <option value="English" <?php echo $movie['language']=='English'?'selected':''; ?>>English</option>
                                    <option value="Spanish" <?php echo $movie['language']=='Spanish'?'selected':''; ?>>Spanish</option>
                                    <option value="Hindi" <?php echo $movie['language']=='Hindi'?'selected':''; ?>>Hindi</option>
                                    <option value="French" <?php echo $movie['language']=='French'?'selected':''; ?>>French</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Release Date</label>
                                <input type="date" name="release_date" class="form-control bg-black text-light border-secondary" value="<?php echo $movie['release_date']; ?>" required>
                            </div>
                        </div>
                        
                        <!-- BADGE FIELD -->
                        <div class="mb-3">
                            <label class="form-label text-light">Badge / Category</label>
                            <select name="badge" class="form-select bg-black text-light border-secondary">
                                <option value="" <?php echo ($movie['badge'] ?? '') == '' ? 'selected' : ''; ?>>None (Standard)</option>
                                <option value="Gold" <?php echo ($movie['badge'] ?? '') == 'Gold' ? 'selected' : ''; ?>>Gold Class</option>
                                <option value="Silver" <?php echo ($movie['badge'] ?? '') == 'Silver' ? 'selected' : ''; ?>>Silver Screen</option>
                                <option value="Platinum" <?php echo ($movie['badge'] ?? '') == 'Platinum' ? 'selected' : ''; ?>>Platinum Suite</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Current Poster</label><br>
                            <?php 
                                $posterPath = $movie['poster'];
                                if (strpos($posterPath, 'http') !== 0) {
                                    $posterPath = BASE_URL . $posterPath;
                                }
                            ?>
                            <img src="<?php echo $posterPath; ?>" style="height: 100px; margin-bottom: 10px;">
                            <label class="form-label text-light d-block">Upload New Poster (Optional)</label>
                            <input type="file" name="poster" class="form-control bg-black text-light border-secondary" accept="image/*">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Poster URL (Optional)</label>
                            <input type="text" name="poster_url" class="form-control bg-black text-light border-secondary" placeholder="Or provide new URL">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Description</label>
                            <textarea name="description" class="form-control bg-black text-light border-secondary" rows="4"><?php echo $movie['description']; ?></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning fw-bold">Update Movie</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
