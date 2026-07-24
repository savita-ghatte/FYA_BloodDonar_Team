<?php
/**
 * Test file to check if database connection works
 * File: test_config.php
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\
 */

// Include the database connection file
require_once 'config/db.php';

// Set page title
echo "<h1>🩸 Database Connection Test</h1>";

// Check if connection exists
if (isset($pdo) && $pdo instanceof PDO) {
    echo "<p style='color: green; font-size: 20px;'>✅ Database connection successful!</p>";
    echo "<p>Connected to: <strong>" . DB_NAME . "</strong> on <strong>" . DB_HOST . "</strong></p>";
    
    // Try to run a simple query
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM blood_groups");
        $result = $stmt->fetch();
        echo "<p>Blood groups in database: <strong>" . $result['total'] . "</strong></p>";
        
        // Show table list
        $tables = $pdo->query("SHOW TABLES");
        echo "<h2>📋 Tables in Database</h2>";
        echo "<ul>";
        while ($table = $tables->fetch(PDO::FETCH_NUM)) {
            echo "<li>" . $table[0] . "</li>";
        }
        echo "</ul>";
        
        echo "<p style='color: green;'>✅ All tests passed! Your database is ready.</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'>❌ Query failed: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Database connection failed!</p>";
}
?>