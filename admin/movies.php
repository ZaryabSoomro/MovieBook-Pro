<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
check_login();
is_admin();

include_once '../includes/header.php';

$result = $conn->query("SELECT * FROM movies ORDER BY id ASC");
?>

<div class="container mt-20">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Manage Movies</h2>
        <a href="add_movie.php" class="btn btn-primary">Add New Movie</a>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert alert-success">Movie deleted successfully.</div>
    <?php endif; ?>

    <!-- Search and Filter Section -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-dark border-secondary text-warning">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" id="movieSearchAdmin" class="form-control bg-dark text-light border-secondary" placeholder="Search movies by title..." onkeyup="filterMovies()">
            </div>
        </div>
        <div class="col-md-6">
            <select id="badgeFilter" class="form-select bg-dark text-light border-secondary" onchange="filterMovies()">
                <option value="all">All Badges</option>
                <option value="">No Badge (Standard)</option>
                <option value="Gold">Gold Class</option>
                <option value="Silver">Silver Screen</option>
                <option value="Platinum">Platinum Suite</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-striped" style="border-collapse: collapse;">
            <thead>
                <tr style="background: #333;">
                    <th style="padding: 10px;">ID</th>
                    <th style="padding: 10px;">Poster</th>
                    <th style="padding: 10px;">Title</th>
                    <th style="padding: 10px;">Genre</th>
                    <th style="padding: 10px;">Trailer</th>
                    <th style="padding: 10px;">Badge</th>
                    <th style="padding: 10px;">Release Date</th>
                    <th style="padding: 10px;">Actions</th>
                </tr>
            </thead>
            <tbody id="moviesTableBody">
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr class="movie-row" data-title="<?php echo strtolower($row['title']); ?>" data-badge="<?php echo $row['badge'] ?? ''; ?>" style="border-bottom: 1px solid #444;">
                    <td style="padding: 10px;"><?php echo $row['id']; ?></td>
                    <td style="padding: 10px;">
                        <?php 
                            $posterPath = $row['poster'];
                            if (strpos($posterPath, 'http') !== 0) {
                                $posterPath = BASE_URL . $posterPath;
                            }
                        ?>
                        <img src="<?php echo $posterPath; ?>" style="width: 50px; height: 75px; object-fit: cover; border-radius: 4px;">
                    </td>
                    <td style="padding: 10px; font-weight: bold;"><?php echo $row['title']; ?></td>
                    <td style="padding: 10px;"><?php echo $row['genre']; ?></td>
                    <td style="padding: 10px;">
                        <?php if (!empty($row['trailer_url'])): ?>
                            <a href="<?php echo htmlspecialchars(strpos($row['trailer_url'], 'http') === 0 ? $row['trailer_url'] : '../' . $row['trailer_url']); ?>" target="_blank" class="badge bg-success text-white" style="text-decoration: none;">
                                <i class="fas fa-check-circle me-1"></i>Yes
                            </a>
                        <?php else: ?>
                            <span class="badge bg-danger text-white"><i class="fas fa-times-circle me-1"></i>No</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 10px;">
                        <?php if (!empty($row['badge'])): ?>
                            <span class="badge bg-<?php 
                                if ($row['badge'] == 'Gold') echo 'warning';
                                elseif ($row['badge'] == 'Silver') echo 'secondary';
                                elseif ($row['badge'] == 'Platinum') echo 'info';
                                else echo 'primary';
                            ?>"><?php echo $row['badge']; ?></span>
                        <?php else: ?>
                            <span class="text-muted">None</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 10px;"><?php echo $row['release_date']; ?></td>
                    <td style="padding: 10px;">
                        <a href="edit_movie.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="delete_item.php?type=movie&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure? This will delete all associated shows.');">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                
            </tbody>
        </table>
            <div class="mt-3">
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
    </div>
    </div>

    <div id="noResultsMessage" class="text-center py-4" style="display: none;">
        <h5 class="text-muted"><i class="fas fa-film me-2"></i>No movies found matching your filters.</h5>
    </div>
</div>

<script>
function filterMovies() {
    const searchInput = document.getElementById('movieSearchAdmin').value.toLowerCase();
    const badgeFilter = document.getElementById('badgeFilter').value;
    const movieRows = document.querySelectorAll('.movie-row');
    let visibleCount = 0;

    movieRows.forEach(row => {
        const title = row.getAttribute('data-title');
        const badge = row.getAttribute('data-badge');
        
        // Check search match
        const matchesSearch = title.includes(searchInput);
        
        // Check badge filter
        let matchesBadge = true;
        if (badgeFilter !== 'all') {
            if (badgeFilter === '') {
                // Filter for movies with no badge
                matchesBadge = (badge === '' || badge === null);
            } else {
                matchesBadge = (badge === badgeFilter);
            }
        }
        
        // Show or hide row
        if (matchesSearch && matchesBadge) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    // Show/hide no results message
    const noResultsMsg = document.getElementById('noResultsMessage');
    const tableBody = document.getElementById('moviesTableBody');
    
    if (visibleCount === 0) {
        noResultsMsg.style.display = 'block';
        tableBody.parentElement.style.display = 'none';
    } else {
        noResultsMsg.style.display = 'none';
        tableBody.parentElement.style.display = 'table';
    }
}
</script>


