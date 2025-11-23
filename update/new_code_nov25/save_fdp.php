<?php
session_start();

// Database connection
include("connection.php");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    die("❌ User not logged in. Please log in first.");
}
$user_id = $_SESSION['user_id'];

// Get form data safely
$target_date = isset($_POST['target_date']) && !empty($_POST['target_date']) ? $_POST['target_date'] : null;
$fdp_title   = isset($_POST['fdp_title'])   ? trim($_POST['fdp_title'])   : '';
$organiser   = isset($_POST['organiser'])   ? trim($_POST['organiser'])   : '';
$duration    = isset($_POST['duration'])    ? trim($_POST['duration'])    : '';
$platform    = isset($_POST['platform'])    ? trim($_POST['platform'])    : '';
$mode        = isset($_POST['mode'])        ? $_POST['mode']              : '';
$other       = isset($_POST['other'])       ? trim($_POST['other'])       : '';

// Validate required fields
if (empty($fdp_title) || empty($organiser) || empty($duration) || empty($mode)) {
    die("❌ All required fields must be filled.");
}

// Create comprehensive entry description
$entry = "FDP Training/Workshop\n";
$entry .= "Title: " . $fdp_title . "\n";
$entry .= "Organiser: " . $organiser . "\n";
$entry .= "Duration: " . $duration . "\n";
$entry .= "Platform: " . $platform . "\n";
$entry .= "Mode: " . $mode . "\n";
$entry .= "Other Details: " . $other;

// Prepare statement for faculty_activities table
$stmt = $conn->prepare("INSERT INTO faculty_activities (user_id, activity_type, entry, target_date, status) VALUES (?, ?, ?, ?, 'Pending')");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind parameters
$activity_type = "FDP Training";
$stmt->bind_param("isss", $user_id, $activity_type, $entry, $target_date);

// Execute
if ($stmt->execute()) {
    echo "<h2>✅ FDP saved successfully!</h2>";
    echo "<p><a href='fdp_form.html'>Go back to form</a></p>";
} else {
    echo "<h2>❌ Error: " . htmlspecialchars($stmt->error) . "</h2>";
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