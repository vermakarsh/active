<?php
// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include("connection.php");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Sanitize inputs
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);
    $password = trim($_POST['password']);

    // Validate
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }
    if (strlen($password) < 6) {
        die("Password must be at least 6 characters.");
    }

    // Hash password
    $hashed_password = $password;

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM faculty_users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        die("An account with this email already exists.");
    }
    $stmt->close();

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO faculty_users (name, email, department, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $department, $hashed_password);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful!'); window.location.href='index.php';</script>";
    } else {
        echo "Registration failed: " . $conn->error;
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SSIPMT Faculty Research Activity System - Register</title>
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Modern Theme CSS -->
  <link rel="stylesheet" href="modern-theme.css">
  
  <!-- Custom Styles for Registration Page -->
  <style>
    body {
      background: #f8fafc;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
      font-family: 'Inter', sans-serif;
    }

    .main-container {
      display: flex;
      background: white;
      border-radius: 1.5rem;
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
      overflow: hidden;
      max-width: 950px;
      width: 100%;
      min-height: 550px;
    }

    .left-section {
      flex: 1;
      background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
      text-align: center;
      color: white;
    }

    .right-section {
      flex: 1;
      padding: 2rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .logo-circle {
      width: 200px;
      height: 200px;
      border-radius: 50%;
      background: white;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 2rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .logo-circle img {
      width: 150px;
      height: 150px;
      object-fit: contain;
    }

    .main-heading {
      font-size: 1.6rem;
      font-weight: 700;
      color: #1f2937;
      margin-bottom: 0.3rem;
      text-align: center;
      line-height: 1.1;
      white-space: nowrap;
    }

    .sub-heading {
      font-size: 1.3rem;
      font-weight: 600;
      color: #f97316;
      margin-bottom: 1.5rem;
      text-align: center;
    }

    .institute-name {
      font-size: 0.9rem;
      font-weight: 600;
      margin-bottom: 0.3rem;
      line-height: 1.3;
    }

    .institute-location {
      font-size: 0.8rem;
      opacity: 0.9;
      font-weight: 500;
    }

    .form-container {
      max-width: 380px;
      width: 100%;
    }

    .form-group {
      margin-bottom: 1rem;
    }

    .form-label {
      display: block;
      font-size: 0.8rem;
      font-weight: 600;
      color: #374151;
      margin-bottom: 0.3rem;
    }

    .form-input, .form-select {
      width: 100%;
      padding: 0.5rem 0.75rem;
      border: 1px solid #d1d5db;
      border-radius: 0.4rem;
      font-size: 0.9rem;
      transition: all 0.2s;
      background: #ffffff;
    }

    .form-input:focus, .form-select:focus {
      outline: none;
      border-color: #f97316;
      ring: 2px solid rgba(249, 115, 22, 0.2);
    }

    .btn-primary {
      width: 100%;
      background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
      color: white;
      padding: 0.6rem 0.8rem;
      border: none;
      border-radius: 0.4rem;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
      margin-bottom: 0.8rem;
    }

    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
    }

    .auth-link {
      text-align: center;
      font-size: 0.875rem;
      color: #6b7280;
    }

    .auth-link a {
      color: #f97316;
      text-decoration: none;
      font-weight: 600;
    }

    .auth-link a:hover {
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .main-container {
        flex-direction: column;
        max-width: 500px;
      }
      
      .right-section {
        order: -1;
        padding: 2rem;
      }
      
      .logo-circle {
        width: 120px;
        height: 120px;
        margin-bottom: 1rem;
      }
      
      .logo-circle img {
        width: 90px;
        height: 90px;
      }
      
      .institute-name {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>
  <div class="main-container">
    <!-- Left Section - Logo and Institute Info -->
    <div class="left-section">
      <div class="logo-circle">
        <img src="ssipmt-logo.svg" alt="SSIPMT Logo" onerror="this.src='ssipmt-logo.jpg'">
      </div>
      <div class="institute-name">Shri Shankaracharya Institute of Professional Management & Technology</div>
      <div class="institute-location">Raipur</div>
    </div>

    <!-- Right Section - Registration Form -->
    <div class="right-section">
      <div class="form-container">
        <h1 class="main-heading">SSIPMT Faculty Research Activity</h1>
        <h2 class="sub-heading">Faculty Registration</h2>
        
        <!-- Registration Form -->
        <form method="post" action="register.php">
          <div class="form-group">
            <label class="form-label" for="name">Full Name</label>
            <input 
              type="text" 
              id="name"
              name="name" 
              class="form-input"
              placeholder="Enter your full name" 
              required>
          </div>

          <div class="form-group">
            <label class="form-label" for="email">Email Address</label>
            <input 
              type="email" 
              id="email"
              name="email" 
              class="form-input"
              placeholder="username@ssipmt.com" 
              pattern="^[a-zA-Z0-9._%+-]+@ssipmt\.com$" 
              required 
              title="Only ssipmt.com email addresses are allowed">
          </div>

          <div class="form-group">
            <label class="form-label" for="department">Department</label>
            <select name="department" id="department" class="form-select" required>
              <option value="">Select your department</option>
              <option value="Comp. Sci. & Engg.(AI)">Computer Science & Engineering (AI)</option>
              <option value="AIML">Artificial Intelligence & Machine Learning</option>
              <option value="Civil Engg.">Civil Engineering</option>
              <option value="Comp. Sci. & Engg.">Computer Science & Engineering</option>
              <option value="Comp. Sci. & Engg.(Data Science)">Computer Science & Engineering (Data Science)</option>
              <option value="ET&T">Electronics & Telecommunication</option>
              <option value="IT">Information Technology</option>
              <option value="Mech. Engg.">Mechanical Engineering</option>
              <option value="First Year">First Year</option>
              <option value="MBA">Master of Business Administration</option>
              <option value="Accounts">Accounts</option>
              <option value="IQAC">IQAC</option>
              <option value="TPO">TPO</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input 
              type="password" 
              id="password"
              name="password" 
              class="form-input"
              placeholder="Create a strong password" 
              minlength="6"
              required>
          </div>
          <div class="form-group">
  <label class="form-label" for="confirm_password">Confirm Password</label>
  <input 
    type="password" 
    id="confirm_password"
    name="confirm_password" 
    class="form-input"
    placeholder="Re-type your password"
    required
    oncopy="return false" 
    onpaste="return false" 
    oncut="return false"
    oncontextmenu="return false">
  <small id="pass_msg" style="color:#dc2626; font-size:0.8rem; display:none;">
    Passwords do not match
  </small>
</div>
          <button type="submit" class="btn-primary">
            Create Account
          </button>

          <div class="auth-link">
            Already have an account? <a href="index.php">Sign In</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
<script>
  const pass = document.getElementById("password");
  const confirmPass = document.getElementById("confirm_password");
  const msg = document.getElementById("pass_msg");
  const submitBtn = document.querySelector("button[type='submit']");

  function validatePasswords() {
    if (confirmPass.value.trim() === "" || pass.value.trim() === "") {
      msg.style.display = "none";
      submitBtn.disabled = true;
      submitBtn.style.opacity = "0.6";
      return;
    }

    if (pass.value !== confirmPass.value) {
      msg.style.display = "block";
      msg.textContent = "Passwords do not match";
      msg.style.color = "#dc2626";
      submitBtn.disabled = true;
      submitBtn.style.opacity = "0.6";
    } else {
      msg.style.display = "block";
      msg.textContent = "Passwords match ✔";
      msg.style.color = "#16a34a";
      submitBtn.disabled = false;
      submitBtn.style.opacity = "1";
    }
  }

  pass.addEventListener("input", validatePasswords);
  confirmPass.addEventListener("input", validatePasswords);

  // Initially disable the button
  submitBtn.disabled = true;
  submitBtn.style.opacity = "0.6";
</script>
