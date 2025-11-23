<?php
include("new_d.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Faculty Activity Submission</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Inter', 'Segoe UI', sans-serif;
    }

    /* Mobile-First Responsive Layout */
    body {
      margin: 0;
      background: #ffffff;
      padding: 70px 10px 20px 10px;
    }

    .container {
      max-width: 100%;
      background: #ffffff;
      margin: 10px auto;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    h4 {
      font-size: 18px;
      color: #1e293b;
      border-left: 3px solid #f97316;
      padding-left: 8px;
      margin-bottom: 15px;
      line-height: 1.3;
    }

    .entry-block {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 15px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    label {
      font-weight: 600;
      color: #334155;
      margin-bottom: 8px;
      display: block;
      font-size: 14px;
      line-height: 1.4;
      cursor: pointer;
    }

    input[type="radio"] {
      transform: scale(1.3);
      margin-right: 10px;
      cursor: pointer;
      accent-color: #f97316;
    }

    /* Radio button responsiveness */
    .radio-group {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    /* Form submission buttons */
    .btn, input[type="submit"], input[type="reset"] {
      width: 100%;
      padding: 15px;
      background: #f97316;
      color: white;
      font-size: 16px;
      font-weight: 500;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease;
      margin-top: 10px;
      text-align: center;
    }

    .btn:hover, input[type="submit"]:hover {
      background: #ea580c;
    }

    input[type="reset"] {
      background: #64748b;
      margin-top: 5px;
    }

    input[type="reset"]:hover {
      background: #475569;
    }

    /* Tablet Styles */
    @media (min-width: 481px) {
      body {
        padding: 90px 20px 30px 20px;
      }
      
      .container {
        max-width: 600px;
        padding: 25px;
        margin: 20px auto;
      }
      
      h4 {
        font-size: 20px;
        margin-bottom: 20px;
      }
      
      .entry-block {
        padding: 20px;
        margin-bottom: 20px;
      }
      
      .radio-group {
        flex-direction: row;
        flex-wrap: wrap;
        gap: 15px;
      }
      
      .radio-group label {
        flex: 1;
        min-width: 200px;
      }
      
      .btn, input[type="submit"], input[type="reset"] {
        width: auto;
        min-width: 150px;
        display: inline-block;
        margin: 10px 5px;
      }
    }

    /* Desktop Styles */
    @media (min-width: 769px) {
      .container {
        max-width: 700px;
        padding: 30px;
      }
      
      h4 {
        font-size: 22px;
      }
      
      .radio-group {
        gap: 20px;
      }
    }

    /* Large Desktop */
    @media (min-width: 1200px) {
      body {
        padding: 140px 10px 40px 290px;
      }
      
      .container {
        max-width: 900px;
        padding: 40px;
      }
      
      h4 {
        font-size: 24px;
        margin-bottom: 25px;
      }
      
      .entry-block {
        padding: 25px;
        margin-bottom: 25px;
      }
    }
      margin-bottom: 6px;
      display: block;
    }

    input[type="checkbox"] {
      transform: scale(1.2);
      margin-right: 8px;
      cursor: pointer;
      accent-color: #f97316;
    }

    textarea, input[type="date"],input[type="text"],input[type="number"],input[type="url"],select,file {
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

    .back-btn {
      display: inline-block;
      margin-bottom: 20px;
      background: #64748b;
      color: #fff;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 8px;
      transition: background 0.3s ease;
    }

    .back-btn:hover {
      background: #475569;
    }

    @media (max-width: 600px) {
      .container {
        padding: 20px;
      }
      .btn, .back-btn {
        width: 100%;
        text-align: center;
      }
    }

    .publications-nav {
      background: #fff7ed;
      border: 1px solid #fed7aa;
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 30px;
    }

    .publications-nav h5 {
      color: #ea580c;
      font-weight: 600;
      margin-bottom: 15px;
      font-size: 18px;
    }

    .radio-options {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 15px;
    }

    .radio-option {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 10px;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .radio-option:hover {
      background: #fef2f2;
    }

    .radio-option input[type="radio"] {
      accent-color: #f97316;
      margin: 0;
      transform: scale(1.1);
    }

    .radio-option label {
      margin: 0;
      cursor: pointer;
      color: #334155;
      font-weight: 500;
    }

    /* Button alignment styles for included forms */
    .entry-block form {
      width: 100%;
    }

    .entry-block button[type="submit"],
    .entry-block button[type="reset"],
    .entry-block .btn {
      display: inline-block;
      margin: 10px 5px;
      padding: 12px 30px;
      background: #f97316;
      color: white;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease;
      font-weight: 500;
      min-width: 120px;
    }

    .entry-block button[type="reset"] {
      background: #64748b;
    }

    .entry-block button[type="submit"]:hover,
    .entry-block .btn:hover {
      background: #ea580c;
    }

    .entry-block button[type="reset"]:hover {
      background: #475569;
    }

    /* Center align buttons */
    .entry-block form > div:last-child,
    .entry-block form > div[style*="text-align:center"] {
      text-align: center !important;
      margin-top: 20px;
    }

    /* Override any width settings from included forms */
    .entry-block button {
      width: auto !important;
    }

    @media (max-width: 600px) {
      .entry-block button[type="submit"],
      .entry-block button[type="reset"],
      .entry-block .btn {
        width: 100%;
        margin: 5px 0;
      }
    }
	
	
	
	
  </style>
  <script>
  function active(a)
  {
	 document.getElementById('p1').style.display = 'none';
document.getElementById('p2').style.display = 'none';
document.getElementById('p3').style.display = 'none';
document.getElementById('p4').style.display = 'none';
document.getElementById('p5').style.display = 'none';
document.getElementById('p6').style.display = 'none';

document.getElementById('p' + a).style.display = 'block';


	  
  }
  function noactive()
  {
	   document.getElementById('p1').style.display = 'none';
document.getElementById('p2').style.display = 'none';
document.getElementById('p3').style.display = 'none';
document.getElementById('p4').style.display = 'none';
document.getElementById('p5').style.display = 'none';
document.getElementById('p6').style.display = 'none';

  }
  </script>
</head>
<body onload=noactive();>


  <div class="container">
    <h4>Publications & Research Activities</h4>
    
    <div class="publications-nav">
      <h5>Select Publication Type:</h5>
      <div class="radio-options">
        <div class="radio-option">
          <input type="radio" name="r1" id="research_paper" onclick="active(1)">
          <label for="research_paper">Research Paper</label>
        </div>
        <div class="radio-option">
          <input type="radio" name="r1" id="book" onclick="active(2)">
          <label for="book">Book</label>
        </div>
        <div class="radio-option">
          <input type="radio" name="r1" id="book_chapter" onclick="active(3)">
          <label for="book_chapter">Book Chapter</label>
        </div>
        <div class="radio-option">
          <input type="radio" name="r1" id="fdp" onclick="active(4)">
          <label for="fdp">FDP</label>
        </div>
        <div class="radio-option">
          <input type="radio" name="r1" id="patent" onclick="active(5)">
          <label for="patent">Patent</label>
        </div>
        <div class="radio-option">
          <input type="radio" name="r1" id="workshop" onclick="active(6)">
          <label for="workshop">Workshop</label>
        </div>
      </div>
    </div>

      <!-- Repeat this block per activity -->
      <div class="entry-block" id=p1 style='visibility:none'>
       
		<?php
		include("form1.php");
		?>
      </div>

      

      <div class="entry-block" id=p6 style='visibility:none'>
       <?php
		include("form7.php");
		?>
      </div>

      <div class="entry-block" id=p4 style='visibility:none'>
       
        <?php
		include("form5.php");
		?>
      </div>

      <div class="entry-block"  id=p2 style='visibility:none'>
       <?php
		include("form2.php");
		?>
      </div>

      <div class="entry-block"  id=p3 style='visibility:none'>
         <?php
		include("form3.php");
		?>
      </div>

      <div class="entry-block" id=p5 style='visibility:none'>
         <?php
		include("form6.php");
		?>
      </div>

  </div>

  <script>
    function toggleField(checkbox, fieldId) {
      const textarea = document.getElementById(fieldId);
      const dateInput = document.getElementById(fieldId + '_date');
const sbtn=document.getElementById('sbtn');
      textarea.disabled = !checkbox.checked;
      dateInput.disabled = !checkbox.checked;
	

    }
function toggleField1(checkbox, fieldId) {
      const textarea = document.getElementById(fieldId);
      const dateInput = document.getElementById(fieldId + '_date');
  const ptype = document.getElementById(fieldId + '_type');
      textarea.disabled = !checkbox.checked;
      dateInput.disabled = !checkbox.checked;
ptype.disabled = !checkbox.checked;
const sbtn=document.getElementById('sbtn');
    
}
  </script>

</body>
</html>
