<?php
session_start();
include("connection.php");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];
$email = $_SESSION['email'];

// Fetch user activities
$stmt = $conn->prepare("SELECT id, activity_type, entry, target_date, status, file_path FROM faculty_activities WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$activities = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $activities[] = $row;
    }
}

// Get activity counts by type
$activity_counts = [];
$stmt_counts = $conn->prepare("SELECT activity_type, COUNT(*) as count FROM faculty_activities WHERE user_id = ? GROUP BY activity_type");
$stmt_counts->bind_param("i", $user_id);
$stmt_counts->execute();
$counts_result = $stmt_counts->get_result();

while ($row = $counts_result->fetch_assoc()) {
    $activity_counts[$row['activity_type']] = $row['count'];
}

$conn->close();

// Include our navigation header
include("new_d.php");
?>

<div class="reports-content">
  <div class="page-header">
    <div class="header-content">
      <div class="header-left">
        <h1 class="page-title">
          <span class="material-icons">analytics</span>
          Faculty Activity Reports
        </h1>
        <p class="page-subtitle">View and manage your research activities, publications, and submissions</p>
      </div>
      <div class="header-actions">
        <button class="btn-secondary" onclick="window.print()">
          <span class="material-icons">print</span>
          Print Report
        </button>
        <button class="btn-primary" onclick="exportToPDF()">
          <span class="material-icons">download</span>
          Export PDF
        </button>
      </div>
    </div>
  </div>

  <!-- Statistics Cards -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon research">
        <span class="material-icons">article</span>
      </div>
      <div class="stat-content">
        <div class="stat-number"><?php echo isset($activity_counts['research']) ? $activity_counts['research'] : 0; ?></div>
        <div class="stat-label">Research Papers</div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon teaching">
        <span class="material-icons">school</span>
      </div>
      <div class="stat-content">
        <div class="stat-number"><?php echo isset($activity_counts['teaching']) ? $activity_counts['teaching'] : 0; ?></div>
        <div class="stat-label">Teaching Activities</div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon development">
        <span class="material-icons">workspace_premium</span>
      </div>
      <div class="stat-content">
        <div class="stat-number"><?php echo isset($activity_counts['professional']) ? $activity_counts['professional'] : 0; ?></div>
        <div class="stat-label">Professional Dev</div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon leadership">
        <span class="material-icons">supervisor_account</span>
      </div>
      <div class="stat-content">
        <div class="stat-number"><?php echo isset($activity_counts['leadership']) ? $activity_counts['leadership'] : 0; ?></div>
        <div class="stat-label">Leadership</div>
      </div>
    </div>
  </div>

  <!-- Filters Section -->
  <div class="filters-section">
    <div class="filters-header">
      <h3>Filter Activities</h3>
    </div>
    <div class="filters-grid">
      <div class="filter-group">
        <label for="statusFilter">Filter by Status</label>
        <select id="statusFilter" class="form-select">
          <option value="">All Statuses</option>
          <option value="Pending">Pending</option>
          <option value="Communicated">Communicated</option>
          <option value="Acceptance">Acceptance</option>
          <option value="Completed">Completed</option>
          <option value="Rejected">Rejected</option>
        </select>
      </div>

      <div class="filter-group">
        <label for="typeFilter">Filter by Type</label>
        <select id="typeFilter" class="form-select">
          <option value="">All Types</option>
          <option value="research">Research</option>
          <option value="teaching">Teaching</option>
          <option value="professional">Professional</option>
          <option value="leadership">Leadership</option>
          <option value="board">Board of Studies</option>
          <option value="convening">Convening</option>
          <option value="miscellaneous">Miscellaneous</option>
        </select>
      </div>

      <div class="filter-group">
        <label for="dateFilter">Filter by Date</label>
        <input type="month" id="dateFilter" class="form-input">
      </div>

      <div class="filter-actions">
        <button class="btn-secondary" onclick="clearFilters()">
          <span class="material-icons">clear</span>
          Clear Filters
        </button>
      </div>
    </div>
  </div>

  <!-- Activities Table -->
  <div class="activities-section">
    <div class="section-header">
      <h3>All Activities</h3>
      <div class="section-actions">
        <button class="btn-outline" onclick="selectAll()">Select All</button>
        <button class="btn-outline" onclick="bulkAction()">Bulk Actions</button>
      </div>
    </div>

    <?php if (empty($activities)): ?>
      <div class="empty-state">
        <div class="empty-icon">
          <span class="material-icons">folder_open</span>
        </div>
        <h3>No Activities Found</h3>
        <p>You haven't submitted any activities yet. Start by adding your first activity!</p>
        <a href="dashboard.php" class="btn-primary">
          <span class="material-icons">add</span>
          Add New Activity
        </a>
      </div>
    <?php else: ?>
      <div class="activities-table-container">
        <table class="activities-table" id="activitiesTable">
          <thead>
            <tr>
              <th>
                <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll()">
              </th>
              <th>Activity Type</th>
              <th>Description</th>
              <th>Target Date</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($activities as $activity): ?>
              <tr class="activity-row" data-type="<?php echo htmlspecialchars($activity['activity_type']); ?>" data-status="<?php echo htmlspecialchars($activity['status']); ?>">
                <td>
                  <input type="checkbox" class="activity-checkbox" value="<?php echo $activity['id']; ?>">
                </td>
                <td>
                  <span class="activity-type-badge <?php echo strtolower($activity['activity_type']); ?>">
                    <?php echo ucfirst($activity['activity_type']); ?>
                  </span>
                </td>
                <td>
                  <div class="activity-description">
                    <?php echo htmlspecialchars(substr($activity['entry'], 0, 100)); ?>
                    <?php if (strlen($activity['entry']) > 100): ?>
                      <span class="more-text">...</span>
                    <?php endif; ?>
                  </div>
                </td>
                <td>
                  <?php if ($activity['target_date']): ?>
                    <span class="target-date"><?php echo date('M d, Y', strtotime($activity['target_date'])); ?></span>
                  <?php else: ?>
                    <span class="no-date">No date set</span>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="status-badge status-<?php echo strtolower($activity['status']); ?>">
                    <?php echo $activity['status']; ?>
                  </span>
                </td>
                <td>
                  <div class="action-buttons">
                    <button class="btn-icon" onclick="viewActivity(<?php echo $activity['id']; ?>)" title="View Details">
                      <span class="material-icons">visibility</span>
                    </button>
                    <button class="btn-icon" onclick="editActivity(<?php echo $activity['id']; ?>)" title="Edit">
                      <span class="material-icons">edit</span>
                    </button>
                    <?php if ($activity['file_path']): ?>
                      <button class="btn-icon" onclick="viewFile('<?php echo htmlspecialchars($activity['file_path']); ?>')" title="View File">
                        <span class="material-icons">attach_file</span>
                      </button>
                    <?php endif; ?>
                    <button class="btn-icon delete" onclick="deleteActivity(<?php echo $activity['id']; ?>)" title="Delete">
                      <span class="material-icons">delete</span>
                    </button>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<style>
.reports-content {
  padding: 1.5rem;
  background: var(--gray-50);
  min-height: calc(100vh - 100px);
}

.page-header {
  background: white;
  border-radius: var(--radius-lg);
  padding: 2rem;
  margin-bottom: 1.5rem;
  box-shadow: 0 2px 10px rgba(0,0,0,0.08);
  border: 1px solid var(--gray-200);
}

.header-content {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 2rem;
}

.page-title {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  font-size: 1.875rem;
  font-weight: 700;
  color: var(--gray-900);
  margin: 0 0 0.5rem 0;
}

.page-title .material-icons {
  color: var(--primary-600);
  font-size: 2rem;
}

.page-subtitle {
  color: var(--gray-600);
  margin: 0;
  font-size: 1rem;
  line-height: 1.5;
}

.header-actions {
  display: flex;
  gap: 0.75rem;
  flex-shrink: 0;
}

/* Button Styles */
.btn-primary {
  background: var(--primary-600);
  color: white;
  border: none;
  padding: 0.75rem 1.5rem;
  border-radius: var(--radius-md);
  font-weight: 500;
  font-size: 0.875rem;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  transition: all 0.2s ease;
  text-decoration: none;
}

.btn-primary:hover {
  background: var(--primary-700);
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
}

.btn-secondary {
  background: white;
  color: var(--gray-700);
  border: 1px solid var(--gray-300);
  padding: 0.75rem 1.5rem;
  border-radius: var(--radius-md);
  font-weight: 500;
  font-size: 0.875rem;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  transition: all 0.2s ease;
  text-decoration: none;
}

.btn-secondary:hover {
  background: var(--gray-50);
  border-color: var(--gray-400);
  transform: translateY(-1px);
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.btn-outline {
  background: transparent;
  color: var(--primary-600);
  border: 1px solid var(--primary-600);
  padding: 0.5rem 1rem;
  border-radius: var(--radius-md);
  font-weight: 500;
  font-size: 0.875rem;
  cursor: pointer;
  transition: all 0.2s ease;
}

.btn-outline:hover {
  background: var(--primary-600);
  color: white;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 1.5rem;
  margin-bottom: 1.5rem;
}

.stat-card {
  background: white;
  border-radius: var(--radius-lg);
  padding: 1.5rem;
  box-shadow: 0 2px 10px rgba(0,0,0,0.08);
  border: 1px solid var(--gray-200);
  display: flex;
  align-items: center;
  gap: 1rem;
  transition: all 0.2s ease;
}

.stat-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 20px rgba(0,0,0,0.12);
}

.stat-icon {
  width: 60px;
  height: 60px;
  border-radius: var(--radius-lg);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.stat-icon.research {
  background: linear-gradient(135deg, var(--blue-100), var(--blue-200));
  color: var(--blue-600);
}

.stat-icon.teaching {
  background: linear-gradient(135deg, var(--green-100), var(--green-200));
  color: var(--green-600);
}

.stat-icon.development {
  background: linear-gradient(135deg, var(--purple-100), var(--purple-200));
  color: var(--purple-600);
}

.stat-icon.leadership {
  background: linear-gradient(135deg, var(--orange-100), var(--orange-200));
  color: var(--orange-600);
}

.stat-icon .material-icons {
  font-size: 1.75rem;
}

.stat-content {
  flex: 1;
}

.stat-number {
  font-size: 2.25rem;
  font-weight: 700;
  color: var(--gray-900);
  line-height: 1;
  margin-bottom: 0.25rem;
}

.stat-label {
  color: var(--gray-600);
  font-size: 0.875rem;
  font-weight: 500;
}

.filters-section {
  background: white;
  border-radius: var(--radius-lg);
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  box-shadow: 0 2px 10px rgba(0,0,0,0.08);
  border: 1px solid var(--gray-200);
}

.filters-header h3 {
  margin: 0 0 1.25rem 0;
  color: var(--gray-900);
  font-size: 1.125rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.filters-header h3::before {
  content: '';
  width: 3px;
  height: 20px;
  background: var(--primary-600);
  border-radius: 2px;
}

.filters-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1.25rem;
  align-items: end;
}

.filter-group label {
  display: block;
  font-weight: 500;
  margin-bottom: 0.5rem;
  color: var(--gray-700);
  font-size: 0.875rem;
}

.form-select,
.form-input {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid var(--gray-300);
  border-radius: var(--radius-md);
  font-size: 0.875rem;
  color: var(--gray-900);
  background: white;
  transition: all 0.2s ease;
}

.form-select:focus,
.form-input:focus {
  outline: none;
  border-color: var(--primary-600);
  box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
}

.form-select:hover,
.form-input:hover {
  border-color: var(--gray-400);
}

.activities-section {
  background: white;
  border-radius: var(--radius-lg);
  box-shadow: 0 2px 10px rgba(0,0,0,0.08);
  border: 1px solid var(--gray-200);
  overflow: hidden;
}

.section-header {
  padding: 1.5rem;
  border-bottom: 1px solid var(--gray-200);
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: var(--gray-50);
}

.section-header h3 {
  margin: 0;
  color: var(--gray-900);
  font-size: 1.125rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.section-header h3::before {
  content: '';
  width: 3px;
  height: 20px;
  background: var(--primary-600);
  border-radius: 2px;
}

.section-actions {
  display: flex;
  gap: 0.75rem;
}

.activities-table-container {
  overflow-x: auto;
}

.activities-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 0.875rem;
}

.activities-table th,
.activities-table td {
  padding: 1rem;
  text-align: left;
  border-bottom: 1px solid var(--gray-200);
  vertical-align: middle;
}

.activities-table th {
  background: var(--gray-50);
  font-weight: 600;
  color: var(--gray-900);
  font-size: 0.875rem;
  letter-spacing: 0.025em;
  text-transform: uppercase;
  position: sticky;
  top: 0;
  z-index: 10;
}

.activities-table tbody tr {
  transition: all 0.2s ease;
}

.activities-table tbody tr:hover {
  background: var(--gray-50);
}

.activity-type-badge {
  display: inline-flex;
  align-items: center;
  padding: 0.375rem 0.75rem;
  border-radius: var(--radius-full);
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.activity-type-badge.research {
  background: linear-gradient(135deg, var(--blue-100), var(--blue-200));
  color: var(--blue-700);
  border: 1px solid var(--blue-300);
}

.activity-type-badge.teaching {
  background: linear-gradient(135deg, var(--green-100), var(--green-200));
  color: var(--green-700);
  border: 1px solid var(--green-300);
}

.activity-type-badge.professional {
  background: linear-gradient(135deg, var(--purple-100), var(--purple-200));
  color: var(--purple-700);
  border: 1px solid var(--purple-300);
}

.activity-type-badge.leadership {
  background: linear-gradient(135deg, var(--orange-100), var(--orange-200));
  color: var(--orange-700);
  border: 1px solid var(--orange-300);
}

.status-badge {
  display: inline-flex;
  align-items: center;
  padding: 0.375rem 0.75rem;
  border-radius: var(--radius-full);
  font-size: 0.75rem;
  font-weight: 600;
}

.status-badge.status-pending {
  background: linear-gradient(135deg, var(--yellow-100), var(--yellow-200));
  color: var(--yellow-800);
  border: 1px solid var(--yellow-300);
}

.status-badge.status-communicated {
  background: linear-gradient(135deg, var(--blue-100), var(--blue-200));
  color: var(--blue-700);
  border: 1px solid var(--blue-300);
}

.status-badge.status-acceptance {
  background: linear-gradient(135deg, var(--purple-100), var(--purple-200));
  color: var(--purple-700);
  border: 1px solid var(--purple-300);
}

.status-badge.status-completed {
  background: linear-gradient(135deg, var(--green-100), var(--green-200));
  color: var(--green-700);
  border: 1px solid var(--green-300);
}

.status-badge.status-rejected {
  background: linear-gradient(135deg, var(--red-100), var(--red-200));
  color: var(--red-700);
  border: 1px solid var(--red-300);
}

.action-buttons {
  display: flex;
  gap: 0.25rem;
  justify-content: center;
}

.btn-icon {
  width: 36px;
  height: 36px;
  border: none;
  background: none;
  border-radius: var(--radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.2s ease;
  color: var(--gray-600);
}

.btn-icon:hover {
  background: var(--gray-100);
  color: var(--gray-900);
  transform: scale(1.05);
}

.btn-icon.delete:hover {
  background: var(--red-100);
  color: var(--red-600);
}

.btn-icon .material-icons {
  font-size: 18px;
}

.empty-state {
  text-align: center;
  padding: 4rem 2rem;
  color: var(--gray-600);
}

.empty-icon {
  margin: 0 auto 1.5rem;
  width: 80px;
  height: 80px;
  background: linear-gradient(135deg, var(--gray-100), var(--gray-200));
  border-radius: var(--radius-full);
  display: flex;
  align-items: center;
  justify-content: center;
}

.empty-icon .material-icons {
  font-size: 2.5rem;
  color: var(--gray-400);
}

.empty-state h3 {
  margin: 0 0 0.5rem 0;
  color: var(--gray-900);
  font-size: 1.25rem;
  font-weight: 600;
}

.empty-state p {
  margin: 0 0 2rem 0;
  max-width: 400px;
  margin-left: auto;
  margin-right: auto;
  line-height: 1.6;
}

.target-date {
  color: var(--gray-700);
  font-size: 0.875rem;
  font-weight: 500;
}

.no-date {
  color: var(--gray-400);
  font-size: 0.875rem;
  font-style: italic;
}

.activity-description {
  color: var(--gray-700);
  font-size: 0.875rem;
  line-height: 1.5;
  max-width: 300px;
}

/* Enhanced responsive design */
@media (max-width: 768px) {
  .reports-content {
    padding: 1rem;
  }
  
  .page-header {
    padding: 1.5rem;
  }
  
  .header-content {
    flex-direction: column;
    align-items: stretch;
    gap: 1.5rem;
  }
  
  .header-actions {
    justify-content: flex-start;
    flex-wrap: wrap;
  }
  
  .stats-grid {
    grid-template-columns: 1fr;
    gap: 1rem;
  }
  
  .stat-card {
    padding: 1.25rem;
  }
  
  .filters-grid {
    grid-template-columns: 1fr;
    gap: 1rem;
  }
  
  .activities-table {
    font-size: 0.8rem;
  }
  
  .activities-table th,
  .activities-table td {
    padding: 0.75rem 0.5rem;
  }
  
  .action-buttons {
    flex-direction: column;
    gap: 0.125rem;
  }
  
  .btn-icon {
    width: 32px;
    height: 32px;
  }
}
</style>

<script>
function clearFilters() {
  document.getElementById('statusFilter').value = '';
  document.getElementById('typeFilter').value = '';
  document.getElementById('dateFilter').value = '';
  filterActivities();
}

function filterActivities() {
  const statusFilter = document.getElementById('statusFilter').value.toLowerCase();
  const typeFilter = document.getElementById('typeFilter').value.toLowerCase();
  const dateFilter = document.getElementById('dateFilter').value;
  
  const rows = document.querySelectorAll('.activity-row');
  
  rows.forEach(row => {
    const status = row.dataset.status.toLowerCase();
    const type = row.dataset.type.toLowerCase();
    
    let showRow = true;
    
    if (statusFilter && !status.includes(statusFilter)) {
      showRow = false;
    }
    
    if (typeFilter && !type.includes(typeFilter)) {
      showRow = false;
    }
    
    row.style.display = showRow ? '' : 'none';
  });
}

function toggleSelectAll() {
  const selectAllCheckbox = document.getElementById('selectAllCheckbox');
  const checkboxes = document.querySelectorAll('.activity-checkbox');
  
  checkboxes.forEach(checkbox => {
    checkbox.checked = selectAllCheckbox.checked;
  });
}

function viewActivity(id) {
  // Implement view activity functionality
  alert('View activity ' + id);
}

function editActivity(id) {
  // Implement edit activity functionality
  alert('Edit activity ' + id);
}

function deleteActivity(id) {
  if (confirm('Are you sure you want to delete this activity?')) {
    // Implement delete functionality
    alert('Delete activity ' + id);
  }
}

function viewFile(filePath) {
  window.open(filePath, '_blank');
}

function exportToPDF() {
  window.print();
}

// Add event listeners for filters
document.getElementById('statusFilter').addEventListener('change', filterActivities);
document.getElementById('typeFilter').addEventListener('change', filterActivities);
document.getElementById('dateFilter').addEventListener('change', filterActivities);
</script>

</main>
</body>
</html>