<?php
session_start();

// Database connection
include("connection.php");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get session user_id
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

// Get POST data safely
$title          = isset($_POST['title']) ? $conn->real_escape_string($_POST['title']) : '';
$target_date    = isset($_POST['book_date']) ? $conn->real_escape_string($_POST['book_date']) : null;
$publisher_name = isset($_POST['publisher_name']) ? $conn->real_escape_string($_POST['publisher_name']) : '';
$isbn           = isset($_POST['isbn']) ? $conn->real_escape_string($_POST['isbn']) : '';
$pub_month      = isset($_POST['pub_month']) ? $conn->real_escape_string($_POST['pub_month']) : '';
$pub_year       = isset($_POST['pub_year']) ? intval($_POST['pub_year']) : 0;
$indexing       = isset($_POST['indexing']) ? $conn->real_escape_string($_POST['indexing']) : '';
$doi            = isset($_POST['doi']) ? $conn->real_escape_string($_POST['doi']) : '';

// Create comprehensive entry description
$entry = "Book Publication\n";
$entry .= "Title: " . $title . "\n";
$entry .= "Publisher: " . $publisher_name . "\n";
$entry .= "ISBN: " . $isbn . "\n";
$entry .= "Publication Month: " . $pub_month . "\n";
$entry .= "Publication Year: " . $pub_year . "\n";
$entry .= "Indexing: " . $indexing . "\n";
$entry .= "DOI: " . $doi;

// Prepare statement for faculty_activities table
$sql = "INSERT INTO faculty_activities (user_id, activity_type, entry, target_date, status) VALUES (?, ?, ?, ?, 'Pending')";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Prepare failed: " . htmlspecialchars($conn->error));
}

// Bind parameters
$activity_type = "Book Publication";
$stmt->bind_param("isss", $user_id, $activity_type, $entry, $target_date);

// Execute
if ($stmt->execute()) {
    echo "<h3>✅ Book saved successfully!</h3>";
} else {
    echo "<h3>❌ Error: </h3>" . htmlspecialchars($stmt->error);
}

$stmt->close();
$conn->close();
?>
<script>
function f()
{
	alert('Data has been saved....');
	window.location="home.php";
}

f();
</script>