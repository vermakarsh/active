<?php
session_start();

// Database connection
include("connection.php");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Dummy session user_id for testing (remove in production)
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
}
$user_id = $_SESSION['user_id'];
//echo $user_id;
//return;
// Define activity types
$activities = array('fdp','jr','pg1','pg2','phd1','phd2');

// Loop through each activity and insert with target date
foreach ($activities as $activity) {
    if (!empty($_POST[$activity]) && is_array($_POST[$activity])) {
        $dates = isset($_POST[$activity . '_date']) ? $_POST[$activity . '_date'] : '';

        foreach ($_POST[$activity] as $i => $entry) {
            $entry = trim($entry);
            $target_date = isset($dates[$i]) ? $dates[$i] : null;
	    if($activity=="fdp")
	{
		$activity="Organising_FDP_Workshop_Seminar";

	}

 if($activity=="jr")
        {
                $activity="Journal_Reviewer_Editorial_board_contribution";

        }
if($activity=="pg1")
        {
                $activity="No_of_PG_students_guided";

        }
if($activity=="pg2")
        {
                $activity="No_of_PG_students_guiding";

        }

if($activity=="phd1")
        {
                $activity="No_of_PhD_Scholar_guided";

        }
if($activity=="phd2")
        {
                $activity="No_of_PhD_Scholar_guiding";

        }

$st="Pending";




            if (!empty($entry)) {
                $entry_safe = $conn->real_escape_string($entry);
                $date_safe = $target_date ? "'" . $conn->real_escape_string($target_date) . "'" : "NULL";

                $sql = "INSERT INTO faculty_activities (user_id, activity_type, entry,status, target_date) 
                        VALUES ('$user_id', '$activity', '$entry_safe','".$st."', $date_safe)";
                $conn->query($sql);
		
            }
        }
    }
}

$conn->close();

// Redirect with confirmation
echo "<script>alert('Entries submitted successfully.'); window.location.href='la.php';</script>";
?>
