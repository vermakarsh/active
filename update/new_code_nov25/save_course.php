<?php
session_start();

// Database connection
include("connection.php");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure user is logged in (or handle guest)
if (!isset($_SESSION['user_id'])) {
    // Redirect or handle unauthenticated access
    die("User not logged in.");
}
$user_id = $_SESSION['user_id']; // Now safe to use

// Get form data safely
$target_date = isset($_POST['target_date']) ? $_POST['target_date'] : null;
$course_title = isset($_POST['course_title']) ? $_POST['course_title'] : '';
$platform = isset($_POST['platform']) ? $_POST['platform'] : '';
$duration = isset($_POST['duration']) ? $_POST['duration'] : '';
$other = isset($_POST['other']) ? $_POST['other'] : '';

$entry="Course Title:".$course_title."\nPlatform:".$platform."\nDuration:".$duration."\nOther:".$other;
   

// Escape strings (though prepared statements make this redundant — better to skip escaping with prepared stmts!)
// So we'll skip real_escape_string when using prepared statements

// Prepare statement
$stmt = $conn->prepare("INSERT INTO `faculty_activities`(`user_id`,`activity_type`,`entry`,`target_date`,`status`) VALUES (?, ?, ?, ?,'Pending')");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind parameters: 
// 's' = string, 'i' = integer (for uid), nulls are handled as strings or use conditional logic
// Assuming `target_date` is DATE or DATETIME → still bind as string if in 'YYYY-MM-DD' format
// uid is integer → use 'i'
$stmt->bind_param("sssssi",
	$user_id, 
    'Teaching & Learning',
	$entry,
    $target_date
    
);

// Execute
if ($stmt->execute()) {
    echo "<h2>✅ Course saved successfully!</h2>";
    echo "<p><a href='form.html'>Go back to form</a></p>";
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
	//window.location="tlp.php";
}

f();
</script>