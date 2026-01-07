<?php
// Database connection settings
$host = "localhost";
$username = "root";
$password = ""; // default for XAMPP
$database = "petstoredb";

// Connect to MySQL
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get all table names
$tables = [];
$result = $conn->query("SHOW TABLES");
while ($row = $result->fetch_array()) {
    $tables[] = $row[0];
}

// Get structure of each table
foreach ($tables as $table) {
    echo "<h3>Structure for table: <code>$table</code></h3>";
    
    // Describe table (columns and types)
    $describe = $conn->query("DESCRIBE $table");
  

    // Get CREATE TABLE statement
    $create = $conn->query("SHOW CREATE TABLE $table");
    $row = $create->fetch_assoc();
    echo "<pre>" . htmlspecialchars($row['Create Table']) . "</pre><hr>";
}

$conn->close();
?>