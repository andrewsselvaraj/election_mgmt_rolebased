<?php
// Simple debug page to check database connection
require_once 'config/database.php';

echo "<h1>Database Debug</h1>";

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo "<p style='color: red;'>Database connection failed!</p>";
    exit;
}

echo "<p style='color: green;'>Database connected successfully</p>";

// Check current database
$query = "SELECT DATABASE() as db_name";
$stmt = $db->prepare($query);
$stmt->execute();
$result = $stmt->fetch();
echo "<p><strong>Current Database:</strong> " . $result['db_name'] . "</p>";

// Check tables
$query = "SHOW TABLES";
$stmt = $db->prepare($query);
$stmt->execute();
$tables = $stmt->fetchAll();
echo "<p><strong>Tables:</strong></p><ul>";
foreach ($tables as $table) {
    echo "<li>" . $table[0] . "</li>";
}
echo "</ul>";

// Check mp_master structure
if (in_array('mp_master', array_column($tables, 0))) {
    $query = "SHOW COLUMNS FROM mp_master";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $columns = $stmt->fetchAll();
    echo "<p><strong>mp_master columns:</strong></p><ul>";
    foreach ($columns as $column) {
        echo "<li>" . $column['Field'] . " - " . $column['Type'] . "</li>";
    }
    echo "</ul>";
    
    // Test the query
    echo "<p><strong>Testing query:</strong></p>";
    try {
        $query = "SELECT COUNT(*) as total FROM mp_master WHERE status = 'active'";
        echo "<p>Query: <code>$query</code></p>";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        echo "<p style='color: green;'>SUCCESS: " . $result['total'] . " active MPs found</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>ERROR: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: red;'>mp_master table does not exist!</p>";
}
?>
