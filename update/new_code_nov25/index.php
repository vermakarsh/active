<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SSIPMT Faculty Research Activity System - Login</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      margin: 0;
      padding: 0;
      background: #f3f4f6;
      font-family: 'Inter', sans-serif;
    }

    .container {
      display: flex;
      height: 100vh;
      width: 100%;
    }

    /* LEFT SECTION – FORM */
    .left-section {
      flex: 1;
      background: #ffffff;
      padding: 80px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .logo {
      width: 150px;
      margin-bottom: 30px;
    }

    h1 {
      font-size: 36px;
      font-weight: 700;
      margin-bottom: 10px;
      color: #111827;
    }

    h3 {
      font-size: 16px;
      color: #6b7280;
      margin-bottom: 30px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-label {
      font-size: 14px;
      font-weight: 600;
      color: #374151;
    }

    .form-input {
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      border: 1px solid #d1d5db;
      font-size: 15px;
      margin-top: 6px;
    }

    .btn-primary {
      width: 100%;
      background: #f97316;
      padding: 14px;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      color: white;
      font-weight: 600;
      cursor: pointer;
      margin-top: 10px;
    }

    .auth-link {
      text-align: center;
      margin-top: 20px;
      font-size: 15px;
      color: #6b7280;
    }

    .auth-link a {
      color: #f97316;
      font-weight: bold;
      text-decoration: none;
    }

    /* RIGHT SECTION – IMAGE WITH ORANGE OVERLAY */
    .right-section {
      flex: 1;
      position: relative;
      background-image: url('ssipmt-admin.jpg');
      background-size: cover;
      background-position: center;
      overflow: hidden;
    }

    /* ORANGE OVERLAY */
    .right-section::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(255, 102, 0, 0.55); /* THE ORANGE SHADE */
      z-index: 1;
    }

    /* Blue Info Box */
    .info-box {
      position: absolute;
      bottom: 50px;
      left: 50%;
      transform: translateX(-50%);
      background: rgba(0, 53, 128, 0.85);
      padding: 25px 40px;
      border-radius: 20px;
      color: white;
      text-align: center;
      width: 80%;
      z-index: 2;
    }

    .info-box h2 {
      font-size: 22px;
      font-weight: 700;
      margin-bottom: 5px;
    }

    .info-box p {
      font-size: 14px;
      opacity: 0.9;
    }

    @media(max-width: 900px) {
      .container {
        flex-direction: column;
      }
      .right-section {
        height: 40vh;
      }
      .left-section {
        height: auto;
        padding: 40px;
      }
    }
  </style>
</head>

<body>

<div class="container">

  <!-- LEFT SIDE – FORM -->
  <div class="left-section">

    <img src="ssipmt-logo.jpg" class="logo">

    <h1>Faculty Login</h1>
    <h3>Welcome back! Please enter your details.</h3>

    <form method="POST" action="login.php">

      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-input" placeholder="Enter your email address" required>
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-input" placeholder="Enter you password" required>
      </div>

      <button type="submit" class="btn-primary">Sign In</button>

      <div class="auth-link">
        Don't have an account? <a href="register.php">Create Account</a>
      </div>

    </form>

  </div>

  <!-- RIGHT SIDE – IMAGE + ORANGE OVERLAY -->
  <div class="right-section">
    <div class="info-box">
      <h2>Shri Shankaracharya Institute of Professional<br>Management & Technology</h2>
      <p>Empowering future leaders in technology and management</p>
    </div>
  </div>

</div>

</body>
</html>
