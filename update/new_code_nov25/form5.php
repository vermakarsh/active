<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FDP Submission Form</title>
    <style>
      body {
        font-family: 'Inter', 'Segoe UI', sans-serif;
        background: #ffffff;
        margin: 0;
        padding: 30px;
      }

      .container {
        max-width: 700px;
        margin: 0 auto;
        background: #fff;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      }

      h2 {
        text-align: center;
        color: #1e293b;
        margin-bottom: 30px;
        border-left: 4px solid #f97316;
        padding-left: 15px;
        font-weight: 600;
      }

      label {
        display: block;
        font-weight: 600;
        margin: 15px 0 8px;
        color: #334155;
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
        margin-bottom: 10px;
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

      .form-group {
        margin-bottom: 15px;
      }

      @media (max-width: 600px) {
        .container {
          padding: 30px 20px;
        }
      }
    </style>
</head>
<body>
<div class="container">
    <h2>FDP (Faculty Development Program) Information</h2>
    <form action="save_fdp.php" method="POST">
	
	 <div class="form-group">
            <label for="fdp_title">Target Date:</label>
            <input type="date" id="target_date" name="target_date" required>
        </div>
        <div class="form-group">
            <label for="fdp_title">Title of FDP:</label>
            <input type="text" id="fdp_title" name="fdp_title" required>
        </div>

        <div class="form-group">
            <label for="organiser">Organiser / Host Institute:</label>
            <input type="text" id="organiser" name="organiser" required>
        </div>

        <div class="form-group">
            <label for="duration">Duration (dd/mm/yyyy to dd/mm/yyyy):</label>
            <input type="text" id="duration" name="duration" placeholder="e.g. 01/01/2024 to 31/01/2024" required>
        </div>

        <div class="form-group">
            <label for="platform">Platform (NPTEL / SWAYAM etc.):</label>
            <input type="text" id="platform" name="platform" required>
        </div>

        <div class="form-group">
            <label for="mode">Mode (Online / Offline / Hybrid):</label>
            <select id="mode" name="mode" required>
                <option value="">-- Select Mode --</option>
                <option value="Online">Online</option>
                <option value="Offline">Offline</option>
                <option value="Hybrid">Hybrid</option>
            </select>
        </div>

        <div class="form-group">
            <label for="other">Other:</label>
            <textarea id="other" name="other"></textarea>
        </div>

        <button type="submit">Submit FDP</button>
    </form>
</div>
</body>
</html>