<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Submission Form</title>
<style>
  body {
    font-family: 'Inter', 'Segoe UI', sans-serif;
    background: #ffffff;
    padding: 30px;
    margin: 0;
  }

  .container {
    max-width: 700px;
    margin: 0 auto;
    background: #fff;
    padding: 30px 40px;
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

  input[type="text"], input[type="date"], input[type="url"], input[type="number"] {
    width: 100%;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    font-size: 15px;
    transition: all 0.3s ease;
    background: #ffffff;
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
  }

  button:hover {
    background: #ea580c;
  }
</style>
</head>
<body>

<div class="container">
  <h2>Book Submission Form</h2>
  <form action="save_book.php" method="post">
 <label>Target Date:</label>
    <input type="date" name="book_date" id="ugc_date" required>
    <label>1. Title of the Book:</label>
    <input type="text" name="title" placeholder="Enter book title" required>

    <label>2. Name of Publication & Publisher:</label>
    <input type="text" name="publisher_name" placeholder="Publication & Publisher name" required>

    <label>3. ISBN Number:</label>
    <input type="text" name="isbn" placeholder="Enter ISBN number" required>

    <label>4. Month & Year of Publication:</label>
    <input type="text" name="pub_month" placeholder="Month (e.g. July)">
    <input type="number" name="pub_year" placeholder="Year" min="1000" max="2100">

    <label>5. Publisher Indexing (Scopus/SCI/etc.):</label>
    <input type="text" name="indexing" placeholder="e.g. Scopus, Springer, CRC, Elsevier">

    <label>6. DOI / URL Link:</label>
    <input type="url" name="doi" placeholder="https:// or DOI link">

    <button type="submit">Submit</button>
  </form>
</div>

</body>
</html>
