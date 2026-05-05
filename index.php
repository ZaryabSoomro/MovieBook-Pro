<?php include_once 'includes/index_header.php'; ?>

<?php
// Fetch all movies with their trailer URLs
// Fetch all movies 
// Get distinct genres
$genres = $conn->query("SELECT DISTINCT genre FROM movies ORDER BY genre ASC");

if (!$genres) {
    die("Error fetching genres: " . $conn->error);
}?>

<!-- Hero Section -->
<?php
$hero_result = $conn->query("SELECT * FROM movies WHERE trailer_url IS NOT NULL AND trailer_url != '' GROUP BY genre ORDER BY id DESC LIMIT 5");
?>

<div class="cinematic-hero" id="cinematicHero">

    <!-- Slides -->
    <?php
    $slides = [];
    if ($hero_result && $hero_result->num_rows > 0):
        while ($hero = $hero_result->fetch_assoc()):
            $slides[] = $hero;
        endwhile;
    endif;
    ?>

    <?php foreach ($slides as $i => $hero):
        $hero_poster = !empty($hero['poster']) ? $hero['poster'] : 'assets/images/hero-bg.jpg';
    ?>
    <div class="c-slide <?php echo $i === 0 ? 'active' : ''; ?>" data-index="<?php echo $i; ?>">
        <!-- BG -->
        <div class="c-bg" style="background-image: url('<?php echo $hero_poster; ?>');"></div>
        <div class="c-overlay"></div>

        <!-- Content -->
        <div class="c-content container">
            <div class="row align-items-center h-100">
                <div class="col-lg-5 col-md-5 d-none d-md-flex justify-content-center">
                    <div class="c-poster-wrap">
                        <img src="<?php echo $hero_poster; ?>" alt="<?php echo htmlspecialchars($hero['title']); ?>" class="c-poster">
                    </div>
                </div>
                <div class="col-lg-7 col-md-7">
                    <div class="c-badge">
                        <span><?php echo htmlspecialchars($hero['genre']); ?></span>
                        <span><i class="far fa-clock me-1"></i><?php echo $hero['duration']; ?> mins</span>
                        <span><i class="fas fa-language me-1"></i><?php echo htmlspecialchars($hero['language']); ?></span>
                    </div>
                    <h1 class="c-title"><?php echo htmlspecialchars($hero['title']); ?></h1>
                    <p class="c-desc d-none d-md-block"><?php echo mb_strimwidth($hero['description'], 0, 160, "..."); ?></p>
                    <div class="c-actions">
                        <button class="c-btn-primary" onclick="openTrailer('<?php echo htmlspecialchars($hero['trailer_url'], ENT_QUOTES); ?>')">
                            <i class="fas fa-play me-2"></i>Watch Trailer
                        </button>
                        <a href="pages/movie_details.php?id=<?php echo $hero['id']; ?>" class="c-btn-secondary">
                            <i class="fas fa-ticket-alt me-2"></i>Book Tickets
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <?php if (empty($slides)): ?>
    <div class="c-slide active">
        <div class="c-overlay" style="background:#121212;"></div>
        <div class="c-content container text-center">
            <h1 class="c-title">No Featured Movies</h1>
            <p class="c-desc">Add movies with trailers to see them here.</p>
        </div>
    </div>
    <?php endif; ?>

    <!-- Controls -->
    <button class="c-arrow c-prev" onclick="cinematicPrev()"><i class="fas fa-chevron-left"></i></button>
    <button class="c-arrow c-next" onclick="cinematicNext()"><i class="fas fa-chevron-right"></i></button>

    <!-- Dots -->
    <div class="c-dots">
        <?php foreach ($slides as $i => $hero): ?>
            <button class="c-dot <?php echo $i === 0 ? 'active' : ''; ?>" onclick="cinematicGoTo(<?php echo $i; ?>)"></button>
        <?php endforeach; ?>
    </div>

    <!-- Progress bar -->
    <div class="c-progress"><div class="c-progress-bar" id="cProgressBar"></div></div>

</div>
<!-- Movies Section -->
<div class="container my-5" id="movies">
    <div class="text-center mb-5 fade-in-up">
        <h2 class="display-5 fw-bold text-uppercase mb-3"><span class="text-warning">Now</span> Showing</h2>
        
        <!-- Search Bar -->
        <div class="row justify-content-center mb-4">
            <div class="col-md-6">
                <div class="input-group input-group-lg">
                    <span class="input-group-text bg-dark border-secondary text-warning">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" id="movieSearch" class="form-control bg-dark text-light border-secondary" placeholder="Search for movies..." onkeyup="searchMovies()">
                </div>
            </div>
        </div>
        
        <div class="d-flex justify-content-center gap-2 flex-wrap">
            <button class="btn btn-outline-warning filter-btn active rounded-pill px-4" data-filter="all">All Movies</button>
            <button class="btn btn-outline-secondary filter-btn rounded-pill px-4" data-filter="Gold">Gold Class</button>
            <button class="btn btn-outline-secondary filter-btn rounded-pill px-4" data-filter="Silver">Silver Screen</button>
            <button class="btn btn-outline-secondary filter-btn rounded-pill px-4" data-filter="Platinum">Platinum Suite</button>
        </div>
    </div>

    <div class="row g-4">
        <?php
if ($genres->num_rows > 0):
    while ($genreRow = $genres->fetch_assoc()):
        $genre = $genreRow['genre'];

        // Fetch movies of this genre
        $movies = $conn->prepare("SELECT * FROM movies WHERE genre = ? ORDER BY id DESC");
        $movies->bind_param("s", $genre);
        $movies->execute();
        $moviesResult = $movies->get_result();
?>

<!-- Genre Title -->
<!-- Genre Title -->
<div class="container my-5 genre-section">
    <h3 class="text-warning fw-bold mb-4 text-uppercase genre-heading">
        <?php echo htmlspecialchars($genre); ?>
    </h3>

    <div class="row g-4">
        <?php while ($row = $moviesResult->fetch_assoc()): 
            $badge = isset($row['badge']) ? $row['badge'] : '';
            $poster = !empty($row['poster']) ? $row['poster'] : 'assets/images/no-poster.jpg';
        ?>

        <div class="col-sm-6 col-lg-3 movie-card-container fade-in-up" data-badge="<?php echo $badge; ?>">
    <div class="card h-100 border-0 shadow-sm bg-dark text-light movie-card">

        <div style="position: relative; overflow: hidden; padding-top: 150%;">
            <img src="<?php echo $poster; ?>" 
                 alt="<?php echo $row['title']; ?>" 
                 class="card-img-top movie-poster" 
                 style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;">

            <!-- Hover Overlay -->
            <div class="movie-hover-overlay">
                <div class="movie-hover-content">
                    <h5 class="fw-bold text-white mb-2"><?php echo $row['title']; ?></h5>
                    <p class="text-warning small mb-2"><i class="far fa-clock me-1"></i><?php echo $row['duration']; ?> mins</p>
                    <p class="text-white-50 small mb-3" style="line-height: 1.4;"><?php echo mb_strimwidth($row['description'], 0, 100, "..."); ?></p>
                    <a href="pages/movie_details.php?id=<?php echo $row['id']; ?>" 
                       class="btn btn-warning btn-sm w-100 fw-bold rounded-pill">
                        <i class="fas fa-ticket-alt me-1"></i> Book Ticket
                    </a>
                </div>
            </div>
        </div>

        <div class="card-body">
            <h5 class="card-title fw-bold" style="display: none;" ><?php echo $row['title']; ?></h5>
            <!-- <p class="text-muted small"><?php echo $row['duration']; ?> mins</p>
            <a href="pages/movie_details.php?id=<?php echo $row['id']; ?>" 
               class="btn btn-primary btn-sm w-100">
                Book Ticket
            </a> -->
        </div>

    </div>
</div>
        <?php endwhile; ?>
    </div>
</div>

<?php 
    endwhile;
else:
    echo "<div class='text-center text-muted py-5'>No movies found.</div>";
endif;
?>    </div>
</div>

<!-- Trailer Modal -->
<div class="modal fade" id="trailerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-black border-secondary">
            <div class="modal-header border-bottom border-dark">
                <h5 class="modal-title text-warning"><i class="fas fa-play-circle me-2"></i>Movie Trailer</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" onclick="closeTrailer()"></button>
            </div>
            <div class="modal-body p-0">
                 <div class="ratio ratio-16x9" id="trailerContainer">
                    <!-- YouTube iframe OR local video will be injected here -->
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600&display=swap');

.cinematic-hero {
    position: relative;
    width: 100%;
    height: 100vh;
    max-height: 750px;
    min-height: 500px;
    overflow: hidden;
    background: #0a0a0f;
}

/* ── Slide ── */
.c-slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0s;
}

.c-slide.active {
    opacity: 1;
    pointer-events: all;
}

.c-slide.entering .c-bg   { animation: bgZoomIn 8s ease forwards; }
.c-slide.entering .c-title { animation: titleSlideIn 0.8s cubic-bezier(0.16,1,0.3,1) 0.2s both; }
.c-slide.entering .c-badge { animation: titleSlideIn 0.8s cubic-bezier(0.16,1,0.3,1) 0.05s both; }
.c-slide.entering .c-desc  { animation: titleSlideIn 0.8s cubic-bezier(0.16,1,0.3,1) 0.35s both; }
.c-slide.entering .c-actions { animation: titleSlideIn 0.8s cubic-bezier(0.16,1,0.3,1) 0.5s both; }
.c-slide.entering .c-poster-wrap { animation: posterIn 0.9s cubic-bezier(0.16,1,0.3,1) 0.1s both; }

@keyframes bgZoomIn {
    from { transform: scale(1.08); }
    to   { transform: scale(1); }
}

@keyframes titleSlideIn {
    from { opacity: 0; transform: translateY(40px); }
    to   { opacity: 1; transform: translateY(0); }
}

@keyframes posterIn {
    from { opacity: 0; transform: translateX(-40px) rotate(-8deg); }
    to   { opacity: 1; transform: translateX(0) rotate(-4deg); }
}

/* ── Background ── */
.c-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    filter: blur(2px);
    transform: scale(1.08);
}

.c-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to right,
        rgba(10,10,15,0.95) 0%,
        rgba(10,10,15,0.7) 50%,
        rgba(10,10,15,0.3) 100%
    ),
    linear-gradient(
        to top,
        rgba(10,10,15,1) 0%,
        transparent 40%
    );
}

/* ── Content ── */
.c-content {
    position: relative;
    z-index: 2;
    height: 100%;
    display: flex;
    align-items: center;
    padding-top: 40px;
    padding-bottom: 80px;
}

/* ── Poster ── */
.c-poster-wrap {
    transform: rotate(-4deg);
    filter: drop-shadow(0 30px 60px rgba(0,0,0,0.8));
    transition: transform 0.4s ease;
}

.c-poster-wrap:hover { transform: rotate(0deg) scale(1.03); }

.c-poster {
    width: 100%;
    max-width: 280px;
    border-radius: 12px;
    border: 2px solid rgba(255,180,0,0.2);
}

/* ── Text ── */
.c-badge {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 16px;
}

.c-badge span {
    font-family: 'Outfit', sans-serif;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.45);
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.08);
    padding: 5px 14px;
    border-radius: 20px;
}

.c-title {
    font-family: 'Bebas Neue', sans-serif;
    font-size: clamp(48px, 7vw, 90px);
    letter-spacing: 4px;
    line-height: 0.95;
    color: #fff;
    margin-bottom: 20px;
    text-shadow: 0 4px 30px rgba(0,0,0,0.5);
}

.c-desc {
    font-family: 'Outfit', sans-serif;
    font-weight: 300;
    font-size: 0.95rem;
    line-height: 1.8;
    color: rgba(255,255,255,0.5);
    max-width: 480px;
    margin-bottom: 32px;
}

/* ── Buttons ── */
.c-actions { display: flex; gap: 14px; flex-wrap: wrap; }

.c-btn-primary {
    font-family: 'Outfit', sans-serif;
    font-weight: 600;
    font-size: 0.88rem;
    letter-spacing: 0.5px;
    background: linear-gradient(135deg, #FFB400, #FF8C00);
    color: #000;
    border: none;
    border-radius: 50px;
    padding: 13px 28px;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: 0 4px 20px rgba(255,180,0,0.3);
}

.c-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(255,180,0,0.5);
}

.c-btn-secondary {
    font-family: 'Outfit', sans-serif;
    font-weight: 600;
    font-size: 0.88rem;
    letter-spacing: 0.5px;
    background: transparent;
    color: #fff;
    border: 1px solid rgba(255,255,255,0.25);
    border-radius: 50px;
    padding: 13px 28px;
    text-decoration: none;
    transition: all 0.25s ease;
}

.c-btn-secondary:hover {
    background: rgba(255,255,255,0.08);
    border-color: rgba(255,255,255,0.5);
    color: #fff;
}

/* ── Arrows ── */
.c-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 10;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.1);
    color: #fff;
    width: 48px; height: 48px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: all 0.25s ease;
    backdrop-filter: blur(10px);
}

.c-arrow:hover {
    background: rgba(255,180,0,0.15);
    border-color: rgba(255,180,0,0.4);
    color: #FFB400;
}

.c-prev { left: 20px; }
.c-next { right: 20px; }

/* ── Dots ── */
.c-dots {
    position: absolute;
    bottom: 28px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 8px;
    z-index: 10;
}

.c-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: rgba(255,255,255,0.25);
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    padding: 0;
}

.c-dot.active {
    background: #FFB400;
    width: 28px;
    border-radius: 4px;
}

/* ── Progress ── */
.c-progress {
    position: absolute;
    bottom: 0; left: 0;
    width: 100%; height: 2px;
    background: rgba(255,255,255,0.06);
    z-index: 10;
}

.c-progress-bar {
    height: 100%;
    background: linear-gradient(to right, #FFB400, #FF8C00);
    width: 0%;
    transition: width linear;
}
    /* Movie Card Hover Overlay */
.movie-card {
    position: relative;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.movie-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6) !important;
}

.movie-card:hover .movie-poster {
    transform: scale(1.08);
}

.movie-hover-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to top, rgba(0,0,0,0.97) 60%, rgba(0,0,0,0.5) 100%);
    opacity: 0;
    transition: opacity 0.35s ease;
    display: flex;
    align-items: flex-end;
    padding: 20px;
    z-index: 10;
}

.movie-card:hover .movie-hover-overlay {
    opacity: 1;
}

.movie-hover-content {
    transform: translateY(15px);
    transition: transform 0.35s ease;
    width: 100%;
}

.movie-card:hover .movie-hover-content {
    transform: translateY(0);
}
    .text-shadow { text-shadow: 2px 2px 10px rgba(0,0,0,0.8); }
    
    /* Movie card hover effects */
    .movie-card-container .card {
        transition: transform 0.3s ease;
    }
    
    .movie-card-container .card:hover {
        transform: translateY(-10px);
    }
    
    .movie-card-container .card:hover .card-img-top {
        transform: scale(1.05);
    }
    
    .movie-card-container .card:hover .card-overlay {
        opacity: 1 !important;
    }
    
    /* Ensure buttons are clickable and visible */
    .card-overlay button,
    .card-overlay a {
        z-index: 100;
        pointer-events: auto;
    }

    /* Play Overlay Style */
    .play-overlay:hover {
        background: rgba(0,0,0,0.3);
    }
    .play-overlay:hover i {
        transform: scale(1.1);
        opacity: 1 !important;
    }
    .play-overlay i {
        transition: all 0.3s ease;
    }
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap');

/* ── Global Font Override ── */
body, .card, .btn, input, p, span, label, small, .text-muted {
    font-family: 'Outfit', sans-serif !important;
}

/* ── Hero Title ── */
.display-2, .display-3, .display-5 {
    font-family: 'Bebas Neue', sans-serif !important;
    letter-spacing: 3px;
}

/* ── "Now Showing" heading ── */
#movies .display-5 {
    font-family: 'Bebas Neue', sans-serif !important;
    font-size: 3rem;
    letter-spacing: 5px;
}

/* ── Genre Headings ── */
.genre-heading {
    font-family: 'Bebas Neue', sans-serif !important;
    font-size: 1.8rem;
    letter-spacing: 4px;
    position: relative;
    display: inline-block;
    padding-bottom: 8px;
}

.genre-heading::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 60px;
    height: 3px;
    background: linear-gradient(to right, #FFB400, transparent);
    border-radius: 2px;
}

/* ── Hero subtitle text (genre, duration, language) ── */
.text-white-50.fw-bold span,
.d-flex.gap-3.mb-4 span {
    font-family: 'Outfit', sans-serif !important;
    font-weight: 500;
    font-size: 0.9rem;
    letter-spacing: 0.5px;
}

/* ── Hero description ── */
.lead {
    font-family: 'Outfit', sans-serif !important;
    font-weight: 300;
    font-size: 1rem;
    line-height: 1.8;
}

/* ── Hero Buttons ── */
.btn {
    font-family: 'Outfit', sans-serif !important;
    font-weight: 600;
    letter-spacing: 0.5px;
}

/* ── FEATURED MOVIE badge ── */
.badge {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.7rem;
    letter-spacing: 2px;
}

/* ── Filter Buttons ── */
.filter-btn {
    font-family: 'Outfit', sans-serif !important;
    font-weight: 600;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
}

/* ── Search input ── */
#movieSearch {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.95rem;
}

/* ── Movie hover overlay text ── */
.movie-hover-content h5 {
    font-family: 'Bebas Neue', sans-serif !important;
    font-size: 1.2rem;
    letter-spacing: 1.5px;
}

.movie-hover-content p {
    font-family: 'Outfit', sans-serif !important;
    font-weight: 300;
}

/* ── Modal title ── */
.modal-title {
    font-family: 'Bebas Neue', sans-serif !important;
    letter-spacing: 2px;
    font-size: 1.2rem;
}
/* Scroll Fade-in */
.fade-in-up {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s ease, transform 0.6s ease;
}
.fade-in-up.visible {
    opacity: 1;
    transform: translateY(0);
}
</style>

<script>
    (function() {
    const slides = document.querySelectorAll('.c-slide');
    const dots   = document.querySelectorAll('.c-dot');
    const bar    = document.getElementById('cProgressBar');
    const total  = slides.length;
    if (!total) return;

    let current = 0;
    let timer, barTimer;
    const DURATION = 6000;

    function goTo(index) {
        slides[current].classList.remove('active', 'entering');
        dots[current]?.classList.remove('active');

        current = (index + total) % total;

        slides[current].classList.add('active', 'entering');
        dots[current]?.classList.add('active');

        // Progress bar
        clearTimeout(barTimer);
        if (bar) {
            bar.style.transition = 'none';
            bar.style.width = '0%';
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    bar.style.transition = `width ${DURATION}ms linear`;
                    bar.style.width = '100%';
                });
            });
        }

        clearTimeout(timer);
        timer = setTimeout(() => goTo(current + 1), DURATION);
    }

    window.cinematicNext = () => goTo(current + 1);
    window.cinematicPrev = () => goTo(current - 1);
    window.cinematicGoTo = (i) => goTo(i);

    goTo(0);
})();
    // Filter Logic
    const filterBtns = document.querySelectorAll('.filter-btn');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => {
                b.classList.remove('active', 'btn-outline-warning');
                b.classList.add('btn-outline-secondary');
            });
            btn.classList.add('active', 'btn-outline-warning');
            btn.classList.remove('btn-outline-secondary');
            searchMovies();
        });
    });

    function searchMovies() {
        const searchInput = document.getElementById('movieSearch').value.toLowerCase().trim();
        const activeFilter = document.querySelector('.filter-btn.active')?.getAttribute('data-filter') || 'all';
        const isSearching = searchInput.length > 0;

        // Get all genre sections
        const genreSections = document.querySelectorAll('.genre-section');

        genreSections.forEach(section => {
            const cards = section.querySelectorAll('.movie-card-container');
            let visibleCount = 0;

            cards.forEach(card => {
                const movieTitle = card.querySelector('.card-title')?.textContent.toLowerCase() || '';
                const badge = card.getAttribute('data-badge') || '';

                const matchesSearch = !isSearching || movieTitle.includes(searchInput);
                const matchesFilter = activeFilter === 'all' || badge.toLowerCase().includes(activeFilter.toLowerCase());

                if (matchesSearch && matchesFilter) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Hide the entire genre section (including its heading) if no cards are visible
            // Also hide genre heading when actively searching
            const genreHeading = section.querySelector('.genre-heading');
            if (visibleCount === 0) {
                section.style.display = 'none';
            } else {
                section.style.display = 'block';
                // Hide genre heading when user is searching
                if (genreHeading) {
                    genreHeading.style.display = isSearching ? 'none' : 'block';
                }
            }
        });

        // Show "no results" message if nothing is visible at all
        const allVisible = document.querySelectorAll('.movie-card-container[style*="display: block"]');
        const moviesContainer = document.querySelector('#movies .row.g-4');
        let noResultsDiv = document.getElementById('no-results-message');

        if (allVisible.length === 0) {
            if (!noResultsDiv) {
                noResultsDiv = document.createElement('div');
                noResultsDiv.id = 'no-results-message';
                noResultsDiv.className = 'col-12 text-center py-5';
                noResultsDiv.innerHTML = '<h4 class="text-muted"><i class="fas fa-film me-2"></i>No movies found matching your search.</h4>';
                moviesContainer.appendChild(noResultsDiv);
            }
        } else {
            if (noResultsDiv) noResultsDiv.remove();
        }
    }

    // Trailer Modal Functions
    let trailerModalInstance;

    // Function to determine if URL is a YouTube video
    function isYouTubeUrl(url) {
        return url && (url.includes('youtube.com') || url.includes('youtu.be'));
    }

    // Function to extract YouTube video ID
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
        
        // Check if it's a YouTube URL or local video
        if (isYouTubeUrl(trailerUrl)) {
            // YouTube video
            const videoId = getYouTubeID(trailerUrl);
            if (videoId) {
                container.innerHTML = `<iframe src="https://www.youtube.com/embed/${videoId}?autoplay=1" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
            } else {
                alert('Invalid YouTube URL');
                return;
            }
        } else {
            // Local video file
            const videoPath = trailerUrl.startsWith('http') ? trailerUrl : '<?php echo BASE_URL; ?>' + trailerUrl;
            container.innerHTML = `<video controls autoplay style="width: 100%; height: 100%; background: #000;">
                <source src="${videoPath}" type="video/mp4">
                <source src="${videoPath}" type="video/webm">
                <source src="${videoPath}" type="video/ogg">
                Your browser does not support the video tag.
            </video>`;
        }
        
        // Show modal
        trailerModalInstance = new bootstrap.Modal(document.getElementById('trailerModal'));
        trailerModalInstance.show();
    }

    function closeTrailer() {
        const container = document.getElementById('trailerContainer');
        container.innerHTML = ''; // Clear content to stop playback
    }

    // Clean up when modal is closed
    document.getElementById('trailerModal').addEventListener('hidden.bs.modal', closeTrailer);
    // Scroll fade-in observer
const scrollObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
        if (entry.isIntersecting) {
            setTimeout(() => {
                entry.target.classList.add('visible');
            }, i * 80); // stagger between cards
            scrollObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.fade-in-up').forEach(el => scrollObserver.observe(el));
</script>

<?php include_once 'includes/footer.php'; ?>
