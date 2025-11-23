<?php
session_start();

// Include your DB connection file (ensure this exists in your project)
include('connection.php');

// Optionally require login — comment/uncomment as needed
// if (!isset($_SESSION['user_id'])) { die('Please log in.'); }
$uid = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

// Validate required fields
if (!isset($_POST['activity_type']) || !isset($_POST['title']) || !isset($_POST['description']) || !isset($_POST['coordinator_role'])) {
    die('❌ Missing required form fields.');
}

// Sanitize / escape inputs using mysqli real_escape_string
$activity_type = $conn->real_escape_string($_POST['activity_type']);
$title = $conn->real_escape_string($_POST['title']);
$description = $conn->real_escape_string($_POST['description']);
$coordinator_role = $conn->real_escape_string($_POST['coordinator_role']);
$start_date = !empty($_POST['start_date']) ? $_POST['start_date'] : NULL;
$end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : NULL;
$mode = isset($_POST['mode']) ? $conn->real_escape_string($_POST['mode']) : NULL;
$partner_name = isset($_POST['partner_name']) ? $conn->real_escape_string($_POST['partner_name']) : NULL;
$country = isset($_POST['country']) ? $conn->real_escape_string($_POST['country']) : NULL;
$contact_person = isset($_POST['contact_person']) ? $conn->real_escape_string($_POST['contact_person']) : NULL;

// Handle file uploads (multiple)
$uploaded_files = array();
$upload_dir = __DIR__ . '/uploads';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if (isset($_FILES['documents'])) {
    for ($i = 0; $i < count($_FILES['documents']['name']); $i++) {
        if ($_FILES['documents']['error'][$i] === UPLOAD_ERR_OK) {
            $tmp = $_FILES['documents']['tmp_name'][$i];
            $name = basename($_FILES['documents']['name'][$i]);
            $ext = pathinfo($name, PATHINFO_EXTENSION);
            // Unique filename to avoid collisions
            $safe = time() . '_' . bin2hex(random_bytes(6)) . ($ext ? '.' . $ext : '');
            $dest = $upload_dir . '/' . $safe;
            if (move_uploaded_file($tmp, $dest)) {
                // store relative path for DB
                $uploaded_files[] = 'uploads/' . $safe;
            }
        }
    }
}
$documents_field = implode(';', $uploaded_files);

// Create simple table if not exists (adjust types as needed)
$create_sql = "CREATE TABLE IF NOT EXISTS international_programs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    activity_type VARCHAR(255),
    title VARCHAR(1024),
    description TEXT,
    coordinator_role VARCHAR(255),
    start_date DATE NULL,
    end_date DATE NULL,
    mode VARCHAR(50),
    partner_name VARCHAR(512),
    country VARCHAR(255),
    contact_person VARCHAR(512),
    documents TEXT,
    uid INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (!$conn->query($create_sql)) {
    // If create fails you can log or continue
    // error_log("Table create failed: " . $conn->error);
}

// Insert the record (prepared statement)
$stmt = $conn->prepare("INSERT INTO international_programs (activity_type, title, description, coordinator_role, start_date, end_date, mode, partner_name, country, contact_person, documents, uid) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    die('Prepare failed: ' . $conn->error);
}

$stmt->bind_param('sssssssssssi',
    $activity_type,
    $title,
    $description,
    $coordinator_role,
    $start_date,
    $end_date,
    $mode,
    $partner_name,
    $country,
    $contact_person,
    $documents_field,
    $uid
);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    ?>
    <script>
        alert('✅ International program saved successfully!');
        window.location.href = 'ip.php';
    </script>
    <?php
    exit;
} else {
    $stmt->close();
    $conn->close();
    ?>
    <script>
        alert('❌ Error saving: <?php echo addslashes($stmt->error); ?>');
        window.location.href = 'ip.php';
    </script>
    <?php
    exit;
}
?>
