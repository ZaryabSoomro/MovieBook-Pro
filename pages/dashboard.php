<?php
include_once '../includes/header.php';
check_login();

$user_id = $_SESSION['user_id'];

// Fetch booking history
$sql = "SELECT b.*, m.title, s.show_date, s.show_time 
        FROM bookings b 
        JOIN shows s ON b.show_id = s.id 
        JOIN movies m ON s.movie_id = m.id 
        WHERE b.user_id = ? 
        ORDER BY b.booking_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php
// Determine active page for sidebar (simplified logic)
$current_page = 'dashboard';
?>

<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div class="bg-black border-end border-secondary" id="sidebar-wrapper" style="width: 250px; min-height: 100vh;">
        <div class="sidebar-heading text-center py-4 primary-text fs-4 fw-bold text-uppercase border-bottom border-secondary">
            <div class="mb-2">
                <?php if (!empty($_SESSION['profile_photo']) && file_exists('../' . $_SESSION['profile_photo'])): ?>
                    <img src="<?php echo BASE_URL . $_SESSION['profile_photo']; ?>" alt="Profile" class="rounded-circle" style="width: 60px; height: 60px; object-fit: cover; border: 2px solid #ffc107;">
                <?php else: ?>
                    <i class="fas fa-user-circle" style="font-size: 3rem;"></i>
                <?php endif; ?>
            </div>
            My Account
        </div>
        <div class="list-group list-group-flush my-3">
            <a href="dashboard.php" class="list-group-item list-group-item-action bg-transparent text-warning border-0 fw-bold">
                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
            </a>
            <a href="profile.php" class="list-group-item list-group-item-action bg-transparent text-secondary border-0 fw-bold">
                <i class="fas fa-user me-2"></i>Profile
            </a>
            <a href="logout.php" class="list-group-item list-group-item-action bg-transparent text-danger border-0 fw-bold mt-5">
                <i class="fas fa-power-off me-2"></i>Logout
            </a>
        </div>
    </div>
    <!-- /#sidebar-wrapper -->

    <!-- Page Content -->
    <div id="page-content-wrapper" class="w-100">
        <div class="container-fluid px-4 py-5">
            <h2 class="fs-2 mb-4">Welcome back, <span class="text-warning"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span></h2>
            
            <!-- Items Stats -->
            <div class="row g-3 my-2">
                <div class="col-md-4">
                    <div class="p-3 bg-dark shadow-sm d-flex justify-content-around align-items-center rounded">
                        <div>
                            <h3 class="fs-2"><?php echo $result->num_rows; ?></h3>
                            <p class="fs-5 text-secondary">Total Bookings</p>
                        </div>
                        <i class="fas fa-ticket-alt fs-1 text-warning border rounded-full secondary-bg p-3"></i>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-3 bg-dark shadow-sm d-flex justify-content-around align-items-center rounded">
                        <div>
                            <?php 
                            // Calculate total spent (simple loop since query result is needed later, normally separate query)
                            // Re-query or seek to 0 later
                            $total_spent = 0;
                            while($row = $result->fetch_assoc()) {
                                $total_spent += $row['final_amount'];
                            }
                            $result->data_seek(0); // Reset pointer
                            ?>
                            <h3 class="fs-2">₨ <?php echo number_format($total_spent, 2); ?></h3>
                            <p class="fs-5 text-secondary">Total Spent</p>
                        </div>
                        <i class="fas fa-wallet fs-1 text-success border rounded-full secondary-bg p-3"></i>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-3 bg-dark shadow-sm d-flex justify-content-around align-items-center rounded">
                        <div>
                            <h3 class="fs-2">Gold</h3>
                            <p class="fs-5 text-secondary">Member Status</p>
                        </div>
                        <i class="fas fa-crown fs-1 text-warning border rounded-full secondary-bg p-3"></i>
                    </div>
                </div>
            </div>

            <div class="row my-5">
                <h3 class="fs-4 mb-3">Recent Bookings</h3>
                <div class="col">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover rounded shadow-sm">
                            <thead>
                                <tr>
                                    <th scope="col" width="50">#</th>
                                    <th scope="col">Movie</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <th scope="row"><?php echo $row['id']; ?></th>
                                        <td><?php echo $row['title']; ?></td>
                                        <td><?php echo date('M d, Y h:i A', strtotime($row['show_date'] . ' ' . $row['show_time'])); ?></td>
                                        <td>₨ <?php echo number_format($row['final_amount'], 2); ?></td>
                                        <td>
                                            <?php if($row['payment_status'] == 'success'): ?>
                                                <span class="badge bg-success">Success</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Pending</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="ticket.php?booking_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning">View Ticket</a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4">No bookings found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php include_once '../includes/footer.php'; ?>
