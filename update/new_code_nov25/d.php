<?php
include("connection.php");

// Initialize variables
$pending_entries = array();
$completed_entries = array();
$total_count = 0;

// Use prepared statement to prevent SQL injection
$stmt = $conn->prepare("SELECT COUNT(status), status, activity_type FROM faculty_activities WHERE user_id = ? GROUP BY activity_type, status");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

    <!-- Dashboard Content -->
    <div class="container mx-auto px-6 py-8">
      <!-- Dashboard Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Faculty Activities Dashboard</h1>
        <p class="text-gray-600">Welcome back! Here's an overview of your academic activities.</p>
      </div>

      <!-- Quick Stats Grid -->
      <div class="grid grid-cols-4 gap-3 mb-8">

        <?php if ($result->num_rows > 0): ?>
          <?php 
          $stats = [
            'pending' => 0,
            'completed' => 0,
            'communicated' => 0,
            'acceptance' => 0
          ];
          
          $activities_by_type = [];
          $result->data_seek(0); // Reset result pointer
          
          while ($row = $result->fetch_array()):
            $total_count += $row[0];
            $status = strtolower($row[1]);
            $activityType = htmlspecialchars($row[2]);
            $count = $row[0];
            
            if (isset($stats[$status])) {
              $stats[$status] += $count;
            }
            
            if (!isset($activities_by_type[$activityType])) {
              $activities_by_type[$activityType] = ['pending' => 0, 'completed' => 0, 'total' => 0];
            }
            $activities_by_type[$activityType][$status] = $count;
            $activities_by_type[$activityType]['total'] += $count;
          endwhile;
          ?>

          <!-- Stats Cards -->
          <div class="card bg-white rounded-lg shadow-sm border border-gray-200 p-3">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-xs font-medium text-warning-600">Pending</p>
                <p class="text-xl font-bold text-gray-900"><?= $stats['pending'] ?></p>
              </div>
              <div class="p-1.5 bg-warning-100 rounded-md">
                <span class="material-icons text-warning-600 text-base">schedule</span>
              </div>
            </div>
            <div class="mt-2">
              <div class="flex items-center text-xs text-gray-500">
                <span class="material-icons text-xs mr-1">trending_up</span>
                Attention
              </div>
            </div>
          </div>

          <div class="card bg-white rounded-lg shadow-sm border border-gray-200 p-3">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-xs font-medium text-info-600">Communicated</p>
                <p class="text-xl font-bold text-gray-900"><?= $stats['communicated'] ?></p>
              </div>
              <div class="p-1.5 bg-info-100 rounded-md">
                <span class="material-icons text-info-600 text-base">send</span>
              </div>
            </div>
            <div class="mt-2">
              <div class="flex items-center text-xs text-gray-500">
                <span class="material-icons text-xs mr-1">mail_outline</span>
                Progress
              </div>
            </div>
          </div>

          <div class="card bg-white rounded-lg shadow-sm border border-gray-200 p-3">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-xs font-medium text-success-600">Acceptance</p>
                <p class="text-xl font-bold text-gray-900"><?= $stats['acceptance'] ?></p>
              </div>
              <div class="p-1.5 bg-success-100 rounded-md">
                <span class="material-icons text-success-600 text-base">task_alt</span>
              </div>
            </div>
            <div class="mt-2">
              <div class="flex items-center text-xs text-gray-500">
                <span class="material-icons text-xs mr-1">done_all</span>
                Approved
              </div>
            </div>
          </div>

          <div class="card bg-white rounded-lg shadow-sm border border-gray-200 p-3">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-xs font-medium text-secondary-600">Completed</p>
                <p class="text-xl font-bold text-gray-900"><?= $stats['completed'] ?></p>
              </div>
              <div class="p-1.5 bg-secondary-100 rounded-md">
                <span class="material-icons text-secondary-600 text-base">check_circle</span>
              </div>
            </div>
            <div class="mt-2">
              <div class="flex items-center text-xs text-gray-500">
                <span class="material-icons text-xs mr-1">thumb_up</span>
                Finished
              </div>
            </div>
          </div>
        <?php else: ?>
          <!-- Empty State -->
          <div class="col-span-full">
            <div class="card bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
              <div class="p-4 bg-gray-100 rounded-full w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                <span class="material-icons text-gray-400 text-2xl">folder_open</span>
              </div>
              <h3 class="text-lg font-semibold text-gray-900 mb-2">No Activities Yet</h3>
              <p class="text-gray-500 mb-6">Start by adding your first research activity or publication.</p>
              <a href="home.php" class="btn btn-primary">
                <span class="material-icons text-sm mr-2">add</span>
                Add Activity
              </a>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <?php if ($result->num_rows > 0): ?>
        <!-- Activity Breakdown -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
          <!-- Activity Types Overview -->
          <div class="card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
              <h3 class="text-lg font-semibold text-gray-900">Activity Types</h3>
              <span class="material-icons text-gray-400">pie_chart</span>
            </div>
            <div class="space-y-4">
              <?php foreach ($activities_by_type as $type => $data): ?>
                <div class="flex items-center justify-between">
                  <div class="flex items-center space-x-3">
                    <div class="w-3 h-3 bg-primary-500 rounded-full"></div>
                    <span class="text-sm font-medium text-gray-700"><?= ucfirst($type) ?></span>
                  </div>
                  <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-500"><?= $data['total'] ?> total</span>
                    <div class="w-16 bg-gray-200 rounded-full h-2">
                      <div class="bg-primary-500 h-2 rounded-full" style="width: <?= $total_count > 0 ? ($data['total'] / $total_count * 100) : 0 ?>%"></div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Recent Activity -->
          <div class="card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
              <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
              <span class="material-icons text-gray-400">bolt</span>
            </div>
            <div class="space-y-3">
              <a href="home.php" class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-colors">
                <div class="p-2 bg-primary-100 rounded-lg mr-3">
                  <span class="material-icons text-primary-600 text-sm">article</span>
                </div>
                <div>
                  <p class="font-medium text-gray-900">Add Publication</p>
                  <p class="text-sm text-gray-500">Submit research papers, journals</p>
                </div>
              </a>
              <a href="tlp.php" class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-colors">
                <div class="p-2 bg-secondary-100 rounded-lg mr-3">
                  <span class="material-icons text-secondary-600 text-sm">school</span>
                </div>
                <div>
                  <p class="font-medium text-gray-900">Teaching Activity</p>
                  <p class="text-sm text-gray-500">MOOCs, courses, certificates</p>
                </div>
              </a>
              <a href="reports.php" class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-colors">
                <div class="p-2 bg-info-100 rounded-lg mr-3">
                  <span class="material-icons text-info-600 text-sm">analytics</span>
                </div>
                <div>
                  <p class="font-medium text-gray-900">View Reports</p>
                  <p class="text-sm text-gray-500">Track progress, update status</p>
                </div>
              </a>
            </div>
          </div>
        </div>

        <!-- Overall Progress -->
        <div class="card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Overall Progress</h3>
            <div class="text-right">
              <p class="text-2xl font-bold text-gray-900"><?= $total_count ?></p>
              <p class="text-sm text-gray-500">Total Activities</p>
            </div>
          </div>
          
          <!-- Progress Bar -->
          <div class="mb-4">
            <div class="flex justify-between text-sm text-gray-600 mb-2">
              <span>Completion Rate</span>
              <span><?= $total_count > 0 ? round(($stats['completed'] / $total_count) * 100) : 0 ?>%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-3">
              <div class="bg-gradient-to-r from-primary-500 to-secondary-500 h-3 rounded-full transition-all duration-500" 
                   style="width: <?= $total_count > 0 ? ($stats['completed'] / $total_count * 100) : 0 ?>%"></div>
            </div>
          </div>

          <!-- Status Breakdown -->
          <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-4 border-t border-gray-200">
            <div class="text-center">
              <div class="w-8 h-8 bg-warning-100 rounded-full mx-auto mb-2 flex items-center justify-center">
                <div class="w-3 h-3 bg-warning-500 rounded-full"></div>
              </div>
              <p class="text-lg font-semibold text-gray-900"><?= $stats['pending'] ?></p>
              <p class="text-xs text-gray-500">Pending</p>
            </div>
            <div class="text-center">
              <div class="w-8 h-8 bg-info-100 rounded-full mx-auto mb-2 flex items-center justify-center">
                <div class="w-3 h-3 bg-info-500 rounded-full"></div>
              </div>
              <p class="text-lg font-semibold text-gray-900"><?= $stats['communicated'] ?></p>
              <p class="text-xs text-gray-500">Communicated</p>
            </div>
            <div class="text-center">
              <div class="w-8 h-8 bg-secondary-100 rounded-full mx-auto mb-2 flex items-center justify-center">
                <div class="w-3 h-3 bg-secondary-500 rounded-full"></div>
              </div>
              <p class="text-lg font-semibold text-gray-900"><?= $stats['acceptance'] ?></p>
              <p class="text-xs text-gray-500">Accepted</p>
            </div>
            <div class="text-center">
              <div class="w-8 h-8 bg-success-100 rounded-full mx-auto mb-2 flex items-center justify-center">
                <div class="w-3 h-3 bg-success-500 rounded-full"></div>
              </div>
              <p class="text-lg font-semibold text-gray-900"><?= $stats['completed'] ?></p>
              <p class="text-xs text-gray-500">Completed</p>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </main>
