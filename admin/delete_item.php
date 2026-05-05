<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
// Need session start for check_login
check_login();
is_admin();

if (isset($_GET['type']) && isset($_GET['id'])) {
    $type = $_GET['type'];
    $id = (int)$_GET['id'];

    if ($type === 'movie') {
        // Delete related shows first (or rely on CASCADE if setup, but safe manual delete)
        $conn->query("DELETE FROM shows WHERE movie_id = $id");
        $stmt = $conn->prepare("DELETE FROM movies WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            header("Location: movies.php?msg=deleted");
            exit();
        } else {
            die("Error deleting movie: " . $conn->error);
        }
    } elseif ($type === 'show') {
        $stmt = $conn->prepare("DELETE FROM shows WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            header("Location: shows.php?msg=deleted");
            exit();
        } else {
             die("Error deleting show: " . $conn->error);
        }
    } elseif ($type === 'user') {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            header("Location: users.php?msg=deleted");
            exit();
        } else {
             die("Error deleting user: " . $conn->error);
        }
    } elseif ($type === 'category') {
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            header("Location: categories.php?msg=deleted");
            exit();
        } else {
             die("Error deleting category: " . $conn->error);
        }
    }
}

header("Location: dashboard.php");
exit();
?>
