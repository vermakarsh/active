<?php
$conn = new mysqli('localhost', 'root', '', 'publication');

echo "Data in different tables:\n\n";

echo "=== Research Papers ===\n";
$result = $conn->query('SELECT COUNT(*) as count FROM research_papers');
$row = $result->fetch_assoc();
echo "Count: " . $row['count'] . "\n";
if ($row['count'] > 0) {
    $result = $conn->query('SELECT title, jtype, uid FROM research_papers LIMIT 5');
    while ($row = $result->fetch_assoc()) {
        echo "- " . $row['title'] . " (" . $row['jtype'] . ") - User: " . $row['uid'] . "\n";
    }
}

echo "\n=== FDP Records ===\n";
$result = $conn->query('SELECT COUNT(*) as count FROM fdp_records');
$row = $result->fetch_assoc();
echo "Count: " . $row['count'] . "\n";
if ($row['count'] > 0) {
    $result = $conn->query('SELECT fdp_title, uid FROM fdp_records LIMIT 5');
    while ($row = $result->fetch_assoc()) {
        echo "- " . $row['fdp_title'] . " - User: " . $row['uid'] . "\n";
    }
}

echo "\n=== Books ===\n";
$result = $conn->query('SELECT COUNT(*) as count FROM books');
$row = $result->fetch_assoc();
echo "Count: " . $row['count'] . "\n";
if ($row['count'] > 0) {
    $result = $conn->query('SELECT title, uid FROM books LIMIT 5');
    while ($row = $result->fetch_assoc()) {
        echo "- " . $row['title'] . " - User: " . $row['uid'] . "\n";
    }
}

echo "\n=== Faculty Activities ===\n";
$result = $conn->query('SELECT COUNT(*) as count FROM faculty_activities');
$row = $result->fetch_assoc();
echo "Count: " . $row['count'] . "\n";
if ($row['count'] > 0) {
    $result = $conn->query('SELECT activity_type, entry, user_id FROM faculty_activities LIMIT 5');
    while ($row = $result->fetch_assoc()) {
        echo "- " . $row['activity_type'] . ": " . substr($row['entry'], 0, 50) . "... - User: " . $row['user_id'] . "\n";
    }
}

$conn->close();
?>