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
$activities = array('gld','aar','rps','co');

// Loop through each activity and insert with target date
foreach ($activities as $activity) {
    if (!empty($_POST[$activity]) && is_array($_POST[$activity])) {
        $dates = isset($_POST[$activity . '_date']) ? $_POST[$activity . '_date'] : '';

        foreach ($_POST[$activity] as $i => $entry) {
            $entry = trim($entry);
            $target_date = isset($dates[$i]) ? $dates[$i] : null;
	    if($activity=="gld")
	{
		$activity="Guest_lecture_delivered_Invited_talk";

	}

 if($activity=="aar")
        {
                $activity="Academic_Award_Recognition_received";

        }
if($activity=="rps")
        {
                $activity="Research_project_sanctioned";

        }
if($activity=="co")
        {
                $activity="Consultancy_Other_work";

        }
$st="Pending";


           
                $entry_safe = $conn->real_escape_string($entry);
                $date_safe = $target_date ? "'" . $conn->real_escape_string($target_date) . "'" : "NULL";

                $sql = "INSERT INTO faculty_activities (user_id, activity_type, entry,status, target_date) 
                        VALUES ($user_id, '".$activity."', '".$entry_safe."','Pending','".$date_safe."')";
						
                $conn->query($sql);
		
            
        }
    }
}

$conn->close();

// Redirect with confirmation
echo "<script>alert('Entries submitted successfully.');// window.location.href='pd.php';</script>";
echo $sql;
?>
