<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patent Submission Form</title>
    <link rel="stylesheet" href="form-template.css">
</head>
<body>
<div class="container">
    <h2>Patent Information</h2>
    <form action="save_patent.php" method="POST">
		 <div class="form-group">
            <label for="target_date">Target Date:</label>
            <input type="date" id="target_date" name="target_date" required>
        </div>
        <div class="form-group">
            <label for="invention_title">Title of the Invention:</label>
            <input type="text" id="invention_title" name="invention_title" required>
        </div>

        <div class="form-group">
            <label for="application_number">Application Number:</label>
            <input type="text" id="application_number" name="application_number" required>
        </div>

        <div class="form-group">
            <label for="filing_date">Filing Date:</label>
            <input type="date" id="filing_date" name="filing_date" required>
        </div>

        <div class="form-group">
            <label for="publication_date">Publication Date:</label>
            <input type="date" id="publication_date" name="publication_date">
        </div>

        <div class="form-group">
            <label for="patent_category">Patent Category:</label>
            <select id="patent_category" name="patent_category" required>
                <option value="">-- Select Category --</option>
                <option value="Utility">Utility</option>
                <option value="Grant">Grant</option>
                <option value="Design">Design</option>
            </select>
        </div>

        <div class="form-group">
            <label for="country">Country:</label>
            <input type="text" id="country" name="country" placeholder="e.g. India, USA, etc." required>
        </div>

        <div class="form-group">
            <label for="other">Other Details (Optional):</label>
            <textarea id="other" name="other"></textarea>
        </div>

        <button type="submit">Submit Patent</button>
    </form>
</div>
</body>
</html>