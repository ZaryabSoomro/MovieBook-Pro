<?php
include_once '../includes/header.php';

if (!isset($_GET['id'])) {
    echo "<script>window.location.href = '" . BASE_URL . "';</script>";
    exit();
}

$movie_id = $_GET['id'];

// Fetch movie details
$stmt = $conn->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->bind_param("i", $movie_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<div class='container py-5 text-center'><h2 class='text-muted'>Movie not found.</h2><a href='" . BASE_URL . "' class='btn btn-primary mt-3'>Back to Home</a></div>";
    include_once '../includes/footer.php';
    exit();
}

$movie = $result->fetch_assoc();

// Fetch showtimes
$show_sql = "SELECT s.id, s.show_date, s.show_time, c.name as category, c.price 
             FROM shows s 
             JOIN categories c ON s.category_id = c.id 
             WHERE s.movie_id = ? 
             ORDER BY s.show_date, s.show_time";
$show_stmt = $conn->prepare($show_sql);
$show_stmt->bind_param("i", $movie_id);
$show_stmt->execute();
$shows = $show_stmt->get_result();
?>

<?php
    $poster = $movie['poster'];
    if (strpos($poster, 'http') !== 0) {
        $poster = BASE_URL . $poster;
    }
?>
<!-- Hero Background -->
<div class="position-relative" style="min-height: 60vh;">
    <div style="position: absolute; top:0; left:0; width:100%; height:100%; background: linear-gradient(to top, #121212 10%, transparent), url('<?php echo $poster; ?>') center/cover; filter: blur(20px); opacity: 0.3;"></div>
    
    <div class="container position-relative py-5">
        <div class="row align-items-center">
            <div class="col-md-4 mb-4 mb-md-0">
                <img src="<?php echo $poster; ?>" alt="<?php echo $movie['title']; ?>" class="img-fluid rounded shadow-lg border border-secondary" style="max-height: 500px; width: 100%; object-fit: cover;">
            </div>
            <div class="col-md-8">
                <h1 class="display-4 fw-bold text-light mb-3"><?php echo $movie['title']; ?></h1>
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <span class="badge bg-warning text-dark fs-6"><?php echo $movie['language']; ?></span>
                    <span class="badge bg-secondary fs-6"><?php echo $movie['genre']; ?></span>
                    <span class="badge border border-light text-light fs-6"><i class="far fa-clock me-1"></i> <?php echo $movie['duration']; ?> mins</span>
                </div>
                
                <h5 class="text-warning mb-3">Synopsis</h5>
                <p class="lead text-light opacity-75 mb-4"><?php echo nl2br($movie['description']); ?></p>
                
                <div class="mb-5">
                    <?php if (!empty($movie['trailer_url'])): ?>
                        <button class="btn btn-warning btn-lg px-4 fw-bold rounded-pill me-3" onclick="openTrailer('<?php echo htmlspecialchars($movie['trailer_url'], ENT_QUOTES); ?>')">
                            <i class="fas fa-play-circle me-2"></i>WATCH TRAILER
                        </button>
                    <?php endif; ?>
                </div>

                <h4 class="mb-4 text-uppercase border-bottom border-secondary pb-2 d-inline-block">Select Showtime</h4>
                
                <?php
                if ($shows->num_rows > 0) {
                    $grouped_shows = [];
                    while ($show = $shows->fetch_assoc()) {
                        $date = $show['show_date'];
                        if (!isset($grouped_shows[$date])) {
                            $grouped_shows[$date] = [];
                        }
                        $grouped_shows[$date][] = $show;
                    }
                    ?>
                    
                    <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
                        <?php 
                        $i = 0;
                        foreach ($grouped_shows as $date => $shows_list) {
                            $active = $i === 0 ? 'active' : '';
                            $date_label = date('D, M d', strtotime($date));
                            echo "
                            <li class='nav-item me-2' role='presentation'>
                                <button class='nav-link $active border border-secondary text-light' id='pills-$date-tab' data-bs-toggle='pill' data-bs-target='#pills-$date' type='button' role='tab'>$date_label</button>
                            </li>";
                            $i++;
                        }
                        ?>
                    </ul>

                    <div class="tab-content" id="pills-tabContent">
                        <?php 
                        $i = 0;
                        foreach ($grouped_shows as $date => $shows_list) {
                            $active = $i === 0 ? 'show active' : '';
                            ?>
                            <div class="tab-pane fade <?php echo $active; ?>" id="pills-<?php echo $date; ?>" role="tabpanel">
                                <div class="row g-3">
                                    <?php foreach ($shows_list as $show): ?>
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <a href="seat_selection.php?show_id=<?php echo $show['id']; ?>" class="card bg-dark border-secondary h-100 text-decoration-none hover-card">
                                            <div class="card-body text-center p-3">
                                                <h5 class="card-title text-warning fw-bold mb-1"><?php echo date('h:i A', strtotime($show['show_time'])); ?></h5>
                                                <span class="badge bg-secondary text-white"><?php echo $show['category']; ?></span>
                                                <div class="mt-2 text-success small fw-bold">₨ <?php echo number_format($show['price'], 2); ?></div>
                                            </div>
                                        </a>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php
                            $i++;
                        }
                        ?>
                    </div>

                    <?php
                } else {
                    echo '<div class="col-12"><p class="text-muted">No shows scheduled for this movie yet.</p></div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<style>
   
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap');

/* ── Global ── */
body, p, span, small, label, .text-muted, .lead {
    font-family: 'Outfit', sans-serif !important;
}

/* ── Movie Title ── */
.display-4 {
    font-family: 'Bebas Neue', sans-serif !important;
    letter-spacing: 3px;
    font-size: clamp(36px, 6vw, 70px) !important;
    line-height: 1 !important;
}

/* ── Synopsis heading ── */
h5.text-warning {
    font-family: 'Bebas Neue', sans-serif !important;
    letter-spacing: 3px;
    font-size: 1.2rem;
}

/* ── Select Showtime heading ── */
h4.text-uppercase {
    font-family: 'Bebas Neue', sans-serif !important;
    letter-spacing: 4px;
    font-size: 1.4rem;
}

/* ── Badges ── */
.badge {
    font-family: 'Outfit', sans-serif !important;
    font-weight: 600;
    letter-spacing: 1px;
    font-size: 0.75rem !important;
}

/* ── Description ── */
.lead {
    font-family: 'Outfit', sans-serif !important;
    font-weight: 300 !important;
    line-height: 1.85 !important;
    font-size: 0.95rem !important;
}

/* ── Trailer Button ── */
.btn-warning {
    font-family: 'Outfit', sans-serif !important;
    font-weight: 700 !important;
    letter-spacing: 1px;
}

/* ── Date Tabs ── */
.nav-pills .nav-link {
    font-family: 'Outfit', sans-serif !important;
    font-weight: 500;
    font-size: 0.82rem;
    letter-spacing: 0.5px;
    border-radius: 8px !important;
    padding: 8px 16px;
    color: rgba(255,255,255,0.6) !important;
    border-color: rgba(255,255,255,0.1) !important;
    transition: all 0.2s ease;
}

.nav-pills .nav-link:hover {
    color: #FFB400 !important;
    border-color: rgba(255,180,0,0.3) !important;
    background: rgba(255,180,0,0.06) !important;
}

.nav-pills .nav-link.active {
    background: linear-gradient(135deg, #FFB400, #FF8C00) !important;
    color: #000 !important;
    font-weight: 700 !important;
    border-color: transparent !important;
}

/* ── Show Time Cards ── */
.hover-card {
    transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    border-radius: 12px !important;
}

.hover-card:hover {
    transform: translateY(-6px);
    background-color: #1a1a24 !important;
    border-color: rgba(255,180,0,0.4) !important;
    box-shadow: 0 10px 30px rgba(255,180,0,0.15) !important;
}

.hover-card .card-title {
    font-family: 'Bebas Neue', sans-serif !important;
    letter-spacing: 2px;
    font-size: 1.3rem !important;
}

.hover-card .badge {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.7rem !important;
    letter-spacing: 1px;
}

.hover-card .text-success {
    font-family: 'Outfit', sans-serif !important;
    font-weight: 600 !important;
    font-size: 0.85rem !important;
    letter-spacing: 0.3px;
}

/* ── Modal Title ── */
.modal-title {
    font-family: 'Bebas Neue', sans-serif !important;
    letter-spacing: 2px;
    font-size: 1.2rem;
}
</style>

<!-- Trailer Modal -->
<div class="modal fade" id="trailerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-black border-secondary">
            <div class="modal-header border-bottom border-dark">
                <h5 class="modal-title text-warning"><i class="fas fa-play-circle me-2"></i>Movie Trailer</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" onclick="closeTrailer()"></button>
            </div>
            <div class="modal-body p-0">
                <div id="trailerContainer" class="ratio ratio-16x9">
                    <!-- Trailer content will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Trailer Modal Functions
    let trailerModalInstance;

    function isYouTubeUrl(url) {
        return url && (url.includes('youtube.com') || url.includes('youtu.be'));
    }

    function getYouTubeID(url) {
        const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
        const match = url.match(regExp);
        return (match && match[2].length === 11) ? match[2] : null;
    }

    function openTrailer(trailerUrl) {
        if (!trailerUrl || trailerUrl === '') {
            alert('No trailer available for this movie.');
            return;
        }
        
        const container = document.getElementById('trailerContainer');
        
        if (isYouTubeUrl(trailerUrl)) {
            const videoId = getYouTubeID(trailerUrl);
            if (videoId) {
                container.innerHTML = `<iframe src="https://www.youtube.com/embed/${videoId}?autoplay=1" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
            } else {
                alert('Invalid YouTube URL');
                return;
            }
        } else {
            const videoPath = trailerUrl.startsWith('http') ? trailerUrl : '<?php echo BASE_URL; ?>' + trailerUrl;
            container.innerHTML = `<video controls autoplay style="width: 100%; height: 100%; background: #000;">
                <source src="${videoPath}" type="video/mp4">
                <source src="${videoPath}" type="video/webm">
                <source src="${videoPath}" type="video/ogg">
                Your browser does not support the video tag.
            </video>`;
        }
        
        trailerModalInstance = new bootstrap.Modal(document.getElementById('trailerModal'));
        trailerModalInstance.show();
    }

    function closeTrailer() {
        const container = document.getElementById('trailerContainer');
        container.innerHTML = '';
    }

    document.getElementById('trailerModal').addEventListener('hidden.bs.modal', closeTrailer);
</script>

<?php include_once '../includes/footer.php'; ?>
