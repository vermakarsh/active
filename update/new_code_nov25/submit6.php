<?php
session_start();

// Include DB connection
include("connection.php");

// Ensure connection
if ($conn->connect_error) {
    die("Database connection failed: " . htmlspecialchars($conn->connect_error));
}

// Ensure user is logged in (or use dummy for testing)
if (!isset($_SESSION['user_id'])) {
    // For testing only — remove in production
    $_SESSION['user_id'] = 1;
}
$user_id = (int)$_SESSION['user_id'];

// Map form field names to database activity_type values
$activityMap = [
    'other_activity' => 'Other_Academic_Activities',
    'awards'         => 'Awards_Recognitions',
    'memberships'    => 'Professional_Memberships',
    'consultancy'    => 'Consultancy_Services',
    'outreach'       => 'Community_Outreach',
    'media'          => 'Media_Appearances'
];

// Loop through each activity type
foreach ($activityMap as $field => $activityType) {
    // Check if the textarea was submitted (i.e., checkbox was checked)
    if (!empty($_POST[$field]) && is_array($_POST[$field])) {
        $dates = $_POST[$field . '_date'] ?? [];

        foreach ($_POST[$field] as $i => $entry) {
            $entry = trim($entry);
            if ($entry === '') continue; // Skip empty entries

            $target_date = $dates[$i] ?? null;

            // Prepare statement
            $stmt = $conn->prepare(
                "INSERT INTO faculty_activities (user_id, activity_type, entry, status, target_date) 
                 VALUES (?, ?, ?, 'Pending', ?)"
            );

            if (!$stmt) {
                error_log("Prepare failed: " . $conn->error);
                continue; // or die()
            }

            // Bind: i = user_id (int), s = activity_type, s = entry, s = target_date (string or null)
            $stmt->bind_param("isss", $user_id, $activityType, $entry, $target_date);

            if (!$stmt->execute()) {
                error_log("Insert failed for $activityType: " . $stmt->error);
            }

            $stmt->close();
        }
    }
}

$conn->close();

// Redirect or show success
echo "<script>
    alert('Miscellaneous activities submitted successfully!');
    window.location.href = 'mis.php'; // or your previous page
</script>";
exit;
?>