<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Research Paper Submission</title>
<style>
  body {
    font-family: 'Inter', 'Segoe UI', sans-serif;
    background: #ffffff;
    margin: 0;
    padding: 0;
  }

  .container {
    max-width: 900px;
    background: #fff;
    margin: 50px auto;
    padding: 40px 50px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  }

  h2 {
    text-align: center;
    color: #1e293b;
    margin-bottom: 30px;
    letter-spacing: 1px;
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
  input[type="number"],
  input[type="url"],
  select {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 15px;
    transition: all 0.3s ease;
    background: #ffffff;
  }

  input:focus, select:focus {
    border-color: #f97316;
    box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
    outline: none;
  }

  .inline-group {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
  }

  .inline-group input {
    width: calc(33% - 10px);
  }

  .checkbox-group {
    margin-top: 8px;
  }

  .checkbox-group label {
    display: inline-block;
    margin-right: 15px;
    font-weight: 500;
    color: #475569;
  }

  .checkbox-group input[type="checkbox"] {
    width: auto;
    margin-right: 5px;
    accent-color: #f97316;
  }

  button {
    background: #f97316;
    color: white;
    border: none;
    padding: 12px 25px;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 20px;
    font-weight: 500;
  }

  button:hover {
    background: #ea580c;
  }

  button[type="reset"] {
    background: #64748b;
    margin-left: 10px;
  }

  button[type="reset"]:hover {
    background: #475569;
  }

  .footer-note {
    text-align: center;
    color: #64748b;
    font-size: 14px;
    margin-top: 20px;
  }

  @media (max-width: 600px) {
    .container {
      padding: 30px 20px;
    }
    
    .inline-group input {
      width: 100%;
    }
  }
</style>
</head>
<body>

<div class="container">
  <h2>Research Paper Submission Form</h2>

  <form action="submit.php" method="post">
    <label>Target Date:</label>
    <input type="date" name="ugc_date" id="ugc_date" required>

    <label>Journal Type:</label>
    <select name="jtype" required>
      <option value="">Select Type</option>
      <option>Scopus</option>
      <option>SCI</option>
      <option>UGC Care</option>
      <option>Other</option>
    </select>

    <label>1. Title of Research Paper:</label>
    <input type="text" name="title" placeholder="Enter full title" required>

    <label>2. Journal Name & Publisher Name:</label>
    <div class="inline-group">
      <input type="text" name="journal" placeholder="Journal name" required>
      <input type="text" name="publisher" placeholder="Publisher name (full)" required>
    </div>

    <label>3. ISSN, Volume, Issue & Pages:</label>
    <div class="inline-group">
      <input type="text" name="issn" placeholder="ISSN (print or online)">
      <input type="text" name="volume" placeholder="Volume (e.g. 12)">
      <input type="text" name="issue" placeholder="Issue (e.g. 3)">
      <input type="text" name="pages" placeholder="Pages (e.g. 123–130)">
    </div>

    <label>4. Month & Year of Publication:</label>
    <div class="inline-group">
      <input type="text" name="pubmonth" placeholder="Month (e.g. July)">
      <input type="number" name="pubyear" placeholder="Year" min="1900" max="2100">
    </div>

    <label>5. DOI / URL Link:</label>
    <input type="url" name="doi" placeholder="https:// or DOI">

    <label>6. Author Role:</label>
    <div class="checkbox-group">
      <label><input type="checkbox" name="author_role[]" value="first"> 1st Author</label>
      <label><input type="checkbox" name="author_role[]" value="other"> Other</label>
      <label><input type="checkbox" name="author_role[]" value="corresponding"> Corresponding Author</label>
    </div>

    <div style="text-align:center;">
      <button type="submit">Submit</button>
      <button type="reset">Reset</button>
    </div>
  </form>


</div>

</body>
</html>
