<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';

check_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . BASE_URL);
    exit();
}

$user_id = $_SESSION['user_id'];
$show_id = $_POST['show_id'];
$amount = $_POST['total_amount'];
$discount = $_POST['discount'];
$final_amount = $_POST['final_amount'];
$payment_method = $_POST['payment_method'];
$seat_ids = $_POST['seats'];

// Simulate Payment Handling
$status = 'pending';
$transaction_id = 'TXNX_' . time() . '_' . rand(1000, 9999);

if ($payment_method === 'demo') {
    // Demo always succeeds
    $status = 'success';
} else {
    // Mock Stripe logic (just success for now)
    $status = 'success';
}

if ($status === 'success') {
    // Start Transaction
    $conn->begin_transaction();

    try {
        // 1. Create Booking
        $booking_sql = "INSERT INTO bookings (user_id, show_id, total_amount, discount, final_amount, payment_status, payment_method, transaction_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($booking_sql);
        $stmt->bind_param("iidddsss", $user_id, $show_id, $amount, $discount, $final_amount, $status, $payment_method, $transaction_id);
        $stmt->execute();
        $booking_id = $conn->insert_id;

        // 2. Book Seats
        $seat_booking_sql = "INSERT INTO booking_seats (booking_id, seat_id) VALUES (?, ?)";
        $seat_bookings_stmt = $conn->prepare($seat_booking_sql);
        
        $update_seat_sql = "UPDATE seats SET is_booked = 1, booked_by = ?, booked_at = NOW() WHERE id = ?";
        $update_seat_stmt = $conn->prepare($update_seat_sql);

        foreach ($seat_ids as $seat_id) {
            // Insert into booking_seats
            $seat_bookings_stmt->bind_param("ii", $booking_id, $seat_id);
            $seat_bookings_stmt->execute();

            // Update seats table
            $update_seat_stmt->bind_param("ii", $user_id, $seat_id);
            $update_seat_stmt->execute();
        }

        // 3. Log Payment (Optional table)
        // Table `payments` exists in requirements
        $payment_sql = "INSERT INTO payments (booking_id, amount, status, gateway_response) VALUES (?, ?, ?, ?)";
        $payment_stmt = $conn->prepare($payment_sql);
        $response = "Mock Success";
        $payment_stmt->bind_param("idss", $booking_id, $final_amount, $status, $response);
        $payment_stmt->execute();

        $conn->commit();
        
        header("Location: ticket.php?booking_id=" . $booking_id);
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        die("Booking failed: " . $e->getMessage());
    }
} else {
    echo "Payment Failed.";
}
?>
