<?php
// Diagnostic script to check trailer_url in database
include_once 'includes/config.php';

echo "<h2>Database Trailer Check</h2>";

// Check if trailer_url column exists
$result = $conn->query("SHOW COLUMNS FROM movies LIKE 'trailer_url'");
if ($result->num_rows > 0) {
    echo "✅ trailer_url column EXISTS<br><br>";
} else {
    echo "❌ trailer_url column DOES NOT EXIST<br>";
    echo "<strong>Run this SQL:</strong> ALTER TABLE movies ADD COLUMN trailer_url VARCHAR(255) DEFAULT NULL;<br><br>";
}

// Fetch all movies with trailers
$sql = "SELECT id, title, trailer_url FROM movies";
$result = $conn->query($sql);

echo "<h3>Movies in Database:</h3>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Title</th><th>Trailer URL</th><th>Status</th></tr>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $status = !empty($row['trailer_url']) ? "✅ HAS TRAILER" : "❌ NO TRAILER";
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['title']) . "</td>";
        echo "<td>" . htmlspecialchars($row['trailer_url'] ?? 'NULL') . "</td>";
        echo "<td>" . $status . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>No movies found</td></tr>";
}
echo "</table>";

$conn->close();
?>
