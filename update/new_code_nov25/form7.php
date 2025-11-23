<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop / Seminar / Conference</title>
    <link rel="stylesheet" href="form-template.css">
    <style>
        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 8px;
            margin-bottom: 10px;
        }
        
        .radio-group label {
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
            margin: 0;
        }
        
        .radio-group input[type="radio"] {
            width: auto;
            margin: 0;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Event Submission Form</h2>
    <form action="save_event.php" method="POST">

        <!-- Target Date -->
        <div class="form-group">
            <label for="target_date">Target Date:</label>
            <input type="date" id="target_date" name="target_date">
        </div>

        <!-- Category -->
        <div class="form-group">
            <label>Category:</label>
            <div class="radio-group">
                <label><input type="radio" id="workshop" name="category" value="Workshop" required> Workshop</label>
                <label><input type="radio" id="seminar" name="category" value="Seminar"> Seminar</label>
                <label><input type="radio" id="conference" name="category" value="Conference"> Conference</label>
            </div>
        </div>

        <!-- Title -->
        <div class="form-group">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" required>
        </div>

        <!-- Host Institute / Organiser -->
        <div class="form-group">
            <label for="host_institute">Host Institute / Organiser:</label>
            <input type="text" id="host_institute" name="host_institute" required>
        </div>

        <!-- Duration -->
        <div class="form-group">
            <label for="duration">Duration (dd/mm/yyyy to dd/mm/yyyy):</label>
            <input type="text" id="duration" name="duration" placeholder="e.g. 01/01/2024 to 31/01/2024" required>
        </div>

        <!-- Mode -->
        <div class="form-group">
            <label for="mode">Mode:</label>
            <select id="mode" name="mode" required>
                <option value="">-- Select Mode --</option>
                <option value="Online">Online</option>
                <option value="Offline">Offline</option>
                <option value="Hybrid">Hybrid</option>
            </select>
        </div>

        <!-- Role -->
        <div class="form-group">
            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="">-- Select Role --</option>
                <option value="Participant">Participant</option>
                <option value="Keynote Speaker">Keynote Speaker</option>
                <option value="Resource Person">Resource Person</option>
            </select>
        </div>

        <!-- Other -->
        <div class="form-group">
            <label for="other">Other Details (Optional):</label>
            <textarea id="other" name="other"></textarea>
        </div>

        <button type="submit">Submit Event</button>
    </form>
</div>
</body>
</html>