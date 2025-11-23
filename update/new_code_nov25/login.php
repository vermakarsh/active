<?php 
if (!session_start()) {
    session_start();
}
include("connection.php");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = trim($_POST['email']);
$password = trim($_POST['password']);
if($email=="iqac@ssipmt.com" && $password=="myadmin123")
{
     $_SESSION['user_id'] = "admin";
 $_SESSION['role'] = "admin";
	 header("Location: ad.php");
        exit();
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format.");
}

$query = "SELECT id, name, email, password, department FROM faculty_users WHERE email = ?";
$stmt = $conn->prepare($query);

// Check if prepare failed
if (!$stmt) {
    die("Prepare failed: " . $conn->error);  // Shows the actual SQL error
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Use password_verify only if passwords are hashed
    if (($password==$user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['department'] = $user['department_name'];

        header("Location: dashboard.php");
        exit();
    } else {
        echo "Incorrect password.";
    }
} else {
    echo "No user found with that email.";
}
?>
