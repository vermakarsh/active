<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include("connection.php");

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// ✅ Now expecting 'aid' and file named 'file'
if (empty($_POST['aid'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing activity ID']);
    exit();
}

$aid = intval($_POST['aid']);
$user_id = $_SESSION['user_id'];
$st=$_POST['st'];
$timestamp = date("Y-m-d_H-i-s");
$upload_dir = "uploads/";

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

$target_file = $upload_dir . $user_id . "_" . $aid . "_" . $timestamp . ".pdf";

// ✅ Expect file under name 'file', not 'file15'
if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'No file uploaded or invalid file.']);
    exit();
}

$file = $_FILES['file'];

// Validate file type and size
if ($file['size'] > 5 * 1024 * 1024) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'File too large. Max 5MB allowed.']);
    exit();
}

if ($file['type'] !== 'application/pdf') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Only PDF files are allowed.']);
    exit();
}

// Move file
if (move_uploaded_file($file['tmp_name'], $target_file)) {
    $stmt = $conn->prepare("UPDATE faculty_activities SET status = '".$st."', file_path = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sii", $target_file, $aid, $user_id);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Upload successful!',
            'file_path' => $target_file
        ]);
    } else {
        @unlink($target_file); // Clean up
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database update failed.']);
    }
    $stmt->close();
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to save file.']);
}

$conn->close();
?>
