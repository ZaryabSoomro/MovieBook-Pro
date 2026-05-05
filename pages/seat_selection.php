<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
check_login();

include_once '../includes/header.php';

if (!isset($_GET['show_id'])) {
    echo "<script>window.location.href = '" . BASE_URL . "';</script>";
    exit();
}

$show_id = $_GET['show_id'];

// Fetch show and movie details
$stmt = $conn->prepare("SELECT s.*, m.title, m.poster, c.name as category_name, c.price 
                        FROM shows s 
                        JOIN movies m ON s.movie_id = m.id 
                        JOIN categories c ON s.category_id = c.id 
                        WHERE s.id = ?");
$stmt->bind_param("i", $show_id);
$stmt->execute();
$show_result = $stmt->get_result();

if ($show_result->num_rows == 0) {
    echo "<div class='container text-center py-5'><h3>Show not found.</h3></div>";
    include_once '../includes/footer.php';
    exit();
}

$show = $show_result->fetch_assoc();

// Fetch seats
$seat_stmt = $conn->prepare("SELECT * FROM seats WHERE show_id = ? ORDER BY id");
$seat_stmt->bind_param("i", $show_id);
$seat_stmt->execute();
$seats_result = $seat_stmt->get_result();
$seats = [];
while ($row = $seats_result->fetch_assoc()) {
    $seats[] = $row;
}

// Auto-generate seats if missing (Demo logic)
if (empty($seats)) {
    $total_seats = $show['total_seats'];
    $cols = 10; // Fixed columns for grid
    $rows = ceil($total_seats / $cols);
    
    $insert_sql = "INSERT INTO seats (show_id, seat_number, is_booked) VALUES (?, ?, 0)";
    $insert_stmt = $conn->prepare($insert_sql);
    
    for ($i = 0; $i < $rows; $i++) {
        for ($j = 1; $j <= $cols; $j++) {
            $seat_num = chr(65 + $i) . $j;
            if (count($seats) < $total_seats) {
                 $insert_stmt->bind_param("is", $show_id, $seat_num);
                 $insert_stmt->execute();
                 $seats[] = ['id' => $conn->insert_id, 'seat_number' => $seat_num, 'is_booked' => 0];
            }
        }
    }
}
?>

<div class="container py-4 mb-5">
    <div class="row">
        <div class="col-md-8 mx-auto text-center">
            <h2 class="fw-bold mb-1"><?php echo $show['title']; ?></h2>
            <p class="text-secondary mb-4">
                <span class="badge bg-warning text-dark me-2"><?php echo $show['category_name']; ?></span>
                <?php echo date('D, M d, h:i A', strtotime($show['show_date'] . ' ' . $show['show_time'])); ?>
            </p>

            <!-- Screen Visual -->
            <div class="screen-container mb-5">
                <div class="screen-visual"></div>
                <p class="text-muted small mt-2">SCREEN</p>
            </div>

            <!-- Seat Grid -->
            <form action="checkout.php" method="POST" id="seatForm">
                <input type="hidden" name="show_id" value="<?php echo $show_id; ?>">
                
                <div class="seat-grid-container d-flex justify-content-center">
                    <div class="seat-grid">
                        <?php foreach ($seats as $seat): ?>
                            <div class="seat-wrapper">
                                <input type="checkbox" name="seats[]" 
                                       id="seat-<?php echo $seat['id']; ?>" 
                                       value="<?php echo $seat['id']; ?>" 
                                       class="seat-checkbox"
                                       <?php echo $seat['is_booked'] ? 'disabled' : ''; ?>>
                                <label for="seat-<?php echo $seat['id']; ?>" 
                                       class="seat-label <?php echo $seat['is_booked'] ? 'booked' : ''; ?>"
                                       title="Seat <?php echo $seat['seat_number']; ?>">
                                    <span class="seat-number small"><?php echo $seat['seat_number']; ?></span>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Legend -->
                <div class="d-flex justify-content-center gap-4 mt-4 mb-5">
                    <div class="d-flex align-items-center">
                        <div class="seat-example available me-2"></div>
                        <span class="small text-secondary">Available</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="seat-example selected me-2"></div>
                        <span class="small text-secondary">Selected</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="seat-example booked me-2"></div>
                        <span class="small text-secondary">Booked</span>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Sticky Bottom Bar -->
<div class="fixed-bottom bg-dark border-top border-secondary py-3 px-4 shadow-lg slide-up-enter">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <span class="text-secondary small d-block">Total Price</span>
                <span class="h4 fw-bold text-warning mb-0" id="totalPrice"> 0.00</span>
                <span class="text-secondary small ms-2" id="seatCount">(0 seats)</span>
            </div>
            <button class="btn btn-primary rounded-pill px-4" id="bookBtn" disabled onclick="document.getElementById('seatForm').submit()">
                Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </div>
    </div>
</div>

<style>
/* Seat Selection Styles */
.screen-visual {
    height: 60px;
    width: 100%; /* Or fixed width if container is fixed */
    max-width: 500px; /* Limit width */
    margin: 0 auto;
    background: linear-gradient(to bottom, rgba(255, 255, 255, 0.1), transparent);
    transform: perspective(600px) rotateX(-20deg) scale(0.8);
    box-shadow: 0 50px 30px -20px rgba(255, 255, 255, 0.1);
    border-radius: 50% 50% 0 0 / 20px 20px 0 0;
    border-top: 3px solid rgba(255,255,255,0.2);
}

.seat-grid {
    display: grid;
    grid-template-columns: repeat(10, 1fr);
    gap: 10px;
    max-width: 500px; /* Constrain width */
}

.seat-wrapper {
    position: relative;
}

.seat-checkbox {
    display: none;
}

.seat-label {
    width: 35px;
    height: 35px;
    background-color: #2c3e50; /* Standard seat color */
    border-radius: 8px 8px 12px 12px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    border-bottom: 3px solid #1a252f;
}

.seat-label:hover:not(.booked) {
    background-color: #34495e;
    transform: scale(1.1);
}

.seat-checkbox:checked + .seat-label {
    background-color: var(--primary-color);
    color: #000;
    border-bottom-color: var(--primary-hover);
    box-shadow: 0 0 10px rgba(241, 196, 15, 0.4);
    transform: translateY(-2px);
}

.seat-label.booked {
    background-color: #c0392b;
    border-bottom-color: #922b21;
    cursor: not-allowed;
    opacity: 0.6;
}

.seat-number {
    font-size: 0.6em;
    font-weight: bold;
    opacity: 0.7;
}

/* Legend Examples */
.seat-example {
    width: 20px;
    height: 20px;
    border-radius: 4px;
}
.seat-example.available { background-color: #2c3e50; }
.seat-example.selected { background-color: var(--primary-color); }
.seat-example.booked { background-color: #c0392b; }

/* Sticky Bar Animation */
.slide-up-enter {
    animation: slideUp 0.5s ease-out;
}
@keyframes slideUp {
    from { transform: translateY(100%); }
    to { transform: translateY(0); }
}

@media (max-width: 576px) {
    .seat-grid {
        gap: 6px;
    }
    .seat-label {
        width: 25px;
        height: 25px;
    }
}
</style>

<script>
const seatCheckboxes = document.querySelectorAll('.seat-checkbox');
const totalDisplay = document.getElementById('totalPrice');
const countDisplay = document.getElementById('seatCount');
const bookBtn = document.getElementById('bookBtn');
const pricePerSeat = <?php echo $show['price']; ?>;

seatCheckboxes.forEach(checkbox => {
    checkbox.addEventListener('change', updateSelection);
});

function updateSelection() {
    const selectedSeats = document.querySelectorAll('.seat-checkbox:checked');
    const count = selectedSeats.length;
    const total = count * pricePerSeat;
    
    totalDisplay.innerText = 'Rs ' + total.toFixed(2);
    countDisplay.innerText = '(' + count + ' seats)';
    
    if (count > 0) {
        bookBtn.disabled = false;
    } else {
        bookBtn.disabled = true;
    }
}
</script>

<?php 
// No footer include here to avoid sticky button overlap, OR add padding-bottom to body
// But we want the scripts from footer. Let's include it but hide the visual footer or add styling.
// We'll just manually include scripts if needed, or stick with footer and add margin.
?>
<div style="height: 100px;"></div> <!-- Spacer for sticky footer -->
<?php include_once '../includes/footer.php'; ?>
