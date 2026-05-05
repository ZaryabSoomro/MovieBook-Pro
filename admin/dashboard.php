<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
check_login();
is_admin();

include_once '../includes/header.php';

// Fetch stats
$total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(final_amount) as total FROM bookings WHERE payment_status = 'success'")->fetch_assoc()['total'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_movies = $conn->query("SELECT COUNT(*) as count FROM movies")->fetch_assoc()['count'];

// Recent Bookings
$recent_bookings = $conn->query("SELECT b.id, u.name, b.final_amount, b.booking_date, b.payment_status 
                                 FROM bookings b 
                                 JOIN users u ON b.user_id = u.id 
                                 ORDER BY b.booking_date ASC LIMIT 5");
?>

<div class="container mt-20">
    <h1 class="text-center mb-20" style="color: var(--primary-color);">Admin Dashboard</h1>
    
    <div style="display: flex; gap: 20px; text-align: center; margin-bottom: 40px;">
        <div style="flex: 1; background: #222; padding: 20px; border-radius: 8px;">
            <h3>Total Revenue</h3>
            <p style="font-size: 2em; color: #4bb543;">₨ <?php echo number_format($total_revenue ?? 0, 2); ?></p>
        </div>
        <div style="flex: 1; background: #222; padding: 20px; border-radius: 8px;">
            <h3>Total Bookings</h3>
            <p style="font-size: 2em;"><?php echo $total_bookings; ?></p>
        </div>
        <div style="flex: 1; background: #222; padding: 20px; border-radius: 8px;">
            <h3>Total Users</h3>
            <p style="font-size: 2em;"><?php echo $total_users; ?></p>
        </div>
        <div style="flex: 1; background: #222; padding: 20px; border-radius: 8px;">
            <h3>Movies</h3>
            <p style="font-size: 2em;"><?php echo $total_movies; ?></p>
        </div>
    </div>
    
    <div style="display: flex; gap: 40px;">
        <div style="flex: 2;">
            <h3>Recent Bookings</h3>
            <table style="width: 100%; border-collapse: collapse; margin-top: 20px; background: #222;">
                <thead>
                    <tr style="background: #333; text-align: left;">
                        <th style="padding: 10px;">ID</th>
                        <th style="padding: 10px;">User</th>
                        <th style="padding: 10px;">Amount</th>
                        <th style="padding: 10px;">Date</th>
                        <th style="padding: 10px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $recent_bookings->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid #444;">
                        <td style="padding: 10px;">#<?php echo $row['id']; ?></td>
                        <td style="padding: 10px;"><?php echo $row['name']; ?></td>
                        <td style="padding: 10px;">₨ <?php echo number_format($row['final_amount'], 2); ?></td>
                        <td style="padding: 10px;"><?php echo date('M d, Y', strtotime($row['booking_date'])); ?></td>
                        <td style="padding: 10px; color: <?php echo $row['payment_status'] == 'success' ? '#4bb543' : 'red'; ?>;">
                            <?php echo $row['payment_status']; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <div style="flex: 1;">
            <h3>Quick Actions</h3>
            <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 20px;">
                <a href="movies.php" class="btn btn-primary btn-block">Manage Movies</a>
                <a href="shows.php" class="btn btn-primary btn-block">Manage Shows</a>
                <a href="categories.php" class="btn btn-primary btn-block">Manage Categories</a>
                <a href="users.php" class="btn btn-primary btn-block">Manage Users</a>
            </div>
        </div>
    </div>
</div>


