<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include("connection.php");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Use null coalescing to avoid undefined index warnings
$dept = isset($_GET['department']) ? $_GET['department'] : '';
$activity = isset($_GET['activity_type']) ? $_GET['activity_type'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$from = isset($_GET['from']) ? $_GET['from'] : '';
$to = isset($_GET['to']) ? $_GET['to'] : '';

// Build dynamic WHERE clause
$where = "WHERE 1=1";
if (!empty($dept)) $where .= " AND u.department = '" . $conn->real_escape_string($dept) . "'";
if (!empty($activity)) $where .= " AND a.activity_type = '" . $conn->real_escape_string($activity) . "'";
if (!empty($status)) $where .= " AND a.status = '" . $conn->real_escape_string($status) . "'";
if (!empty($from) && !empty($to)) $where .= " AND a.target_date BETWEEN '$from' AND '$to'";

// Fetch all matching entries with JOIN
$sql = "SELECT a.*, u.name, u.email, u.department
        FROM faculty_activities a
        JOIN faculty_users u ON a.user_id = u.id
        $where
        ORDER BY a.target_date DESC";


$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html>
<head>
  <title>Admin Activity Report</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f7f9;
      padding: 30px;
    }
    .filter-box {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 20px;
    }
    select, input[type="date"] {
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .container {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }
    th {
      background-color: #0077cc;
      color: white;
    }
    tr:nth-child(even) {
      background-color: #ffffff;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Admin - Faculty Activity Report</h2>

  <form method="get" class="filter-box">
    <select name="department">
      <option value="">All Departments</option>
      <?php
  

    $departments =array("Comp. Sci. & Engg.","Comp. Sci. & Engg.(AI)" ,"AIML", "Comp. Sci. & Engg.(Data Science)", "IT", "Civil Engg.", "ET&T", "Mech. Engg.", "MBA");
      foreach ($departments as $d) {
        $sel = ($dept === $d) ? "selected" : "";
        echo "<option $sel>$d</option>";
      }
      ?>
    </select>

    <select name="activity_type">
      <option value="">All Activities</option>
      <?php
      $types = array("UGC", "Scopus", "SCI", "Conference", "FDP", "Books", "Chapters", "Patent");
      foreach ($types as $t) {
        $sel = ($activity === $t) ? "selected" : "";
        echo "<option $sel>$t</option>";
      }
      ?>
    </select>

    <select name="status">
      <option value="">All Status</option>
      <?php
      $statuses =array("Pending", "Communicated", "Acceptance", "Completed", "Rejected");
      foreach ($statuses as $s) {
        $sel = ($status === $s) ? "selected" : "";
        echo "<option $sel>$s</option>";
      }
      ?>
    </select>

    <input type="date" name="from" value="<?php echo htmlspecialchars($from); ?>">
    <input type="date" name="to" value="<?php echo htmlspecialchars($to); ?>">

    <button type="submit">Filter</button>
  </form>

<?php if ($result && $result->num_rows > 0): ?>

    <table>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Dept.</th>
        <th>Activity</th>
        <th>Entry</th>
        <th>Target Date</th>
        <th>Status</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td><?php echo htmlspecialchars($row['email']); ?></td>
          <td><?php echo htmlspecialchars($row['department']); ?></td>
          <td><?php echo htmlspecialchars($row['activity_type']); ?></td>
          <td><?php echo htmlspecialchars($row['entry']); ?></td>
          <td><?php echo htmlspecialchars($row['target_date']); ?></td>
          <td><?php echo htmlspecialchars($row['status']); ?></td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <p>No records found for selected filters.</p>
  <?php endif; ?>
</div>

</body>
</html>
