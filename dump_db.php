<?php
include_once 'includes/config.php';
$res = $conn->query("SELECT id, title, trailer_url FROM movies");
$output = "DATABASE CONTENT DUMP\n";
$output .= "=====================\n";
while($row = $res->fetch_assoc()) {
    $output .= "ID: " . $row['id'] . "\n";
    $output .= "Title: " . $row['title'] . "\n";
    $output .= "Trailer URL: [" . ($row['trailer_url'] ?? "NULL") . "]\n";
    $output .= "Empty: " . (empty($row['trailer_url']) ? "YES" : "NO") . "\n";
    $output .= "---------------------\n";
}
file_put_contents('db_dump.txt', $output);
echo "Dump complete.";
?>
