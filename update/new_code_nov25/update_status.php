<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include("connection.php");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$updated_count = 0;
$errors = [];

if (isset($_POST['status']) && is_array($_POST['status'])) {
    foreach ($_POST['status'] as $id => $status) {
        // Skip empty or "No Change" selections
        if (empty($status) || $status === '') {
            continue;
        }
        
        $id = (int) $id;
        $status = $conn->real_escape_string($status);
        
        // Use prepared statement for better security and error handling
        $stmt = $conn->prepare("UPDATE faculty_activities SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $updated_count++;
            }
        } else {
            $errors[] = "Failed to update activity ID $id: " . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();

// Check if request came from admin dashboard
$redirect_url = 'reports.php'; // default
if (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], 'ad.php') !== false) {
    $redirect_url = 'ad.php';
}

// Provide more detailed feedback
if ($updated_count > 0) {
    echo "<script>alert('Successfully updated $updated_count activity status(es).'); window.location.href='$redirect_url';</script>";
} else if (!empty($errors)) {
    $error_msg = "Errors occurred: " . implode(", ", $errors);
    echo "<script>alert('$error_msg'); window.location.href='$redirect_url';</script>";
} else {
    echo "<script>alert('No status changes were made. Please select a status to update.'); window.location.href='$redirect_url';</script>";
}
?>
