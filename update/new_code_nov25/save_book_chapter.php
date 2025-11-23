<?php
// Database connection
session_start();
include("connection.php");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get session user_id
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

// Get POST data safely
$target_date    = isset($_POST['target_date']) ? $conn->real_escape_string($_POST['target_date']) : null;
$chapter_title  = isset($_POST['chapter_title']) ? $conn->real_escape_string($_POST['chapter_title']) : '';
$book_title     = isset($_POST['book_title']) ? $conn->real_escape_string($_POST['book_title']) : '';
$publisher_name = isset($_POST['publisher_name']) ? $conn->real_escape_string($_POST['publisher_name']) : '';
$isbn           = isset($_POST['isbn']) ? $conn->real_escape_string($_POST['isbn']) : '';
$pub_month      = isset($_POST['pub_month']) ? $conn->real_escape_string($_POST['pub_month']) : '';
$pub_year       = isset($_POST['pub_year']) ? intval($_POST['pub_year']) : 0;
$doi_url        = isset($_POST['doi_url']) ? $conn->real_escape_string($_POST['doi_url']) : '';
$indexing       = isset($_POST['indexing']) ? $conn->real_escape_string($_POST['indexing']) : '';
$uid            = $user_id;
$entry = "Book Chapter\n";
$entry .= "Chapter Title: " .$chapter_title . "\n";
$entry .= "Chapter Title: " .$book_title  . "\n";
$entry .= "Publisher: " . $publisher_name . "\n";
$entry .= "ISBN: " . $isbn . "\n";
$entry .= "Publication Month: " . $pub_month . "\n";
$entry .= "Publication Year: " . $pub_year . "\n";
$entry .= "Indexing: " . $indexing . "\n";
$entry .= "DOI: " . $doi;

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO `faculty_activities` (`user_id`, `activity_type`, `entry`, `target_date`, `status`) VALUES (?, 'Book Chapter', ?, ?, 'Pending')");


// Correct bind_param types:
// s = string, i = integer
$stmt->bind_param("iss", $user_id, $entry, $target_date);

// Execute
if ($stmt->execute()) {
    echo "<h3>✅ Book Chapter saved successfully!</h3>";
} else {
    echo "<h3>❌ Error: " . htmlspecialchars($stmt->error) . "</h3>";
}

// Close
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