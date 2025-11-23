<?php
include("new_d.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Teaching & Learning Activities</title>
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
    <form method="post" action="submit1.php" enctype="multipart/form-data">
      <?php 
      include("form4.php");
      ?>
    </form>
  </div>

  <script>
    function toggleField(checkbox, fieldId) {
      const textarea = document.getElementById(fieldId);
      const dateOrYearInput = document.getElementById(fieldId + '_date') || document.getElementById(fieldId + '_year');
      textarea.disabled = !checkbox.checked;
      if (dateOrYearInput) {
        dateOrYearInput.disabled = !checkbox.checked;
      }
    }
  </script>
</body>
</html>
