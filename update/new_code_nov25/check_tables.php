<?php
$conn = new mysqli('localhost', 'root', '', 'publication');
$result = $conn->query('SHOW TABLES');
echo "Tables in publication database:\n";
while ($row = $result->fetch_array()) {
    echo "- " . $row[0] . "\n";
}
$conn->close();
?>