<?php
include("new_d.php");
?>
<!-- Main Content Area -->
<main class="main-content" id="mainContent">
  <style>
    /* Simple center alignment */
    .main-content {
      margin-left: 280px !important;
      padding: 20px !important;
      min-height: calc(100vh - 100px) !important;
      background: var(--gray-50) !important;
    }

    @media (max-width: 1199px) {
      .main-content {
        margin-left: 0 !important;
      }
    }

    .container {
      max-width: 800px;
      width: 100%;
      background: #ffffff;
      margin: 20px auto;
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

    textarea, input[type="date"],select,file {
      width: 100%;
      padding: 10px 12px;
      margin-top: 6px;
      border-radius: 8px;
      border: 1px solid #e2e8f0;
      background: #ffffff;
      font-size: 14px;
      transition: border-color 0.3s ease;
    }

    textarea:focus, input[type="date"]:focus {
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

    @media (max-width: 1199px) {
      .main-content {
        margin-left: 0 !important;
      }
    }

    @media (max-width: 768px) {
      .main-content {
        padding: 15px !important;
      }
      
      .container {
        padding: 20px;
        margin: 10px auto;
        max-width: 100%;
      }
      
      h4 {
        font-size: 20px;
        margin-bottom: 20px;
      }
      
      .entry-block {
        padding: 15px;
        margin-bottom: 15px;
      }
      
      textarea {
        min-height: 50px;
      }
    }

    @media (max-width: 600px) {
      .container {
        padding: 15px;
        margin: 5px;
        border-radius: 10px;
      }
      
      h4 {
        font-size: 18px;
        padding-left: 8px;
      }
      
      .entry-block {
        padding: 12px;
        margin-bottom: 12px;
      }
      
      label {
        font-size: 14px;
      }
      
      textarea, input[type="date"] {
        padding: 8px 10px;
        font-size: 14px;
      }
      
      .btn {
        width: 100%;
        text-align: center;
        padding: 12px;
        font-size: 16px;
      }
    }

    @media (max-width: 480px) {
      .main-content {
        padding: 10px !important;
      }
      
      .container {
        padding: 10px;
        margin: 0;
        border-radius: 8px;
      }
      
      h4 {
        font-size: 16px;
        margin-bottom: 15px;
      }
      
      .entry-block {
        padding: 10px;
        margin-bottom: 10px;
      }
      
      input[type="checkbox"] {
        transform: scale(1.1);
      }
    }
  </style>

  <div class="container">
    <form method="post" action="submit4.php" enctype="multipart/form-data">
      <h4>Member Board of Studies</h4>

      <!-- Repeat this block per activity -->
      <div class="entry-block">
        <label><input type="checkbox" onchange="toggleField(this, 'bos')">BOS</label>
        <textarea name="bos[]" id="bos" disabled placeholder="BOS"></textarea>
      </div>

      <input type="submit" class="btn" value="Submit All Entries">
    </form>
  </div>
</main>

<script>
  function toggleField(checkbox, fieldId) {
    const textarea = document.getElementById(fieldId);
    textarea.disabled = !checkbox.checked;
  }
</script>