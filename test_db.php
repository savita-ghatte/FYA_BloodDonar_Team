<?php
/**
 * Database Test File
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\test_db.php
 */

require_once 'config/db.php';

echo "<h1>🗄️ Database Test</h1>";

try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM blood_groups");
    $result = $stmt->fetch();
    echo "<p style='color:green;'>✅ Connected to database successfully!</p>";
    echo "<p>Blood groups: " . $result['count'] . "</p>";
    
    $tables = $pdo->query("SHOW TABLES");
    echo "<h2>Tables:</h2><ul>";
    while ($table = $tables->fetch(PDO::FETCH_NUM)) {
        echo "<li>" . $table[0] . "</li>";
    }
    echo "</ul>";
    echo "<p style='color:green;'>✅ All tests passed!</p>";
} catch (PDOException $e) {
    echo "<p style='color:red;'>❌ Database error: " . $e->getMessage() . "</p>";
}
?>