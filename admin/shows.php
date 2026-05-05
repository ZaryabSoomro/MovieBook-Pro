<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
check_login();
is_admin();

include_once '../includes/header.php';

$sql = "SELECT s.id, m.title, c.name as category, s.show_date, s.show_time, s.total_seats 
        FROM shows s 
        JOIN movies m ON s.movie_id = m.id 
        JOIN categories c ON s.category_id = c.id 
        ORDER BY s.show_date desc";
$result = $conn->query($sql);
?>

<div class="container mt-20">
    <div style="display: flex; justify-content: space-between; align-items: center; mb-20">
        <h2>Manage Shows</h2>
        <a href="add_show.php" class="btn btn-primary">Add New Show</a>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert alert-success">Showtime deleted successfully.</div>
    <?php endif; ?>

    <table style="width: 100%; border-collapse: collapse; margin-top: 20px; background: #222;">
        <thead>
            <tr style="background: #333; text-align: left;">
                <th style="padding: 10px;">ID</th>
                <th style="padding: 10px;">Movie</th>
                <th style="padding: 10px;">Category</th>
                <th style="padding: 10px;">Date</th>
                <th style="padding: 10px;">Time</th>
                <th style="padding: 10px;">Seats</th>
                <th style="padding: 10px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr style="border-bottom: 1px solid #444;">
                <td style="padding: 10px;"><?php echo $row['id']; ?></td>
                <td style="padding: 10px; font-weight: bold;"><?php echo $row['title']; ?></td>
                <td style="padding: 10px;"><?php echo $row['category']; ?></td>
                <td style="padding: 10px;"><?php echo $row['show_date']; ?></td>
                <td style="padding: 10px;"><?php echo $row['show_time']; ?></td>
                <td style="padding: 10px;"><?php echo $row['total_seats']; ?></td>
<td style="padding: 10px;">
    <a href="edit_show.php?id=<?php echo $row['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.8em; background: #007bff;">Edit</a>
    <a href="delete_item.php?type=show&id=<?php echo $row['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.8em; background: #dc3545;" onclick="return confirm('Are you sure you want to delete this show?');">Delete</a>
</td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
        <div class="mt-3">
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
    </div>
</div>


