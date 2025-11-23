<?php
session_start();

// Database connection
include("connection.php");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . htmlspecialchars($conn->connect_error));
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    die("User not logged in.");
}
$user_id = (int)$_SESSION['user_id']; // Cast to int for safety

// Get and sanitize form data
$target_date = $_POST['target_date'] ?? null;
$course_title = trim($_POST['course_title'] ?? '');
$platform = trim($_POST['platform'] ?? '');
$duration = trim($_POST['duration'] ?? '');
$other = trim($_POST['other'] ?? '');

// Validate required fields (optional but recommended)
if (empty($course_title) || empty($target_date)) {
    die("Course title and target date are required.");
}

// Format the entry
$entry = "Course Title: " . $course_title . "\n"
       . "Platform: " . $platform . "\n"
       . "Duration: " . $duration . "\n"
       . "Other: " . $other;

// Prepare SQL statement
$stmt = $conn->prepare("INSERT INTO `faculty_activities` (`user_id`, `activity_type`, `entry`, `target_date`, `status`) VALUES (?, 'Teaching & Learning', ?, ?, 'Pending')");

if (!$stmt) {
    die("Prepare failed: " . htmlspecialchars($conn->error));
}

// Bind parameters: user_id (int), entry (string), target_date (string)
// Note: Even if target_date is NULL, MySQL accepts it as long as column allows NULL
$stmt->bind_param("iss", $user_id, $entry, $target_date);

// Execute
if ($stmt->execute()) {
    echo "<h2>✅ Course saved successfully!</h2>";
    echo "<p><a href='form.html'>Go back to form</a></p>";
} else {
    echo "<h2>❌ Error: " . htmlspecialchars($stmt->error) . "</h2>";
}

$stmt->close();
$conn->close();
?>

<script>
function f() {
    alert('Data has been saved....');
window.location = "tlp.php"; // Uncomment if needed
}
f();
</script>