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
$target_date     = isset($_POST['target_date']) && !empty($_POST['target_date']) ? $_POST['target_date'] : null;
$category        = isset($_POST['category']) ? $_POST['category'] : '';
$title           = isset($_POST['title']) ? trim($_POST['title']) : '';
$host_institute  = isset($_POST['host_institute']) ? trim($_POST['host_institute']) : '';
$duration        = isset($_POST['duration']) ? trim($_POST['duration']) : '';
$mode            = isset($_POST['mode']) ? $_POST['mode'] : '';
$role            = isset($_POST['role']) ? $_POST['role'] : '';
$other           = isset($_POST['other']) ? trim($_POST['other']) : '';

// Validate required fields
if (empty($category) || empty($title) || empty($host_institute) || empty($duration) || empty($mode) || empty($role)) {
    die("❌ All required fields must be filled.");
}

$entry = "WorkShop/Seminar/Conference\n";
$entry .= "Category: " .$category . "\n";
$entry .= "Title: " .$title   . "\n";
$entry .= "Host Institute: " . $host_institute . "\n";
$entry .= "Duration: " . $duration . "\n";
$entry .= "Mode: " .$mode . "\n";
$entry .= "Role: " . $role . "\n";
$entry .= "Other: " . $other;



$stmt = $conn->prepare("INSERT INTO `faculty_activities` (`user_id`, `activity_type`, `entry`, `target_date`, `status`) VALUES (?, 'WorkShop/Seminar/Conference', ?, ?, 'Pending')");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("iss", $user_id, $entry, $target_date);

// Execute
if ($stmt->execute()) {
    echo "<h2>✅ Event saved successfully!</h2>";
    echo "<p><a href='event_form.html'>Go back to form</a></p>";
} else {
    echo "<h2>❌ Error: " . htmlspecialchars($stmt->error) . "</h2>";
}

// Close
$stmt->close();
$conn->close();
?><script>
function f()
{
	alert('Data has been saved....');
	window.location="home.php";
}

f();
</script>