<?php
include("new_d.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Chair / Convening Chair Submission</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Inter', 'Segoe UI', sans-serif;
    }

    body {
      margin: 0;
      background: #ffffff;
      padding: 140px 10px 40px 10px;
    }

    .container {
      max-width: 960px;
      background: #ffffff;
      margin: auto;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    }

    h2 {
      font-size: 24px;
      color: #1e293b;
      border-left: 4px solid #f97316;
      padding-left: 15px;
      margin-bottom: 25px;
      font-weight: 600;
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      display: block;
      font-weight: 600;
      color: #334155;
      margin-bottom: 8px;
    }

    input[type="text"], 
    input[type="date"], 
    select,
    textarea {
      width: 100%;
      padding: 10px 12px;
      border-radius: 8px;
      border: 1px solid #e2e8f0;
      font-size: 15px;
      transition: all 0.3s ease;
      background: #ffffff;
      font-family: inherit;
    }

    input:focus, select:focus, textarea:focus {
      border-color: #f97316;
      outline: none;
      box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
    }

    textarea {
      resize: vertical;
      min-height: 80px;
    }

    button {
      background: #f97316;
      color: white;
      padding: 12px 25px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 20px;
      transition: all 0.3s ease;
      font-weight: 500;
      width: 100%;
    }

    button:hover {
      background: #ea580c;
    }

    @media (max-width: 600px) {
      .container {
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Chair / Convening Chair Details</h2>
    <form action="save_chair.php" method="POST">
        <div class="form-group">
            <label for="category">Category (e.g., Conference, Workshop, FDP, Seminar, Webinar):</label>
            <input type="text" id="category" name="category" placeholder="e.g. Conference" required>
        </div>

        <div class="form-group">
            <label for="event_title">Title of Event:</label>
            <input type="text" id="event_title" name="event_title" required>
        </div>

        <div class="form-group">
            <label for="host_institute">Host Institute / Organiser:</label>
            <input type="text" id="host_institute" name="host_institute" required>
        </div>

        <div class="form-group">
            <label for="platform">Platform (Optional, e.g. Zoom, NPTEL, Google Meet):</label>
            <input type="text" id="platform" name="platform">
        </div>

        <div class="form-group">
            <label for="duration">Duration (dd/mm/yyyy to dd/mm/yyyy):</label>
            <input type="text" id="duration" name="duration" placeholder="e.g. 01/01/2024 to 31/01/2024" required>
        </div>

        <div class="form-group">
            <label for="mode">Mode:</label>
            <select id="mode" name="mode" required>
                <option value="">-- Select Mode --</option>
                <option value="Online">Online</option>
                <option value="Offline">Offline</option>
                <option value="Hybrid">Hybrid</option>
            </select>
        </div>

        <div class="form-group">
            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="">-- Select Role --</option>
                <option value="Chair">Chair</option>
                <option value="Convening Chair">Convening Chair</option>
            </select>
        </div>

        <div class="form-group">
            <label for="other">Other Details (Optional):</label>
            <textarea id="other" name="other"></textarea>
        </div>

        <button type="submit">Submit Chair Record</button>
    </form>
  </div>
</body>
</html>
