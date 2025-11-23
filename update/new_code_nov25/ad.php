<form action="logout.php" method="POST" style="display: inline;">
  <button type="submit" style="background: #d9534f; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; font-size: 14px;">
    <i class="fas fa-sign-out-alt"></i> Logout
  </button>
</form>
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Only allow admin access (optional: check role)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Unauthorized access.");
}

include("connection.php");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Use null coalescing to avoid undefined index warnings
$dept = isset($_GET['department']) && is_string($_GET['department']) ? $conn->real_escape_string($_GET['department']) : '';
$activity = isset($_GET['activity_type']) && is_string($_GET['activity_type']) ? $conn->real_escape_string($_GET['activity_type']) : '';
$status = isset($_GET['status']) && is_string($_GET['status']) ? $conn->real_escape_string($_GET['status']) : '';
$from = isset($_GET['from']) && is_string($_GET['from']) ? $_GET['from'] : '';
$to = isset($_GET['to']) && is_string($_GET['to']) ? $_GET['to'] : '';

// Build dynamic WHERE clause
$where = "WHERE 1=1";
if (!empty($dept)) {
    $where .= " AND u.department = '$dept'";
}
if (!empty($activity)) {
    $where .= " AND a.activity_type = '$activity'";
}
if (!empty($status)) {
    $where .= " AND a.status = '$status'";
}
if (!empty($from) && !empty($to)) {
    $where .= " AND a.target_date BETWEEN '$from' AND '$to'";
}

// Fetch all matching entries with JOIN + file_path
$sql = "SELECT a.id, a.activity_type, a.entry, a.target_date, a.status, a.file_path,
               u.name, u.email, u.department
        FROM faculty_activities a
        JOIN faculty_users u ON a.user_id = u.id
        $where
        ORDER BY user_id,target_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin - Faculty Activity Report</title>
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f7f9;
      padding: 30px;
      margin: 0;
    }
    .container {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      max-width: 1400px;
      margin: auto;
    }
    h2 {
      color: #333;
      margin-bottom: 20px;
    }

    .filter-box {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      margin-bottom: 20px;
      padding: 15px;
      background: #f8f9fa;
      border-radius: 8px;
      align-items: center;
    }
    .filter-box select,
    .filter-box input[type="date"] {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }
    .filter-box button {
      padding: 10px 20px;
      background: #0077cc;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
    }
    .filter-box button:hover {
      background: #005fa3;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
      font-size: 14px;
    }
    th, td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }
    th {
      background-color: #0077cc;
      color: white;
      font-weight: 600;
    }
    tr:nth-child(even) {
      background-color: #ffffff;
    }
    tr:hover {
      background-color: #f1f5f9;
    }

    .file-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 12px;
      background: #d9534f;
      color: white;
      text-decoration: none;
      border-radius: 4px;
      font-size: 13px;
    }
    .file-btn:hover {
      background: #c9302c;
    }
    .no-file {
      color: #aaa;
      font-style: italic;
      font-size: 0.9em;
    }

    @media (max-width: 768px) {
      .filter-box {
        flex-direction: column;
        align-items: stretch;
      }
      .container {
        padding: 15px;
      }
      table, th, td {
        font-size: 13px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2><i class="fas fa-chart-line"></i> Admin - Faculty Activity Report</h2>

    <!-- Filter Form -->
    <form method="get" class="filter-box">
      <select name="department">
        <option value="">All Departments</option>
        <?php
        $departments = ["Comp. Sci. & Engg.","Comp. Sci. & Engg.(AI)","Comp. Sci. & Engg.(Data Science)", "AIML",  "IT", "Civil Engg.", "ET&T", "Mech. Engg.", "MBA","First Year","Accounts","IQAC","TPO"];
        foreach ($departments as $d) {
            $sel = ($dept === $d) ? "selected" : "";
            echo "<option $sel>" . htmlspecialchars($d) . "</option>";
        }
        ?>
      </select>

      <select name="activity_type">
        <option value="">All Activities</option>
        <?php
$result1 = $conn->query("select distinct activity_type from faculty_activities");
$types=array(); 
while ($row1 = $result1->fetch_array())
{        
	array_push($types,$row1[0]);
           
        }
 
        foreach ($types as $t) {
            $sel = ($activity === $t) ? "selected" : "";
            echo "<option $sel>" . htmlspecialchars($t) . "</option>";
        }
        ?>
      </select>

      <select name="status">
        <option value="">All Status</option>
        <?php
        $statuses = ["Pending", "Communicated", "Acceptance", "Completed", "Rejected"];
        foreach ($statuses as $s) {
            $sel = ($status === $s) ? "selected" : "";
            echo "<option $sel>" . htmlspecialchars($s) . "</option>";
        }
        ?>
      </select>

      <input type="date" name="from" value="<?= htmlspecialchars($from) ?>">
      <input type="date" name="to" value="<?= htmlspecialchars($to) ?>">

      <button type="submit"><i class="fas fa-filter"></i> Filter</button>
<button type="button" 
        onclick="window.location.href='ad.php';" 
        style="background: #d9534f; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; font-size: 14px;">
    <i class="fas fa-sync-alt"></i> Refresh
</button>
    <!-- Display Results -->
    <?php if ($result && $result->num_rows > 0): ?>
      <form method="post" action="update_status.php">
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Dept.</th>
            <th>Activity</th>
            <th>Entry</th>
            <th>Target Date</th>
            <th>Current Status</th>
            <th>Update Status</th>
            <th>File</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= htmlspecialchars($row['department']) ?></td>
              <td><?= htmlspecialchars($row['activity_type']) ?></td>
              <td style="max-width: 300px; word-wrap: break-word;"><?= htmlspecialchars(substr($row['entry'], 0, 100)) ?>
                <?php if (strlen($row['entry']) > 100): ?>
                  <span style="color: #666;">...</span>
                <?php endif; ?>
              </td>
              <td nowrap>
                <?php if (!empty($row['target_date'])): ?>
                  <?= htmlspecialchars(date("d-m-Y", strtotime($row['target_date']))) ?>
                <?php else: ?>
                  -
                <?php endif; ?>
              </td>
              <td>
                <span class="status-badge status-<?= strtolower($row['status']) ?>" style="
                  padding: 4px 8px; 
                  border-radius: 12px; 
                  font-size: 12px; 
                  font-weight: bold;
                  <?php
                  switch(strtolower($row['status'])) {
                    case 'pending': echo 'background: #fff3cd; color: #856404; border: 1px solid #ffeaa7;'; break;
                    case 'communicated': echo 'background: #d1ecf1; color: #0c5460; border: 1px solid #b8daff;'; break;
                    case 'acceptance': echo 'background: #d4edda; color: #155724; border: 1px solid #c3e6cb;'; break;
                    case 'completed': echo 'background: #d4edda; color: #155724; border: 1px solid #c3e6cb;'; break;
                    case 'rejected': echo 'background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;'; break;
                  }
                  ?>
                ">
                  <?= htmlspecialchars($row['status']) ?>
                </span>
              </td>
              <td>
                <select name="status[<?= $row['id'] ?>]" style="padding: 6px; border: 1px solid #ccc; border-radius: 4px; font-size: 13px;">
                  <option value="">No Change</option>
                  <option value="Pending" <?= $row['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                  <option value="Communicated" <?= $row['status'] === 'Communicated' ? 'selected' : '' ?>>Communicated</option>
                  <option value="Acceptance" <?= $row['status'] === 'Acceptance' ? 'selected' : '' ?>>Acceptance</option>
                  <option value="Completed" <?= $row['status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                  <option value="Rejected" <?= $row['status'] === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                </select>
              </td>
              <td>
                <?php if (!empty($row['file_path']) && file_exists($row['file_path'])): ?>
                  <a href="<?= htmlspecialchars($row['file_path']) ?>" target="_blank" class="file-btn">
                    <i class="fas fa-file-pdf"></i> View PDF
                  </a>
                <?php else: ?>
                  <span class="no-file">No file</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      
      <div style="margin-top: 20px; text-align: center;">
        <button type="submit" style="
          background: #28a745; 
          color: white; 
          border: none; 
          padding: 12px 30px; 
          border-radius: 6px; 
          cursor: pointer; 
          font-size: 16px;
          font-weight: bold;
        ">
          <i class="fas fa-save"></i> Update Selected Statuses
        </button>
      </div>
      </form>
    <?php else: ?>
      <p>No records found for the selected filters.</p>
    <?php endif; ?>
  </div>
</body>
</html>
