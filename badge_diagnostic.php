<?php
include_once 'includes/config.php';

echo "<h2 style='color: white;'>Movie Badge System Diagnostic</h2>";
echo "<div style='background: #1a1a1a; color: white; padding: 20px; font-family: monospace;'>";

// Test 1: Check if badge column exists
echo "<h3 style='color: #4CAF50;'>Test 1: Database Schema Check</h3>";
$result = $conn->query("SHOW COLUMNS FROM movies LIKE 'badge'");
if ($result->num_rows > 0) {
    echo "✅ SUCCESS: 'badge' column EXISTS in movies table<br>";
    $column = $result->fetch_assoc();
    echo "   - Type: " . $column['Type'] . "<br>";
    echo "   - Null: " . $column['Null'] . "<br>";
    echo "   - Default: " . ($column['Default'] ?? 'NULL') . "<br><br>";
} else {
    echo "❌ FAILED: 'badge' column DOES NOT EXIST in movies table<br>";
    echo "<strong style='color: #ff5252;'>ACTION REQUIRED:</strong> Run this SQL in phpMyAdmin:<br>";
    echo "<code style='background: #333; padding: 10px; display: block; margin: 10px 0;'>";
    echo "ALTER TABLE movies ADD COLUMN badge VARCHAR(50) DEFAULT NULL;";
    echo "</code><br>";
}

// Test 2: Check movie data
echo "<h3 style='color: #4CAF50;'>Test 2: Movie Badge Data</h3>";
$movies = $conn->query("SELECT id, title, badge FROM movies LIMIT 10");
if ($movies) {
    echo "<table style='width: 100%; border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr style='background: #333;'><th style='padding: 8px; border: 1px solid #555;'>ID</th><th style='padding: 8px; border: 1px solid #555;'>Title</th><th style='padding: 8px; border: 1px solid #555;'>Badge</th></tr>";
    
    $has_badges = false;
    while ($row = $movies->fetch_assoc()) {
        $badge = $row['badge'] ?? 'NULL';
        if (!empty($row['badge'])) $has_badges = true;
        
        echo "<tr>";
        echo "<td style='padding: 8px; border: 1px solid #555;'>" . $row['id'] . "</td>";
        echo "<td style='padding: 8px; border: 1px solid #555;'>" . htmlspecialchars($row['title']) . "</td>";
        echo "<td style='padding: 8px; border: 1px solid #555; color: " . (empty($row['badge']) ? '#ff5252' : '#4CAF50') . ";'>" . $badge . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    if (!$has_badges) {
        echo "<strong style='color: #ff5252;'>⚠️ WARNING:</strong> No movies have badge values assigned!<br>";
        echo "Go to admin/edit_movie.php?id=1 and assign a badge to test the filter.<br><br>";
    } else {
        echo "✅ Some movies have badges assigned!<br><br>";
    }
} else {
    echo "❌ Error reading movies: " . $conn->error . "<br><br>";
}

// Test 3: Check add_movie.php INSERT query
echo "<h3 style='color: #4CAF50;'>Test 3: Admin Code Check</h3>";
$add_movie_content = file_get_contents('admin/add_movie.php');
if (strpos($add_movie_content, 'badge') !== false && strpos($add_movie_content, 'INSERT INTO movies') !== false) {
    if (strpos($add_movie_content, 'badge=?') !== false || strpos($add_movie_content, "badge='") !== false) {
        echo "❌ PROBLEM: add_movie.php might not be saving badge to database!<br>";
        echo "The badge field exists in the form but may not be in the INSERT query.<br><br>";
    } else {
        echo "ℹ️ add_movie.php contains badge-related code<br><br>";
    }
}

// Test 4: Summary
echo "<h3 style='color: #4CAF50;'>Summary & Next Steps</h3>";
$column_exists = $conn->query("SHOW COLUMNS FROM movies LIKE 'badge'")->num_rows > 0;
$movies_check = $conn->query("SELECT COUNT(*) as count FROM movies WHERE badge IS NOT NULL AND badge != ''");
$movies_with_badges = $movies_check ? $movies_check->fetch_assoc()['count'] : 0;

if (!$column_exists) {
    echo "🔴 <strong>CRITICAL:</strong> Add the badge column to your database first!<br>";
} elseif ($movies_with_badges == 0) {
    echo "🟡 <strong>NEXT STEP:</strong> Database is ready, but you need to assign badges to movies!<br>";
    echo "   1. Go to admin/edit_movie.php?id=1<br>";
    echo "   2. Select a badge (Gold Class, Silver Screen, or Platinum Suite)<br>";
    echo "   3. Click 'Update Movie'<br>";
    echo "   4. Repeat for a few more movies<br>";
    echo "   5. Then test the filter on index.php<br>";
} else {
    echo "🟢 <strong>GOOD:</strong> You have $movies_with_badges movies with badges!<br>";
    echo "The filter should work now on index.php<br>";
}

echo "</div>";
?>
