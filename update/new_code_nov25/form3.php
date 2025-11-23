<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Chapter Submission</title>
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
  input[type="url"], 
  input[type="number"] {
    width: 100%;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    font-size: 15px;
    transition: all 0.3s ease;
    background: #ffffff;
    margin-bottom: 10px;
  }

  input:focus {
    border-color: #f97316;
    outline: none;
    box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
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
      padding: 30px 20px;
    }
  }
</style>
</head>
<body>
<div class="container">
<h2>Book Chapter Submission Form</h2>
<form action="save_book_chapter.php" method="POST">

 <label>Target Date:</label><br>
    <input type="date" name="target_date" required><br><br>
    <label>Chapter Title:</label><br>
    <input type="text" name="chapter_title" required><br><br>

    <label>Book Title:</label><br>
    <input type="text" name="book_title" required><br><br>

    <label>Publisher Name:</label><br>
    <input type="text" name="publisher_name"><br><br>

    <label>ISBN:</label><br>
    <input type="text" name="isbn"><br><br>

    <label>Month of Publication:</label><br>
    <input type="text" name="pub_month"><br><br>

    <label>Year of Publication:</label><br>
    <input type="number" name="pub_year" min="1900" max="2100"><br><br>

    <label>DOI / URL Link:</label><br>
    <input type="url" name="doi_url"><br><br>

    <label>Indexing (Scopus, Web of Science, etc.):</label><br>
    <input type="text" name="indexing"><br><br>

    <button type="submit">Submit</button>
</form>
</div>
</body>
</html>
