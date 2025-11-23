<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Faculty Login & Registration</title>
<style>
  .header-img {
    width: 100%;           /* Full width of screen */
    max-width: 800px;      /* Prevents it from being too large on big screens */
    height: auto;          /* Keeps aspect ratio */
    max-height: 150px;     /* Controls height (reduce size) */
    object-fit: contain;   /* Ensures full image is visible */
    margin-top: 10px;
    border-radius: 10px;   /* Optional: rounded corners */
  }

  /* Center the header image */
  body {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin: 0;
    background: linear-gradient(135deg, #e3f2fd, #f4f7f9);
  }
</style>


 
 <style>
   
    .container {
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      width: 380px;
      margin-top: -40px; /* overlaps slightly with header for style */
      z-index: 1;
    }
    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }
    input, select {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ddd;
      border-radius: 8px;
      transition: 0.3s;
      font-size: 14px;
    }
    input:focus, select:focus {
      border-color: #0077cc;
      box-shadow: 0 0 8px rgba(0,119,204,0.3);
      outline: none;
    }
    button {
      width: 100%;
      padding: 12px;
      background: #0077cc;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #005fa3;
    }
    .switch {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }
    .switch a {
      color: #0077cc;
      text-decoration: none;
      font-weight: bold;
    }
    .switch a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <!-- Header outside the box -->
<img src="header.jpg" alt="Header Banner" class="header-img">
<hr>
<br><br>
<hr>

  <div class="container" id="form-container">

    <!-- Login Form -->
    <form id="login-form" method="post" action="login.php">
      <h2>Faculty Login</h2>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
      <div class="switch">
        Don’t have an account? <a href="#" onclick="toggleForm('register')">Register</a>
      </div>
    </form>

    <!-- Registration Form -->
    <form id="register-form" method="post" action="register.php" style="display: none;">
      <h2>Faculty Registration</h2>
      <input type="text" name="name" placeholder="Full Name" required>
      
      <input 
        type="email" 
        name="email" 
        placeholder="Email (only @ssipmt.com)" 
        pattern="^[a-zA-Z0-9._%+-]+@ssipmt\.com$" 
        required 
        title="Only ssipmt.com email addresses are allowed">
      
      <select name="department" required>
        <option value="">Select Department</option>
        <option>Comp. Sci. & Engg.(AI)</option>
        <option>AIML</option>
        <option>Civil Engg.</option>
        <option>Comp. Sci. & Engg.</option>
        <option>Comp. Sci. & Engg.(Data Science)</option>
        <option>ET&T</option>
        <option>IT</option>
        <option>Mech. Engg.</option>
        <option>First Year</option>
        <option>MBA</option>
      </select>

      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Register</button>
      <div class="switch">
        Already have an account? <a href="#" onclick="toggleForm('login')">Login</a>
      </div>
    </form>
  </div>

  <script>
    function toggleForm(form) {
      document.getElementById('login-form').style.display = (form === 'login') ? 'block' : 'none';
      document.getElementById('register-form').style.display = (form === 'register') ? 'block' : 'none';
    }

    // Extra validation for registration
    document.getElementById("register-form").addEventListener("submit", function(e) {
      const email = this.querySelector("input[name='email']").value.trim();
      if (!email.endsWith("@ssipmt.com")) {
        alert("Only ssipmt.com email addresses are allowed.");
        e.preventDefault();
      }
    });
  </script>

</body>
</html>
