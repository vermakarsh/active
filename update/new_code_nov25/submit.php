<?php
session_start();

// Database connection
include("connection.php");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Dummy session user_id for testing (remove in production)
if (!isset($_SESSION['user_id'])) {
    // $_SESSION['user_id'] = 1;
}
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

// Get form data safely
$target_date = isset($_POST['ugc_date']) ? $_POST['ugc_date'] : null;
$jtype       = isset($_POST['jtype']) ? $conn->real_escape_string($_POST['jtype']) : '';
$title       = isset($_POST['title']) ? $conn->real_escape_string($_POST['title']) : '';
$journal     = isset($_POST['journal']) ? $conn->real_escape_string($_POST['journal']) : '';
$publisher   = isset($_POST['publisher']) ? $conn->real_escape_string($_POST['publisher']) : '';
$issn        = isset($_POST['issn']) ? $conn->real_escape_string($_POST['issn']) : '';
$volume      = isset($_POST['volume']) ? $conn->real_escape_string($_POST['volume']) : '';
$issue       = isset($_POST['issue']) ? $conn->real_escape_string($_POST['issue']) : '';
$pages       = isset($_POST['pages']) ? $conn->real_escape_string($_POST['pages']) : '';
$pubmonth    = isset($_POST['pubmonth']) ? $conn->real_escape_string($_POST['pubmonth']) : '';
$pubyear     = isset($_POST['pubyear']) ? intval($_POST['pubyear']) : 0;
$doi         = isset($_POST['doi']) ? $conn->real_escape_string($_POST['doi']) : '';

// Handle checkbox roles
$author_first = (isset($_POST['author_role']) && in_array('first', $_POST['author_role'])) ? 'Yes' : 'No';
$author_other = (isset($_POST['author_role']) && in_array('other', $_POST['author_role'])) ? 'Yes' : 'No';
$author_corresponding = (isset($_POST['author_role']) && in_array('corresponding', $_POST['author_role'])) ? 'Yes' : 'No';

// Create a comprehensive entry description
$entry = "Research Paper Publication\n";
$entry .= "Title: " . $title . "\n";
$entry .= "Journal: " . $journal . "\n";
$entry .= "Publisher: " . $publisher . "\n";
$entry .= "Type: " . $jtype . "\n";
$entry .= "ISSN: " . $issn . "\n";
$entry .= "Volume: " . $volume . "\n";
$entry .= "Issue: " . $issue . "\n";
$entry .= "Pages: " . $pages . "\n";
$entry .= "Publication Month: " . $pubmonth . "\n";
$entry .= "Publication Year: " . $pubyear . "\n";
$entry .= "DOI: " . $doi . "\n";
$entry .= "First Author: " . $author_first . "\n";
$entry .= "Other Author: " . $author_other . "\n";
$entry .= "Corresponding Author: " . $author_corresponding;

// Prepare SQL statement for faculty_activities table
$sql = "INSERT INTO faculty_activities (user_id, activity_type, entry, target_date, status) VALUES (?, ?, ?, ?, 'Pending')";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

// Bind parameters
$activity_type = "Research Paper";
$stmt->bind_param("isss", $user_id, $activity_type, $entry, $target_date);

// Execute query
if ($stmt->execute()) {
    echo "<h3>Research Paper Saved Successfully!</h3>";
} else {
    echo "<h3>❌ Error:</h3> " . htmlspecialchars($stmt->error);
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

