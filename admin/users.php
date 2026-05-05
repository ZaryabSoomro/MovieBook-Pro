<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
check_login();
is_admin();

include_once '../includes/header.php';

$result = $conn->query("SELECT * FROM users ORDER BY id ASC");
?>

<div class="container mt-20">
    <div style="display: flex; justify-content: space-between; align-items: center; mb-20">
        <h2>Manage Users</h2>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert alert-success">User deleted successfully.</div>
    <?php endif; ?>

    <table style="width: 100%; border-collapse: collapse; margin-top: 20px; background: #222;">
        <thead>
            <tr style="background: #333; text-align: left;">
                <th style="padding: 10px;">ID</th>
                <th style="padding: 10px;">Name</th>
                <th style="padding: 10px;">Email</th>
                <th style="padding: 10px;">Joined</th>
                <th style="padding: 10px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr style="border-bottom: 1px solid #444;">
                <td style="padding: 10px;"><?php echo $row['id']; ?></td>
                <td style="padding: 10px; font-weight: bold;"><?php echo $row['name']; ?></td>
                <td style="padding: 10px;"><?php echo $row['email']; ?></td>
                <td style="padding: 10px;"><?php echo date('M d, Y', strtotime($row['created_at'] ?? 'now')); ?></td>
                <td style="padding: 10px;">
                    <?php if ($row['email'] !== 'admin@moviebook.com'): ?>
                        <a href="delete_item.php?type=user&id=<?php echo $row['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.8em; background: #dc3545;" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Admin</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
        <div class="mt-3">
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
    </div>
</div>


