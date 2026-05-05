<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
check_login();

include_once '../includes/header.php';

if (!isset($_GET['booking_id'])) {
    echo "<script>window.location.href = '" . BASE_URL . "';</script>";
    exit();
}

$booking_id = $_GET['booking_id'];
$user_id = $_SESSION['user_id'];

// Fetch booking details
$sql = "SELECT b.*, m.title, m.poster, s.show_date, s.show_time, u.name as user_name, u.email, c.name as category 
        FROM bookings b 
        JOIN shows s ON b.show_id = s.id 
        JOIN movies m ON s.movie_id = m.id 
        JOIN users u ON b.user_id = u.id 
        JOIN categories c ON s.category_id = c.id
        WHERE b.id = ? AND b.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();
$booking_res = $stmt->get_result();

if ($booking_res->num_rows == 0) {
    echo "<div class='container py-5 text-center'><h3>Ticket not found.</h3></div>";
    include_once '../includes/footer.php';
    exit();
}

$booking = $booking_res->fetch_assoc();

// Fetch seats
$seat_sql = "SELECT s.seat_number FROM booking_seats bs JOIN seats s ON bs.seat_id = s.id WHERE bs.booking_id = ?";
$seat_stmt = $conn->prepare($seat_sql);
$seat_stmt->bind_param("i", $booking_id);
$seat_stmt->execute();
$seat_res = $seat_stmt->get_result();
$seats = [];
while ($row = $seat_res->fetch_assoc()) {
    $seats[] = $row['seat_number'];
}
?>

<div class="container py-5">
    <div class="ticket-wrapper mx-auto" style="max-width: 800px;">
        <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
            <div class="row g-0">
                <!-- Poster Side -->
                <div class="col-md-4 bg-black d-none d-md-block position-relative">
                    <?php
                    $poster = $booking['poster'];
                    if (strpos($poster, 'http') !== 0) {
                        $poster = BASE_URL . $poster;
                    }
                    ?>
                    <img src="<?php echo $poster; ?>" class="w-100 h-100" style="object-fit: cover; opacity: 0.8;">
                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to right, rgba(0,0,0,0.3), #121212);"></div>
                </div>

                <!-- Ticket Details -->
                <div class="col-md-8 bg-white text-dark">
                    <div class="card-body p-4 p-lg-5 position-relative">
                        <!-- Perforation Line for visual -->
                        <div class="perforation-left d-none d-md-block"></div>

                        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                            <h3 class="fw-bold text-uppercase m-0">Movie Ticket</h3>
                            <div class="text-end">
                                <small class="text-muted d-block">Booking ID</small>
                                <span class="fw-bold fs-5">#<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></span>
                            </div>
                        </div>

                        <h2 class="display-6 fw-bold mb-3"><?php echo $booking['title']; ?></h2>
                        <div class="d-flex align-items-center gap-2 mb-3 p-2 rounded" style="background:#f8f9fa;">
                            <div style="width:36px; height:36px; border-radius:50%; background:linear-gradient(135deg,#1F3864,#2E5090); display:flex; align-items:center; justify-content:center; font-weight:bold; color:#FFB400; font-size:1rem; flex-shrink:0;">
                                <?php echo strtoupper(substr($booking['user_name'], 0, 1)); ?>
                            </div>
                            <div>
                                <div class="fw-bold" style="font-size:0.88rem;"><?php echo htmlspecialchars($booking['user_name']); ?></div>
                                <div class="text-muted" style="font-size:0.75rem;"><?php echo htmlspecialchars($booking['email']); ?></div>
                            </div>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <small class="text-muted text-uppercase fw-bold">Date</small>
                                <p class="fs-5 fw-bold mb-0"><?php echo date('D, M d', strtotime($booking['show_date'])); ?></p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted text-uppercase fw-bold">Time</small>
                                <p class="fs-5 fw-bold mb-0"><?php echo date('h:i A', strtotime($booking['show_time'])); ?></p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted text-uppercase fw-bold">Screen</small>
                                <p class="fs-5 fw-bold mb-0"><?php echo $booking['category']; ?></p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted text-uppercase fw-bold">Seats</small>
                                <p class="fs-5 fw-bold mb-0 text-break"><?php echo implode(', ', $seats); ?></p>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-end mt-4 pt-3 border-top">
                            <div class="d-print-none">
                                <button onclick="window.print()" class="btn btn-outline-dark btn-sm rounded-pill px-3"><i class="fas fa-print me-2"></i>Print</button>
                                <button id="download-pdf" class="btn btn-outline-primary btn-sm rounded-pill px-3 ms-2"><i class="fas fa-file-download me-2"></i>Download PDF</button>
                                <a href="dashboard.php" class="btn btn-warning btn-sm rounded-pill px-3 ms-2">Finish</a>
                            </div>
                            <div class="text-end">
                                <!-- QR Code -->
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=BOOKING-<?php echo $booking['id']; ?>" alt="QR" style="width: 80px;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Invoice / Bill Section -->
    <div class="ticket-wrapper mx-auto mt-4" style="max-width: 800px;">
        <div class="card border-0 shadow-lg bg-white text-dark">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 fw-bold"><i class="fas fa-file-invoice-dollar me-2"></i>Payment Invoice</h5>
            </div>
            <div class="card-body p-4">
                <div class="row mb-4">
                    <div class="col-6">
                        <h4 class="fw-bold">MovieBook Pro</h4>
                        <p class="text-muted small mb-0">123 Cinema Street</p>
                        <p class="text-muted small mb-0">Cityville, ST 12345</p>
                        <div class="mt-3 p-2 rounded" style="background:#f8f9fa; border-left: 3px solid #FFB400;">
                            <p class="mb-0 small"><strong>Billed To:</strong></p>
                            <p class="mb-0 fw-bold"><?php echo htmlspecialchars($booking['user_name']); ?></p>
                            <p class="mb-0 text-muted small"><?php echo htmlspecialchars($booking['email']); ?></p>
                        </div>
                    </div>

                    <div class="col-6 text-end">
                        <p class="mb-1"><strong>Invoice #:</strong> INV-<?php echo $booking['id']; ?></p>
                        <p class="mb-1"><strong>Date:</strong> <?php echo date('M d, Y'); ?></p>
                        <p class="mb-0"><strong>Transaction ID:</strong> <?php echo $booking['transaction_id'] ?? 'N/A'; ?></p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Description</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Movie Ticket: <?php echo $booking['title']; ?> (<?php echo $booking['category']; ?>)</td>
                                <td class="text-center"><?php echo count($seats); ?></td>
                                <td class="text-end">Rs <?php echo number_format($booking['total_amount'] / count($seats), 2); ?></td>
                                <td class="text-end">Rs <?php echo number_format($booking['total_amount'], 2); ?></td>
                            </tr>
                            <?php if ($booking['discount'] > 0): ?>
                                <tr class="text-success">
                                    <td colspan="3" class="text-end fw-bold">Discount (20%)</td>
                                    <td class="text-end fw-bold">-Rs <?php echo number_format($booking['discount'], 2); ?></td>
                                </tr>
                            <?php endif; ?>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Grand Total</td>
                                <td class="text-end fw-bold text-dark">Rs <?php echo number_format($booking['final_amount'], 2); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="text-center mt-4">
                    <p class="text-muted small">Thank you for your purchase!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .perforation-left {
        position: absolute;
        left: -10px;
        top: 10px;
        bottom: 10px;
        width: 20px;
        border-right: 2px dashed #ccc;
        z-index: 10;
    }

    @media print {
        body * {
            visibility: hidden;
        }

        .ticket-wrapper,
        .ticket-wrapper * {
            visibility: visible;
        }

        .ticket-wrapper {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            transform: none;
        }

        .d-print-none {
            display: none !important;
        }

        .bg-black,
        .bg-dark {
            background-color: #000 !important;
            color: #fff !important;
        }
    }
</style>

<!-- html2pdf.js CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
    document.getElementById('download-pdf').addEventListener('click', function() {
        const element = document.querySelector('.ticket-wrapper.mt-4 .card'); // Select full invoice card
        const opt = {
            margin: [8, 8, 8, 8],
            filename: 'MovieBook_Invoice_<?php echo $booking_id; ?>.pdf',
            image: {
                type: 'jpeg',
                quality: 0.98
            },
            html2canvas: {
                scale: 2,
                useCORS: true,
                scrollY: 0
            },
            jsPDF: {
                unit: 'mm',
                format: 'a4',
                orientation: 'portrait'
            }
        };
        html2pdf().set(opt).from(element).save();
    });
</script>

<?php include_once '../includes/footer.php'; ?>