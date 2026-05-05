<?php
include_once '../includes/header.php';
check_login();

if (!isset($_POST['seats']) || empty($_POST['seats'])) {
    header("Location: " . BASE_URL);
    exit();
}

$seat_ids = $_POST['seats'];
$show_id = $_POST['show_id'];
$user_id = $_SESSION['user_id'];

// Fetch show details
$stmt = $conn->prepare("SELECT s.*, c.price, m.title, m.poster, s.show_date, s.show_time 
                        FROM shows s 
                        JOIN movies m ON s.movie_id = m.id 
                        JOIN categories c ON s.category_id = c.id 
                        WHERE s.id = ?");
$stmt->bind_param("i", $show_id);
$stmt->execute();
$show = $stmt->get_result()->fetch_assoc();

// Calculate total
$count = count($seat_ids);
$total_amount = $count * $show['price'];
$discount = 0;

// Fetch user DOB to check eligibility
$user_stmt = $conn->prepare("SELECT dob FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_res = $user_stmt->get_result()->fetch_assoc();

if (is_eligible_for_discount($user_res['dob'])) {
    $discount = $total_amount * 0.20; // 20% discount
}

$final_amount = $total_amount - $discount;

// Fetch seat numbers for display
$placeholders = implode(',', array_fill(0, $count, '?'));
$types = str_repeat('i', $count);
$seat_stmt = $conn->prepare("SELECT seat_number FROM seats WHERE id IN ($placeholders)");
$seat_stmt->bind_param($types, ...$seat_ids);
$seat_stmt->execute();
$seat_res = $seat_stmt->get_result();
$seat_numbers = [];
while ($row = $seat_res->fetch_assoc()) {
    $seat_numbers[] = $row['seat_number'];
}
?>

<?php
include_once '../includes/header.php';
check_login();

if (!isset($_POST['seats']) || empty($_POST['seats'])) {
    echo "<script>window.location.href = '" . BASE_URL . "';</script>";
    exit();
}

$seat_ids = $_POST['seats'];
$show_id = $_POST['show_id'];
$user_id = $_SESSION['user_id'];

// Fetch show details
$stmt = $conn->prepare("SELECT s.*, c.price, m.title, m.poster, s.show_date, s.show_time, m.genre, m.language, m.duration 
                        FROM shows s 
                        JOIN movies m ON s.movie_id = m.id 
                        JOIN categories c ON s.category_id = c.id 
                        WHERE s.id = ?");
$stmt->bind_param("i", $show_id);
$stmt->execute();
$show = $stmt->get_result()->fetch_assoc();

// Fetch seat numbers for display
$count = count($seat_ids);
$placeholders = implode(',', array_fill(0, $count, '?'));
$types = str_repeat('i', $count);
$seat_stmt = $conn->prepare("SELECT seat_number FROM seats WHERE id IN ($placeholders)");
$seat_stmt->bind_param($types, ...$seat_ids);
$seat_stmt->execute();
$seat_res = $seat_stmt->get_result();
$seat_numbers = [];
while ($row = $seat_res->fetch_assoc()) {
    $seat_numbers[] = $row['seat_number'];
}
$seat_string = implode(', ', $seat_numbers);

// Calculate total
$total_amount = $count * $show['price'];
$discount = 0;

// Fetch user DOB to check eligibility
$user_stmt = $conn->prepare("SELECT dob FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_res = $user_stmt->get_result()->fetch_assoc();

if (is_eligible_for_discount($user_res['dob'])) {
    $discount = $total_amount * 0.20; // 20% discount
}

$final_amount = $total_amount - $discount;
?>

<div class="container py-5">
    <h2 class="text-center mb-5 fw-bold text-uppercase"><i class="fas fa-shopping-cart text-warning me-3"></i>Complete Your Booking</h2>
    
    <div class="row g-5">
        <!-- Order Summary -->
        <div class="col-lg-5 order-lg-2">
            <div class="card bg-dark border-secondary shadow-lg h-100">
                <div class="card-header bg-black border-secondary">
                    <h4 class="mb-0 text-warning"><i class="fas fa-ticket-alt me-2"></i>Order Summary</h4>
                </div>
                <div class="card-body">
                    <?php
                        $poster = $show['poster'];
                        if (strpos($poster, 'http') !== 0) {
                            $poster = BASE_URL . $poster;
                        }
                    ?>
                    <div class="d-flex mb-4">
                        <img src="<?php echo $poster; ?>" class="rounded me-3" style="width: 80px; height: 120px; object-fit: cover;">
                        <div>
                            <h5 class="fw-bold mb-1"><?php echo $show['title']; ?></h5>
                            <p class="text-muted small mb-1"><?php echo $show['genre']; ?> | <?php echo $show['language']; ?></p>
                            <p class="text-muted small mb-0"><i class="far fa-clock me-1"></i> <?php echo $show['duration']; ?> mins</p>
                        </div>
                    </div>
                    
                    <ul class="list-group list-group-flush bg-transparent">
                        <li class="list-group-item bg-transparent text-light d-flex justify-content-between border-secondary px-0">
                            <span><i class="far fa-calendar-alt me-2 text-warning"></i>Date</span>
                            <strong><?php echo date('D, M d, Y', strtotime($show['show_date'])); ?></strong>
                        </li>
                        <li class="list-group-item bg-transparent text-light d-flex justify-content-between border-secondary px-0">
                            <span><i class="far fa-clock me-2 text-warning"></i>Time</span>
                            <strong><?php echo date('h:i A', strtotime($show['show_time'])); ?></strong>
                        </li>
                        <li class="list-group-item bg-transparent text-light d-flex justify-content-between border-secondary px-0">
                            <span><i class="fas fa-couch me-2 text-warning"></i>Seats (<?php echo $count; ?>)</span>
                            <span class="text-break text-end" style="max-width: 50%;"><?php echo $seat_string; ?></span>
                        </li>
                    </ul>
                    
                    <hr class="border-secondary my-4">
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Subtotal</span>
                        <span>Rs <?php echo number_format($total_amount, 2); ?></span>
                    </div>
                    <?php if ($discount > 0): ?>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span><i class="fas fa-tag me-1"></i>Discount (Age < 18)</span>
                        <span>-Rs <?php echo number_format($discount, 2); ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between mt-3 pt-3 border-top border-secondary">
                        <span class="h4 fw-bold">Total</span>
                        <span class="h4 fw-bold text-warning">Rs <?php echo number_format($final_amount, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Details -->
        <div class="col-lg-7 order-lg-1">
            <div class="card bg-gray-900 border-0 shadow-lg" style="background-color: #1a1a1a;">
                <div class="card-body p-4 p-md-5">
                    <h4 class="mb-4 fw-bold"><i class="far fa-credit-card me-2 text-warning"></i>Payment Details</h4>
                    
                    <form action="process_payment.php" method="POST" id="paymentForm">
                        <input type="hidden" name="show_id" value="<?php echo $show_id; ?>">
                        <input type="hidden" name="total_amount" value="<?php echo $total_amount; ?>">
                        <input type="hidden" name="discount" value="<?php echo $discount; ?>">
                        <input type="hidden" name="final_amount" value="<?php echo $final_amount; ?>">
                        <?php foreach ($seat_ids as $id): ?>
                            <input type="hidden" name="seats[]" value="<?php echo $id; ?>">
                        <?php endforeach; ?>

                        <div class="mb-4">
                            <label class="form-label text-secondary small text-uppercase">Cardholder Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary text-secondary"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control bg-dark border-secondary text-light" placeholder="John Doe" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label text-secondary small text-uppercase">Card Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary text-secondary"><i class="fas fa-credit-card"></i></span>
                                <input type="text" class="form-control bg-dark border-secondary text-light" placeholder="0000 0000 0000 0000" maxlength="19" id="cardNumber" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-secondary small text-uppercase">Expiry Date</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="fas fa-calendar"></i></span>
                                    <input type="text" class="form-control bg-dark border-secondary text-light" placeholder="MM/YY" maxlength="5" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-secondary small text-uppercase">CVV</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control bg-dark border-secondary text-light" placeholder="123" maxlength="3" required>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                             <div class="form-check p-3 border border-secondary rounded bg-dark mb-4">
                                <input class="form-check-input" type="radio" name="payment_method" id="demoPay" value="demo" checked>
                                <label class="form-check-label d-flex justify-content-between align-items-center w-100" for="demoPay">
                                    <span>
                                        <i class="fas fa-laptop-code me-2 text-info"></i>Demo Payment
                                        <small class="d-block text-secondary">Mock transaction for testing</small>
                                    </span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-warning w-100 py-3 fw-bold rounded-pill text-dark shadow-sm hover-lift">
                            Pay Rs <?php echo number_format($final_amount, 2); ?> <i class="fas fa-check-circle ms-2"></i>
                        </button>
                        
                        <p class="text-center mt-3 text-secondary small">
                            <i class="fas fa-shield-alt me-1"></i> Secure Encrypted Transaction
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Simple Card Formatting
    document.getElementById('cardNumber').addEventListener('input', function (e) {
        e.target.value = e.target.value.replace(/[^\d]/g, '').replace(/(.{4})/g, '$1 ').trim();
    });
</script>

<?php include_once '../includes/footer.php'; ?>
