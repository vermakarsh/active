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
$activities = array('bos');

// Loop through each activity and insert with target date
foreach ($activities as $activity) {
    if (!empty($_POST[$activity]) && is_array($_POST[$activity])) {
        

        foreach ($_POST[$activity] as $i => $entry) {
            $entry = trim($entry);
            
	    if($activity=="bos")
	{
		$activity="Member Board of Studies";

	}


$st="Pending";




            if (!empty($entry)) {
                $entry_safe = $conn->real_escape_string($entry);
                

                $sql = "INSERT INTO faculty_activities (user_id, activity_type, entry,status,target_date) 
                        VALUES ('$user_id', '$activity', '$entry_safe','".$st."',now())";
                $conn->query($sql);
		
            }
        }
    }
}

$conn->close();

// Redirect with confirmation
echo "<script>alert('Entries submitted successfully.'); window.location.href='bos.php';</script>";
?>
