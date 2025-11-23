<?php
include("new_d.php");

include("connection.php");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// Use prepared statement to prevent SQL injection
$stmt = $conn->prepare("SELECT id, activity_type, entry, target_date, status, file_path FROM faculty_activities WHERE user_id = ? ORDER BY activity_type, target_date");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$activities = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $activities[$row['activity_type']][] = $row;
    }
}
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Faculty Activity Completion</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    :root {
      --primary: #4a6fa5;
      --pending: #e9724c;
      --communicated: #f2c464;
      --acceptance: #3eb7ba;
      --completed: #38a678;
      --rejected: #d32f2f;
      --light: #f8f9fa;
      --dark: #212529;
      --gray: #6c757d;
      --border: #ddd;
      --shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f4f8;
      color: var(--dark);
      line-height: 1.6;
    }

    .container {
      max-width: 1100px;
      margin: 30px auto;
      padding: 30px;
      background: #fff;
      border-radius: 16px;
      box-shadow: var(--shadow);
    }

    header h1 {
      font-size: 1.8rem;
      color: var(--primary);
      font-weight: 600;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      margin-bottom: 30px;
      text-align: center;
    }

    .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: var(--primary);
      color: white;
      text-decoration: none;
      padding: 10px 20px;
      border-radius: 8px;
      font-size: 0.95rem;
      margin-bottom: 20px;
      transition: background 0.3s ease;
    }

    .back-btn:hover {
      background: #3a5a8c;
    }

    .activity-group {
      margin-bottom: 40px;
    }

    .activity-title {
      font-size: 1.3rem;
      color: var(--primary);
      border-left: 5px solid var(--primary);
      padding-left: 12px;
      margin: 30px 0 15px 0;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    th {
      background: #f1f3f5;
      color: var(--gray);
      font-weight: 600;
      text-align: left;
      padding: 14px 12px;
    }

    td {
      padding: 14px 12px;
      border-bottom: 1px solid var(--border);
    }

    tr:last-child td {
      border-bottom: none;
    }

    tr:hover {
      background-color: #f8f9fa;
    }

    select[name^="status"] {
      padding: 8px 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      width: 100%;
      font-size: 14px;
      background: white;
    }

    .status-badge {
      padding: 6px 10px;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 500;
      color: white;
      display: inline-block;
    }

    .status-pending       { background: var(--pending); }
    .status-communicated  { background: var(--communicated); }
    .status-acceptance    { background: var(--acceptance); }
    .status-completed     { background: var(--completed); }
    .status-rejected      { background: var(--rejected); }

    .action-btn {
      background: var(--primary);
      color: white;
      border: none;
      padding: 8px 12px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
      transition: background 0.3s;
    }

    .action-btn:hover {
      background: #3a5a8c;
    }

    .file-upload {
      display: flex;
      gap: 10px;
      align-items: center;
    }

    .file-upload input[type="file"] {
      max-width: 180px;
      padding: 6px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .view-file-btn {
      background: var(--acceptance);
      color: white;
      border: none;
      padding: 8px 12px;
      border-radius: 6px;
      cursor: pointer;
    }

    .view-file-btn:hover {
      background: #2d98a0;
    }

    .btn-save {
      background: #38a678;
      color: white;
      border: none;
      padding: 14px 30px;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
      margin-top: 25px;
      font-weight: 500;
      transition: background 0.3s;
      display: flex;
      align-items: center;
      gap: 8px;
      width: auto;
    }

    .btn-save:hover {
      background: #2d8560;
    }

    .empty-state {
      text-align: center;
      padding: 40px 20px;
      color: var(--gray);
      font-size: 1.1rem;
    }

    .empty-state i {
      font-size: 3rem;
      color: #ccc;
      margin-bottom: 10px;
    }

    @media (max-width: 768px) {
      .container {
        padding: 15px;
        margin: 15px;
      }

      table, thead, tbody, th, td, tr {
        display: block;
      }

      th {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0,0,0,0);
        white-space: nowrap;
        border: 0;
      }

      td {
        position: relative;
        padding: 12px;
        border: none;
        border-bottom: 1px solid var(--border);
        text-align: right;
      }

      td::before {
        content: attr(data-label);
        position: absolute;
        left: 12px;
        top: 12px;
        font-weight: bold;
        color: var(--primary);
        text-align: left;
      }

      .file-upload {
        flex-direction: column;
        align-items: stretch;
      }

      .btn-save {
        width: 100%;
        justify-content: center;
      }
    }
  </style>
</head>
<body>
  <div class="container">
   
    <header>
      <h1><i class="fas fa-chalkboard-teacher"></i> Faculty Activity Report</h1>
    </header>

    <!-- Unified form for status updates and file uploads -->
    <form method="post" action="update_status.php" enctype="multipart/form-data">
      <?php if (!empty($activities)): ?>
        <?php foreach ($activities as $type => $entries): ?>
          <div class="activity-group">
            <h3 class="activity-title">
              <i class="fas fa-folder-open"></i>
              <?= htmlspecialchars(strtoupper($type)) ?> ENTRIES
            </h3>
            <table>
              <thead>
                <tr>
                  <th>Activity Entry</th>
                  <th nowrap>Target Date</th>
                  <th nowrap>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($entries as $entry): ?>
                  <tr>
                    <td data-label="Activity Entry"><?= htmlspecialchars($entry['entry']) ?></td>
                    <td data-label="Target Date">
    <?= htmlspecialchars(
        date("d-m-Y", strtotime($entry['target_date']))
    ) ?>
</td>

                    <td data-label="Status">
                      <select id=st<?= $entry['id'] ?> name="status[<?= $entry['id'] ?>]">
                        <option value="Pending" <?= $entry['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="Communicated" <?= $entry['status'] === 'Communicated' ? 'selected' : '' ?>>Communicated</option>
                        <option value="Acceptance" <?= $entry['status'] === 'Acceptance' ? 'selected' : '' ?>>Acceptance</option>
                        <option value="Completed" <?= $entry['status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="Rejected" <?= $entry['status'] === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                      </select>
                    </td>
                    <td data-label="Action">
                      <?php if ($entry['status'] === 'Pending'): ?>
                        <!-- File upload input (no nested form) -->
                        <div class="file-upload">
                          <input type="hidden" name="aid_<?= $entry['id'] ?>" value="1">
<input type="file" accept=".pdf" name="file" id="file_<?= $entry['id'] ?>">
                          <button type="button" class="action-btn" onclick="uploadFile(<?= $entry['id'] ?>)">
                            <i class="fas fa-upload"></i> Upload
                          </button>
                          <span id="status_<?= $entry['id'] ?>" style="font-size:0.85rem; color:#666;"></span>
                        </div>
                      <?php else: ?>
                        <?php if (!empty($entry['file_path'])): ?>
                          <button type="button" class="view-file-btn" onclick="viewFile('<?= htmlspecialchars(addslashes($entry['file_path'])) ?>')">
                            <i class="fas fa-file-alt"></i> View File
                          </button>
                        <?php else: ?>
                          <span style="color: #aaa; font-size: 0.9rem;">No file</span>
                        <?php endif; ?>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endforeach; ?>

        <button type="submit" class="btn-save">
          <i class="fas fa-save"></i> Save All Changes
        </button>
      <?php else: ?>
        <div class="empty-state">
          <i class="fas fa-folder-minus"></i>
          <p>No activity entries found. Please add some activities.</p>
        </div>
      <?php endif; ?>
    </form>
  </div>

  <script>
    // View PDF in a popup
    function viewFile(path) {
      window.open(path, '_blank', 'width=900,height=700,scrollbars=yes,resizable=yes');
    }

    // AJAX file upload function

function uploadFile(entryId) {
    const fileInput = document.getElementById('file_' + entryId);
    const statusSpan = document.getElementById('status_' + entryId);
const st=document.getElementById('st' + entryId).value;
    if (!fileInput.files.length) {
        statusSpan.style.color = 'red';
        statusSpan.textContent = 'Please select a file.';
        return;
    }

    const formData = new FormData();
    formData.append('aid', entryId);           // must be 'aid'
    formData.append('file', fileInput.files[0]); // must be 'file'
 formData.append('st', st);
    statusSpan.textContent = 'Uploading...';

    fetch('ufile.php', {
        method: 'POST',
        body: formData
    })
    .then(r => r.text()) // Use .text() first to debug
    .then(text => {
        console.log('Raw response:', text); // ← Check this in browser console!
        try {
            const data = JSON.parse(text);
            if (data.success) {
                statusSpan.style.color = 'green';
                statusSpan.textContent = 'Uploaded!';
                setTimeout(() => location.reload(), 1000);
            } else {
                throw new Error(data.message);
            }
        } catch (e) {
            statusSpan.style.color = 'red';
            statusSpan.textContent = 'Error: ' + e.message;
        }
    })
    .catch(err => {
        console.error('Fetch error:', err);
        statusSpan.style.color = 'red';
        statusSpan.textContent = 'Network error.';
    });
}


////
  </script>
</body>
</html>
