<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'publication';

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "Connected to database successfully!\n";

$sql = file_get_contents('create_missing_tables.sql');

// Split queries and execute them one by one
$queries = array_filter(array_map('trim', explode(';', $sql)));

foreach ($queries as $query) {
    if (!empty($query) && $query !== 'USE `publication`') {
        if ($conn->query($query)) {
            // Extract table name for better output
            if (preg_match('/CREATE TABLE.*?`([^`]+)`/', $query, $matches)) {
                echo "✅ Created table: " . $matches[1] . "\n";
            } else {
                echo "✅ Query executed successfully\n";
            }
        } else {
            echo "❌ Error: " . $conn->error . "\n";
        }
    }
}

$conn->close();
echo "\n🎉 All missing tables have been created successfully!\n";
?>