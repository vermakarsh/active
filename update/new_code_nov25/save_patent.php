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
$target_date         = isset($_POST['target_date']) && !empty($_POST['target_date']) ? $_POST['target_date'] : null;
$invention_title     = isset($_POST['invention_title'])     ? trim($_POST['invention_title'])     : '';
$application_number  = isset($_POST['application_number'])  ? trim($_POST['application_number'])  : '';
$filing_date         = isset($_POST['filing_date'])         ? $_POST['filing_date']               : null;
$publication_date    = isset($_POST['publication_date'])    && !empty($_POST['publication_date']) ? $_POST['publication_date'] : null;
$patent_category     = isset($_POST['patent_category'])     ? $_POST['patent_category']           : '';
$country             = isset($_POST['country'])             ? trim($_POST['country'])             : '';
$other               = isset($_POST['other'])               ? trim($_POST['other'])               : '';

// Validate required fields
if (empty($invention_title) || empty($application_number) || empty($filing_date) || empty($patent_category) || empty($country)) {
    die("❌ All required fields must be filled.");
}

// Create comprehensive entry description
$entry = "Patent Application\n";
$entry .= "Invention Title: " . $invention_title . "\n";
$entry .= "Application Number: " . $application_number . "\n";
$entry .= "Filing Date: " . $filing_date . "\n";
$entry .= "Publication Date: " . ($publication_date ?: 'Not published yet') . "\n";
$entry .= "Category: " . $patent_category . "\n";
$entry .= "Country: " . $country . "\n";
$entry .= "Other Details: " . $other;

// Prepare statement for faculty_activities table
$stmt = $conn->prepare("INSERT INTO faculty_activities (user_id, activity_type, entry, target_date, status) VALUES (?, ?, ?, ?, 'Pending')");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind parameters
$activity_type = "Patent Application";
$stmt->bind_param("isss", $user_id, $activity_type, $entry, $target_date);

// Execute
if ($stmt->execute()) {
    echo "<h2>✅ Patent saved successfully!</h2>";
} else {
    echo "<h2>❌ Error: " . htmlspecialchars($stmt->error) . "</h2>";
}

$stmt->close();
$conn->close();
?>

// Bind parameters: 
// 's' = string (for dates in YYYY-MM-DD format), 'i' = integer
$stmt->bind_param("ssssssssi", 
    $target_date,           // DATE (nullable)
    $invention_title,       // VARCHAR
    $application_number,    // VARCHAR
    $filing_date,           // DATE
    $publication_date,      // DATE (nullable)
    $patent_category,       // ENUM
    $country,               // VARCHAR
    $other,                 // TEXT
    $user_id                // INT
);

// Execute
if ($stmt->execute()) {
    echo "<h2>✅ Patent saved successfully!</h2>";
    echo "<p><a href='patent_form.html'>Go back to form</a></p>";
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