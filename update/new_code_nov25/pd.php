<?php
include("new_d.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Professional Development Activities</title>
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

    h4 {
      font-size: 24px;
      color: #1e293b;
      border-left: 4px solid #f97316;
      padding-left: 10px;
      margin-bottom: 25px;
    }

    .entry-block {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 25px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    label {
      font-weight: 600;
      color: #334155;
      margin-bottom: 6px;
      display: block;
    }

    input[type="checkbox"] {
      transform: scale(1.2);
      margin-right: 8px;
      cursor: pointer;
      accent-color: #f97316;
    }

    textarea, input[type="date"], input[type="text"], input[type="number"], input[type="url"], select, input[type="file"] {
      width: 100%;
      padding: 10px 12px;
      margin-top: 6px;
      border-radius: 8px;
      border: 1px solid #e2e8f0;
      background: #ffffff;
      font-size: 14px;
      transition: border-color 0.3s ease;
    }

    textarea:focus, input[type="date"]:focus, input[type="text"]:focus, input[type="number"]:focus, input[type="url"]:focus, select:focus {
      border-color: #f97316;
      outline: none;
      box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
    }

    textarea {
      resize: vertical;
      min-height: 60px;
    }

    .btn {
      display: inline-block;
      margin-top: 20px;
      padding: 12px 30px;
      background: #f97316;
      color: white;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease;
      font-weight: 500;
    }

    .btn:hover {
      background: #ea580c;
    }

    @media (max-width: 600px) {
      .container {
        padding: 20px;
      }
      .btn {
        width: 100%;
        text-align: center;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <form method="post" action="submit2.php" enctype="multipart/form-data">
      <h4>Professional Development Activities</h4>

      <div class="entry-block">
        <label><input type="checkbox" onchange="toggleField(this, 'conferences_attended')">Conferences Attended</label>
        <textarea name="conferences_attended[]" id="conferences_attended" disabled placeholder="Conferences attended as participant/presenter"></textarea>
        <label>Date:</label>
        <input type="date" name="conferences_attended_date[]" id="conferences_attended_date" disabled>
      </div>

      <div class="entry-block">
        <label><input type="checkbox" onchange="toggleField(this, 'workshops_attended')">Workshops/Seminars Attended</label>
        <textarea name="workshops_attended[]" id="workshops_attended" disabled placeholder="Workshops and seminars attended"></textarea>
        <label>Date:</label>
        <input type="date" name="workshops_attended_date[]" id="workshops_attended_date" disabled>
      </div>

      <div class="entry-block">
        <label><input type="checkbox" onchange="toggleField(this, 'fdp_attended')">FDP Attended</label>
        <textarea name="fdp_attended[]" id="fdp_attended" disabled placeholder="Faculty Development Programs attended"></textarea>
        <label>Date:</label>
        <input type="date" name="fdp_attended_date[]" id="fdp_attended_date" disabled>
      </div>

      <div class="entry-block">
        <label><input type="checkbox" onchange="toggleField(this, 'certifications')">Professional Certifications</label>
        <textarea name="certifications[]" id="certifications" disabled placeholder="Professional certifications obtained"></textarea>
        <label>Completion Date:</label>
        <input type="date" name="certifications_date[]" id="certifications_date" disabled>
      </div>

      <div class="entry-block">
        <label><input type="checkbox" onchange="toggleField(this, 'online_courses')">Online Courses Completed</label>
        <textarea name="online_courses[]" id="online_courses" disabled placeholder="Online courses completed (Coursera, edX, NPTEL, etc.)"></textarea>
        <label>Completion Date:</label>
        <input type="date" name="online_courses_date[]" id="online_courses_date" disabled>
      </div>

      <div class="entry-block">
        <label><input type="checkbox" onchange="toggleField(this, 'skill_development')">Skill Development Activities</label>
        <textarea name="skill_development[]" id="skill_development" disabled placeholder="New skills learned or enhanced"></textarea>
        <label>Date:</label>
        <input type="date" name="skill_development_date[]" id="skill_development_date" disabled>
      </div>

      <input type="submit" class="btn" value="Submit All Entries">
    </form>
  </div>

  <script>
    function toggleField(checkbox, fieldId) {
      const textarea = document.getElementById(fieldId);
      const dateInput = document.getElementById(fieldId + '_date');
      textarea.disabled = !checkbox.checked;
      dateInput.disabled = !checkbox.checked;
    }
  </script>
</body>
</html>
