<?php
// Start session first, before any output
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'] ?? 'User';
$email = $_SESSION['email'] ?? '';

include("connection.php");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get all activities from the faculty_activities table
$stmt = $conn->prepare("SELECT id, activity_type, entry as description, target_date, status, created_at, file_path FROM faculty_activities WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$all_activities = $result->fetch_all(MYSQLI_ASSOC);

// Calculate activity counts by type
$activity_counts = [];
foreach ($all_activities as $activity) {
    $type = $activity['activity_type'];
    $activity_counts[$type] = ($activity_counts[$type] ?? 0) + 1;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Activity Reports - SSIPMT</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="modern-theme.css">
    <style>
        :root {
            --primary-50: #fff7ed;
            --primary-100: #ffedd5;
            --primary-200: #fed7aa;
            --primary-300: #fdba74;
            --primary-400: #fb923c;
            --primary-500: #f97316;
            --primary-600: #ea580c;
            --primary-700: #c2410c;
            --primary-800: #9a3412;
            --primary-900: #7c2d12;
            
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            
            --blue-100: #dbeafe;
            --blue-200: #bfdbfe;
            --blue-300: #93c5fd;
            --blue-600: #2563eb;
            --blue-700: #1d4ed8;
            
            --green-100: #dcfce7;
            --green-200: #bbf7d0;
            --green-300: #86efac;
            --green-600: #16a34a;
            --green-700: #15803d;
            
            --purple-100: #e9d5ff;
            --purple-200: #ddd6fe;
            --purple-300: #c4b5fd;
            --purple-600: #9333ea;
            --purple-700: #7c3aed;
            
            --orange-100: #fed7aa;
            --orange-200: #fdba74;
            --orange-300: #fb923c;
            --orange-600: #ea580c;
            --orange-700: #c2410c;
            
            --yellow-100: #fef3c7;
            --yellow-200: #fde68a;
            --yellow-300: #fcd34d;
            --yellow-700: #b45309;
            --yellow-800: #92400e;
            
            --red-100: #fee2e2;
            --red-200: #fecaca;
            --red-300: #fca5a5;
            --red-600: #dc2626;
            --red-700: #b91c1c;
            
            --radius-sm: 0.375rem;
            --radius-md: 0.5rem;
            --radius-lg: 0.75rem;
            --radius-full: 9999px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--gray-50);
            color: var(--gray-900);
            line-height: 1.5;
        }

        /* Header */
        .app-header {
            background: white;
            border-bottom: 1px solid var(--gray-200);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 100px;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .menu-toggle {
            width: 40px;
            height: 40px;
            border: none;
            background: none;
            border-radius: var(--radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .menu-toggle:hover {
            background: var(--gray-100);
        }

        .header-banner {
            height: auto;
            width: auto;
            max-width: 600px;
            object-fit: cover;
            border-radius: var(--radius-lg);
        }

        .app-header-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gray-900);
        }

        .app-header-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .app-header-avatar {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-full);
            background: var(--primary-100);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-700);
            font-weight: 600;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: white;
            height: calc(100vh - 100px);
            position: fixed;
            left: 0;
            top: 100px;
            border-right: 1px solid var(--gray-200);
            z-index: 900;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .user-info h3 {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .user-info p {
            color: var(--gray-600);
            font-size: 0.875rem;
        }

        .nav-section {
            padding: 1rem 0;
        }

        .nav-section-title {
            padding: 0 1.5rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .nav-links {
            list-style: none;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            color: var(--gray-700);
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            background: var(--gray-50);
            color: var(--gray-900);
        }

        .nav-link.active {
            background: var(--primary-50);
            color: var(--primary-700);
            border-right: 3px solid var(--primary-600);
        }

        .nav-link .material-icons {
            font-size: 20px;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding-top: 100px;
            min-height: 100vh;
        }

        .reports-content {
            padding: 2rem;
        }

        .page-header {
            background: white;
            border-radius: var(--radius-lg);
            padding: 2rem;
            margin-bottom: 2rem;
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
            margin-bottom: 0.5rem;
        }

        .page-title .material-icons {
            color: var(--primary-600);
            font-size: 2rem;
        }

        .page-subtitle {
            color: var(--gray-600);
            margin: 0;
        }

        .header-actions {
            display: flex;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        .btn-primary {
            background: var(--primary-600);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius-md);
            font-weight: 500;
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
        }

        .btn-secondary {
            background: white;
            color: var(--gray-700);
            border: 1px solid var(--gray-300);
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius-md);
            font-weight: 500;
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
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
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

        /* Empty State */
        .empty-state {
            background: white;
            border-radius: var(--radius-lg);
            text-align: center;
            padding: 4rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border: 1px solid var(--gray-200);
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
            color: var(--gray-600);
            line-height: 1.6;
        }

        /* Activities Section */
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
        }

        .section-actions {
            display: flex;
            gap: 0.75rem;
        }

        .btn-outline {
            background: transparent;
            color: var(--primary-600);
            border: 1px solid var(--primary-600);
            padding: 0.5rem 1rem;
            border-radius: var(--radius-md);
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-outline:hover {
            background: var(--primary-600);
            color: white;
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

        .activity-type-badge.research-paper {
            background: linear-gradient(135deg, var(--blue-100), var(--blue-200));
            color: var(--blue-700);
            border: 1px solid var(--blue-300);
        }

        .activity-type-badge.fdp-training {
            background: linear-gradient(135deg, var(--green-100), var(--green-200));
            color: var(--green-700);
            border: 1px solid var(--green-300);
        }

        .activity-type-badge.book-publication,
        .activity-type-badge.book-chapter {
            background: linear-gradient(135deg, var(--purple-100), var(--purple-200));
            color: var(--purple-700);
            border: 1px solid var(--purple-300);
        }

        .activity-type-badge.event-participation {
            background: linear-gradient(135deg, var(--orange-100), var(--orange-200));
            color: var(--orange-700);
            border: 1px solid var(--orange-300);
        }

        .activity-type-badge.patent,
        .activity-type-badge.chair\\/session {
            background: linear-gradient(135deg, var(--yellow-100), var(--yellow-200));
            color: var(--yellow-800);
            border: 1px solid var(--yellow-300);
        }

        .activity-type-badge.course-completion {
            background: linear-gradient(135deg, var(--green-100), var(--green-200));
            color: var(--green-700);
            border: 1px solid var(--green-300);
        }

        .subtype-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.5rem;
            border-radius: var(--radius-md);
            font-size: 0.75rem;
            font-weight: 500;
            background: var(--gray-100);
            color: var(--gray-700);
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

        .status-badge.status-completed {
            background: linear-gradient(135deg, var(--green-100), var(--green-200));
            color: var(--green-700);
            border: 1px solid var(--green-300);
        }

        .status-badge.status-in-progress {
            background: linear-gradient(135deg, var(--blue-100), var(--blue-200));
            color: var(--blue-700);
            border: 1px solid var(--blue-300);
        }

        .activity-description {
            color: var(--gray-900);
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .target-date, .created-date {
            color: var(--gray-700);
            font-size: 0.875rem;
            font-weight: 500;
        }

        .no-date, .no-details {
            color: var(--gray-400);
            font-size: 0.875rem;
            font-style: italic;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .reports-content {
                padding: 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .header-content {
                flex-direction: column;
                gap: 1rem;
            }

            .activities-table-container {
                margin: 0 -1rem;
            }

            .activities-table {
                font-size: 0.8rem;
                min-width: 700px;
            }

            .activities-table th,
            .activities-table td {
                padding: 0.75rem 0.5rem;
            }

            .activity-type-badge,
            .status-badge,
            .subtype-badge {
                font-size: 0.7rem;
                padding: 0.25rem 0.5rem;
            }

            .section-header {
                padding: 1rem;
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .section-actions {
                width: 100%;
            }

            .btn-outline {
                flex: 1;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="app-header">
        <div class="header-left">
            <button class="menu-toggle" id="menuToggle">
                <span class="material-icons">menu</span>
            </button>
            <img src="header2.png" alt="SSIPMT Header" class="header-banner">
            <div class="app-header-title">Faculty Activities</div>
        </div>
        <div class="app-header-user">
            <div class="app-header-avatar">
                <?php echo strtoupper(substr($name, 0, 1)); ?>
            </div>
            <span><?php echo htmlspecialchars($name); ?></span>
        </div>
    </header>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="user-info">
                <h3><?php echo htmlspecialchars($name); ?></h3>
                <p><?php echo htmlspecialchars($email); ?></p>
            </div>
        </div>

        <nav class="nav-section">
            <div class="nav-section-title">Main Navigation</div>
            <ul class="nav-links">
                <li><a href="dashboard.php" class="nav-link"><span class="material-icons">dashboard</span>Dashboard</a></li>
                <li><a href="tlp.php" class="nav-link"><span class="material-icons">school</span>Teaching & Learning</a></li>
                <li><a href="home.php" class="nav-link"><span class="material-icons">article</span>Publications & Research</a></li>
                <li><a href="pd.php" class="nav-link"><span class="material-icons">workspace_premium</span>Professional Development</a></li>
                <li><a href="la.php" class="nav-link"><span class="material-icons">leaderboard</span>Leadership & Admin</a></li>
                <li><a href="bos.php" class="nav-link"><span class="material-icons">groups</span>Board of Studies</a></li>
                <li><a href="cca.php" class="nav-link"><span class="material-icons">event</span>Convening Sessions</a></li>
                <li><a href="mis.php" class="nav-link"><span class="material-icons">more_horiz</span>Miscellaneous</a></li>
            </ul>
        </nav>

        <nav class="nav-section">
            <div class="nav-section-title">Reports & Settings</div>
            <ul class="nav-links">
                <li><a href="reports.php" class="nav-link active"><span class="material-icons">analytics</span>View Reports</a></li>
                <li><a href="logout.php" class="nav-link"><span class="material-icons">exit_to_app</span>Logout</a></li>
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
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
                        <div class="stat-number"><?php 
                            $research_count = ($activity_counts['Research Paper'] ?? 0) + ($activity_counts['Book Publication'] ?? 0) + ($activity_counts['Book Chapter'] ?? 0) + ($activity_counts['Patent'] ?? 0);
                            echo $research_count;
                        ?></div>
                        <div class="stat-label">Research & Publications</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon teaching">
                        <span class="material-icons">school</span>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number"><?php echo ($activity_counts['Course Completion'] ?? 0) + ($activity_counts['FDP Training'] ?? 0); ?></div>
                        <div class="stat-label">Training & Courses</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon development">
                        <span class="material-icons">workspace_premium</span>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number"><?php echo $activity_counts['Event Participation'] ?? 0; ?></div>
                        <div class="stat-label">Event Participation</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon leadership">
                        <span class="material-icons">supervisor_account</span>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number"><?php echo $activity_counts['Chair/Session'] ?? 0; ?></div>
                        <div class="stat-label">Chair & Sessions</div>
                    </div>
                </div>
            </div>

            <!-- Activities Display -->
            <?php if (empty($all_activities)): ?>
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
                <!-- Activities Table -->
                <div class="activities-section">
                    <div class="section-header">
                        <h3>All Activities (<?php echo count($all_activities); ?>)</h3>
                        <div class="section-actions">
                            <button class="btn-outline" onclick="showFilters()">
                                <span class="material-icons">filter_list</span>
                                Filter
                            </button>
                        </div>
                    </div>

                    <div class="activities-table-container">
                        <table class="activities-table">
                            <thead>
                                <tr>
                                    <th>Activity Type</th>
                                    <th>Description</th>
                                    <th>Target Date</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($all_activities as $activity): ?>
                                    <tr class="activity-row">
                                        <td>
                                            <span class="activity-type-badge <?php echo strtolower(str_replace(' ', '-', $activity['activity_type'])); ?>">
                                                <?php echo htmlspecialchars($activity['activity_type']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="activity-description">
                                                <?php 
                                                // Extract the first line from the entry as title
                                                $lines = explode("\n", $activity['description']);
                                                $title = isset($lines[1]) ? trim(str_replace(['Title: ', 'Invention Title: ', 'FDP Title: '], '', $lines[1])) : $lines[0];
                                                echo htmlspecialchars(substr($title, 0, 100));
                                                ?>
                                                <?php if (strlen($title) > 100): ?>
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
                                                <?php echo ucfirst($activity['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="created-date"><?php echo date('M d, Y', strtotime($activity['created_at'])); ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Simple sidebar toggle for mobile
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');

        if (menuToggle && sidebar) {
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('open');
            });
        }

        function exportToPDF() {
            window.print();
        }
    </script>
</body>
</html>