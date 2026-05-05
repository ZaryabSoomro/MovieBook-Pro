<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
check_login();
is_admin();

include_once '../includes/header.php';

$result = $conn->query("SELECT * FROM categories ORDER BY price ASC");
?>

<div class="container mt-20">
    <div style="display: flex; justify-content: space-between; align-items: center; mb-20">
        <h2>Manage Screen Categories</h2>
        <a href="add_category.php" class="btn btn-primary">Add New Category</a>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert alert-success">Category deleted successfully.</div>
    <?php endif; ?>

    <table style="width: 100%; border-collapse: collapse; margin-top: 20px; background: #222;">
        <thead>
            <tr style="background: #333; text-align: left;">
                <th style="padding: 10px;">ID</th>
                <th style="padding: 10px;">Name</th>
                <th style="padding: 10px;">Price (₨)</th>
                <th style="padding: 10px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr style="border-bottom: 1px solid #444;">
                <td style="padding: 10px;"><?php echo $row['id']; ?></td>
                <td style="padding: 10px; font-weight: bold;"><?php echo $row['name']; ?></td>
                <td style="padding: 10px; color: #f1c40f;">₨ <?php echo number_format($row['price'], 2); ?></td>
                <td style="padding: 10px;">
                    <a href="edit_category.php?id=<?php echo $row['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.8em; background: #007bff;">Edit</a>
                    <a href="delete_item.php?type=category&id=<?php echo $row['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.8em; background: #dc3545;" onclick="return confirm('Are you sure? Deleting this might affect shows using it.');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    
    <div class="mt-3">
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
    </div>
</div>


