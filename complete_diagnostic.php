<!DOCTYPE html>
<html>
<head>
    <title>Complete Diagnostic Report</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f0f0f0; }
        .section { background: white; padding: 20px; margin: 20px 0; border-radius: 8px; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .warning { color: orange; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #333; color: white; }
        code { background: #f4f4f4; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>
<h1>🔍 Complete System Diagnostic</h1>

<?php
include_once 'includes/config.php';

echo "<div class='section'>";
echo "<h2>1️⃣ Database Schema Check</h2>";

// Check if trailer_url column exists
$columns = $conn->query("SHOW COLUMNS FROM movies");
$has_trailer_url = false;
$all_columns = [];

echo "<table>";
echo "<tr><th>Column Name</th><th>Type</th><th>Null</th><th>Default</th></tr>";
while ($col = $columns->fetch_assoc()) {
    $all_columns[] = $col['Field'];
    if ($col['Field'] === 'trailer_url') {
        $has_trailer_url = true;
        echo "<tr style='background: #d4edda;'>";
    } else {
        echo "<tr>";
    }
    echo "<td><strong>" . $col['Field'] . "</strong></td>";
    echo "<td>" . $col['Type'] . "</td>";
    echo "<td>" . $col['Null'] . "</td>";
    echo "<td>" . ($col['Default'] ?? 'NULL') . "</td>";
    echo "</tr>";
}
echo "</table>";

if ($has_trailer_url) {
    echo "<p class='success'>✅ trailer_url column EXISTS</p>";
} else {
    echo "<p class='error'>❌ trailer_url column MISSING!</p>";
    echo "<p><strong>Fix:</strong> Run this SQL in phpMyAdmin:</p>";
    echo "<code>ALTER TABLE movies ADD COLUMN trailer_url VARCHAR(255) DEFAULT NULL;</code>";
}
echo "</div>";

echo "<div class='section'>";
echo "<h2>2️⃣ Movie Data Analysis</h2>";

$sql = "SELECT id, title, trailer_url, poster, badge FROM movies ORDER BY id DESC";
$result = $conn->query($sql);

if (!$result) {
    echo "<p class='error'>❌ ERROR: " . $conn->error . "</p>";
} else {
    echo "<p>Total movies: <strong>" . $result->num_rows . "</strong></p>";
    
    echo "<table>";
    echo "<tr><th>ID</th><th>Title</th><th>Trailer URL</th><th>Button Status</th></tr>";
    
    $has_trailer_count = 0;
    $no_trailer_count = 0;
    
    while ($row = $result->fetch_assoc()) {
        $trailer = $row['trailer_url'] ?? '';
        $is_empty = empty($trailer);
        
        if ($is_empty) {
            $no_trailer_count++;
            echo "<tr style='background: #f8d7da;'>";
        } else {
            $has_trailer_count++;
            echo "<tr style='background: #d4edda;'>";
        }
        
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['title']) . "</td>";
        echo "<td>" . ($is_empty ? "<span class='error'>EMPTY/NULL</span>" : "<span class='success'>" . htmlspecialchars(substr($trailer, 0, 50)) . "...</span>") . "</td>";
        echo "<td>" . ($is_empty ? "❌ Button will NOT show" : "✅ Button WILL show") . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3>Summary:</h3>";
    echo "<p>✅ Movies with trailers: <strong>$has_trailer_count</strong></p>";
    echo "<p>❌ Movies without trailers: <strong>$no_trailer_count</strong></p>";
    
    if ($has_trailer_count === 0) {
        echo "<p class='error'>⚠️ <strong>PROBLEM IDENTIFIED:</strong> No movies have trailer URLs!</p>";
        echo "<p>This is why you don't see trailer buttons. You need to:</p>";
        echo "<ol>";
        echo "<li>Go to <strong>admin/add_movie.php</strong> or <strong>admin/edit_movie.php</strong></li>";
        echo "<li>Add a YouTube URL or upload a video for at least one movie</li>";
        echo "<li>Save and refresh the homepage</li>";
        echo "</ol>";
    }
}
echo "</div>";

echo "<div class='section'>";
echo "<h2>3️⃣ Code Logic Check</h2>";

// Simulate the index.php query
echo "<h3>Testing Homepage SQL Query:</h3>";
$test_sql = "SELECT id, title, genre, duration, language, description, poster, badge, trailer_url FROM movies ORDER BY id DESC LIMIT 3";
$test_result = $conn->query($test_sql);

if (!$test_result) {
    echo "<p class='error'>❌ Query failed: " . $conn->error . "</p>";
} else {
    echo "<p class='success'>✅ Query successful</p>";
    echo "<h4>Sample data (first 3 movies):</h4>";
    echo "<table>";
    echo "<tr><th>Title</th><th>Trailer URL Value</th><th>empty() Result</th><th>Button Display Logic</th></tr>";
    
    while ($row = $test_result->fetch_assoc()) {
        $trailer_val = $row['trailer_url'] ?? 'NULL';
        $is_empty_result = empty($row['trailer_url']);
        
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['title']) . "</td>";
        echo "<td><code>" . htmlspecialchars($trailer_val) . "</code></td>";
        echo "<td>" . ($is_empty_result ? "TRUE (empty)" : "FALSE (not empty)") . "</td>";
        echo "<td>";
        if ($is_empty_result) {
            echo "<span class='error'>PHP will NOT output button</span>";
        } else {
            echo "<span class='success'>PHP WILL output button</span>";
        }
        echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
}
echo "</div>";

echo "<div class='section'>";
echo "<h2>4️⃣ Recommendations</h2>";

if (!$has_trailer_url) {
    echo "<p class='error'>🔧 <strong>ACTION REQUIRED:</strong> Add trailer_url column to database</p>";
} else if ($has_trailer_count === 0) {
    echo "<p class='warning'>📝 <strong>ACTION REQUIRED:</strong> Add trailer URLs to your movies via admin panel</p>";
} else {
    echo "<p class='success'>✅ Everything looks good! Trailer buttons should be displaying.</p>";
    echo "<p>If you still don't see them:</p>";
    echo "<ul>";
    echo "<li>Clear your browser cache (Ctrl+F5)</li>";
    echo "<li>Make sure you're hovering over the movie cards</li>";
    echo "<li>Check browser console for JavaScript errors (F12)</li>";
    echo "</ul>";
}
echo "</div>";

$conn->close();
?>

</body>
</html>
