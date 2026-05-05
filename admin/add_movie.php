<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
check_login();
is_admin();

include_once '../includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $title = sanitize($conn, $_POST['title']);
    $genre = sanitize($conn, $_POST['genre']);
    $duration = (int)$_POST['duration'];
    $language = sanitize($conn, $_POST['language']);
    $badge = sanitize($conn, $_POST['badge'] ?? ''); // Added badge field
    $trailer_url = sanitize($conn, $_POST['trailer_url'] ?? '');
    $release_date = sanitize($conn, $_POST['release_date']);
    $description = sanitize($conn, $_POST['description']);
    $poster = '';

    // Handle trailer URL (optional)

    // Handle File Upload
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['poster']['name'];
        $filetype = $_FILES['poster']['type'];
        $filesize = $_FILES['poster']['size'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            if ($filesize < 5000000) { // 5MB limit
                $new_filename = uniqid('poster_', true) . "." . $ext;
                $upload_dir = '../assets/images/uploads/';
                
                // Ensure directory exists
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                if (move_uploaded_file($_FILES['poster']['tmp_name'], $upload_dir . $new_filename)) {
                    $poster = 'assets/images/uploads/' . $new_filename;
                } else {
                    $error = "Failed to upload image.";
                }
            } else {
                $error = "File is too large. Max 5MB.";
            }
        } else {
            $error = "Invalid file type. Only JPG, PNG, and WEBP allowed.";
        }
    } elseif (!empty($_POST['poster_url'])) {
        $poster = sanitize($conn, $_POST['poster_url']);
    } else {
        $error = "Please upload a poster or provide a URL.";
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
    // If no video uploaded, trailer_url from form will be used (YouTube URL)

    if (empty($error)) {
        if (empty($title) || empty($genre) || empty($duration) || empty($release_date)) {
            $error = "All required fields must be filled.";
        } else {
            $sql = "INSERT INTO movies (title, genre, duration, language, badge, trailer_url, release_date, description, poster) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssissssss", $title, $genre, $duration, $language, $badge, $trailer_url, $release_date, $description, $poster);
            
            if ($stmt->execute()) {
                $success = "Movie added successfully!";
            } else {
                $error = "Error adding movie: " . $conn->error . ". If this says 'Unknown column badge', add the badge column to your database first!";
            }
        }
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card bg-dark border-secondary shadow-lg">
                <div class="card-header bg-black border-secondary d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-warning"><i class="fas fa-film me-2"></i>Add New Movie</h4>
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
                            <input type="text" name="title" class="form-control bg-black text-light border-secondary" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Genre</label>
                                <input type="text" name="genre" class="form-control bg-black text-light border-secondary" placeholder="Action, Drama, Sci-Fi" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Duration (mins)</label>
                                <input type="number" name="duration" class="form-control bg-black text-light border-secondary" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Language</label>
                                <select name="language" class="form-select bg-black text-light border-secondary">
                                    <option value="English">English</option>
                                    <option value="Spanish">Spanish</option>
                                    <option value="Hindi">Hindi</option>
                                    <option value="French">French</option>
                                </select>
                            </div>
                            <!-- BADGE FIELD -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Badge / Category</label>
                                <select name="badge" class="form-select bg-black text-light border-secondary">
                                    <option value="">None (Standard)</option>
                                    <option value="Gold">Gold Class</option>
                                    <option value="Silver">Silver Screen</option>
                                    <option value="Platinum">Platinum Suite</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-light">Release Date</label>
                            <input type="date" name="release_date" class="form-control bg-black text-light border-secondary" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Upload Poster</label>
                            <input type="file" name="poster" class="form-control bg-black text-light border-secondary" accept="image/*">
                            <div class="form-text text-muted">OR</div>
                            <input type="url" name="poster_url" class="form-control bg-black text-light border-secondary mt-2" placeholder="Paste image URL">
                        </div>


                        <div class="mb-3">
                            <label class="form-label text-light"><i class="fas fa-play-circle me-2"></i>Trailer (Choose One)</label>
                            
                            <!-- Option 1: YouTube URL -->
                            <div class="mb-2">
                                <label class="form-label text-light small">YouTube URL</label>
                                <input type="url" name="trailer_url" class="form-control bg-black text-light border-secondary" placeholder="https://www.youtube.com/watch?v=...">
                            </div>
                            
                            <!-- Option 2: Upload Video -->
                            <div>
                                <label class="form-label text-light small">OR Upload Video File</label>
                                <input type="file" name="trailer_video" class="form-control bg-black text-light border-secondary" accept="video/*">
                                <div class="form-text text-muted">MP4, WEBM, OGG, AVI, MOV (Max 100MB)</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Description</label>
                            <textarea name="description" class="form-control bg-black text-light border-secondary" rows="4"></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning fw-bold">Add Movie</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



