<?php
// Quick test to check if badge column exists
include_once 'includes/config.php';

// Try to select badge column
$result = $conn->query("SELECT id, title, badge FROM movies LIMIT 1");

if (!$result) {
    echo "ERROR: Badge column does NOT exist in movies table!\n";
    echo "Error: " . $conn->error . "\n\n";
    echo "You need to run this SQL command in phpMyAdmin:\n";
    echo "ALTER TABLE movies ADD COLUMN badge VARCHAR(50) DEFAULT NULL;\n";
} else {
    echo "SUCCESS: Badge column exists!\n";
    $row = $result->fetch_assoc();
    if ($row) {
        echo "Sample movie: " . $row['title'] . "\n";
        echo "Badge value: " . ($row['badge'] ?? 'NULL') . "\n";
    }
}
?>
