<?php
if (!session_start()) {
    session_start();
}
$user_id=$_SESSION["user_id"];
$name=$_SESSION["name"];
$email=$_SESSION["email"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Faculty Dashboard - SSIPMT</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Material Icons -->
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
  
  <!-- Modern Theme CSS -->
  <link rel="stylesheet" href="modern-theme.css">

  <style>
    body {
      background: var(--gray-50);
      min-height: 100vh;
      display: flex;
      padding-top: 100px; /* Space for fixed header */
      margin: 0;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    /* Clean Header */
    .app-header {
      position: fixed !important;
      top: 0 !important;
      left: 0 !important;
      right: 0 !important;
      height: 100px !important;
      background: white !important;
      border-bottom: 1px solid var(--gray-200) !important;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1) !important;
      z-index: 1000 !important;
      display: flex !important;
      align-items: center !important;
      padding: 0 var(--space-4) !important;
      gap: var(--space-4) !important;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    .header-left {
      display: flex;
      align-items: center;
      gap: var(--space-4);
      flex: 1;
    }

    .header-banner {
      height: auto;
      width: auto;
      max-width: 600px;
      min-width: 300px;
      object-fit: cover;
      border-radius: var(--radius-lg);
      border: 1px solid var(--gray-200);
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      flex-shrink: 1;
      display: block;
    }

    @media (max-width: 768px) {
      .header-banner {
        max-width: 300px !important;
        min-width: 200px !important;
        height: 70px !important;
        object-fit: contain !important;
        border-radius: var(--radius-md) !important;
      }
      
      .app-header-title {
        display: none;
      }
      
      .app-header {
        padding: 0 var(--space-2) !important;
      }
      
      .header-left {
        gap: var(--space-2) !important;
      }
    }

    @media (max-width: 480px) {
      .header-banner {
        max-width: 220px !important;
        min-width: 160px !important;
        height: 60px !important;
        object-fit: contain !important;
        border-radius: var(--radius-sm) !important;
      }
      
      .app-header {
        height: 90px !important;
        padding: 0 var(--space-2) !important;
      }
      
      .header-left {
        gap: var(--space-1) !important;
      }
      
      body {
        padding-top: 90px !important;
      }
    }

    @media (max-width: 360px) {
      .header-banner {
        max-width: 180px !important;
        min-width: 140px !important;
        height: 50px !important;
        object-fit: contain !important;
        border-radius: var(--radius-sm) !important;
      }
      
      .app-header {
        height: 80px !important;
        padding: 0 var(--space-1) !important;
      }
      
      .header-left {
        gap: var(--space-1) !important;
      }
      
      body {
        padding-top: 80px !important;
      }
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

    .menu-toggle .material-icons {
      font-size: 24px;
      color: var(--gray-700);
    }

    .app-header-logo {
      display: flex;
      align-items: center;
      gap: var(--space-2);
      color: var(--gray-900);
      text-decoration: none;
      margin-left: auto;
    }

    .app-header-logo img {
      width: 40px;
      height: 40px;
      border-radius: var(--radius-md);
    }

    .app-header .app-header-title {
      font-size: 16px !important;
      font-weight: 600 !important;
      letter-spacing: -0.025em !important;
      white-space: nowrap !important;
      color: var(--gray-900) !important;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    .app-header .app-header-actions {
      margin-left: auto !important;
      display: flex !important;
      align-items: center !important;
      gap: var(--space-3) !important;
    }

    .app-header .app-header-user {
      display: flex !important;
      align-items: center !important;
      gap: var(--space-2) !important;
      color: var(--gray-700) !important;
      font-size: 14px !important;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    .app-header-avatar {
      width: 32px;
      height: 32px;
      border-radius: var(--radius-full);
      background: var(--primary-100);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--primary-700);
      font-weight: var(--font-medium);
      font-size: var(--text-sm);
      border: 2px solid var(--primary-200);
    }

    /* YouTube-style Sidebar */
    .sidebar {
      width: 280px;
      background: white;
      height: calc(100vh - 100px);
      position: fixed;
      left: 0;
      top: 100px;
      transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      z-index: 900;
      overflow-y: auto;
      overflow-x: hidden;
      border-right: 1px solid var(--gray-200);
      transform: translateX(0);
      scrollbar-width: none; /* Firefox */
      -ms-overflow-style: none; /* Internet Explorer 10+ */
    }

    .sidebar::-webkit-scrollbar {
      width: 0;
      background: transparent;
    }

    .sidebar:hover {
      scrollbar-width: thin;
    }

    .sidebar:hover::-webkit-scrollbar {
      width: 6px;
    }

    .sidebar:hover::-webkit-scrollbar-track {
      background: var(--gray-100);
    }

    .sidebar:hover::-webkit-scrollbar-thumb {
      background: var(--gray-300);
      border-radius: 3px;
    }

    .sidebar:hover::-webkit-scrollbar-thumb:hover {
      background: var(--gray-400);
    }

    .sidebar.collapsed {
      transform: translateX(-280px);
    }

    /* Mini sidebar when collapsed */
    .mini-sidebar {
      width: 72px;
      background: white;
      height: calc(100vh - 100px);
      position: fixed;
      left: 0;
      top: 100px;
      border-right: 1px solid var(--gray-200);
      z-index: 900;
      overflow-y: auto;
      overflow-x: hidden;
      transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      transform: translateX(0);
      display: none; /* Hidden by default, shown when sidebar collapsed */
      scrollbar-width: none;
      -ms-overflow-style: none;
    }
      transform: translateX(-72px);
      scrollbar-width: none;
      -ms-overflow-style: none;
    }

    .mini-sidebar::-webkit-scrollbar {
      width: 0;
      background: transparent;
    }

    .mini-sidebar:hover {
      scrollbar-width: thin;
    }

    .mini-sidebar:hover::-webkit-scrollbar {
      width: 4px;
    }

    .mini-sidebar:hover::-webkit-scrollbar-track {
      background: var(--gray-100);
    }

    .mini-sidebar:hover::-webkit-scrollbar-thumb {
      background: var(--gray-300);
      border-radius: 2px;
    }

    .mini-sidebar.show {
      transform: translateX(0);
    }

    .sidebar .sidebar-header {
      padding: 16px !important;
      border-bottom: 1px solid var(--gray-200) !important;
      background: white !important;
      display: flex !important;
      align-items: center !important;
      gap: 12px !important;
      min-height: 72px !important;
      flex-shrink: 0 !important;
    }

    .sidebar .user-avatar {
      width: 40px !important;
      height: 40px !important;
      border-radius: var(--radius-full) !important;
      background: var(--primary-100) !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      color: var(--primary-700) !important;
      font-weight: 600 !important;
      font-size: 14px !important;
      border: 2px solid var(--primary-200) !important;
      flex-shrink: 0 !important;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
      position: relative;
      z-index: 1;
    }

    .user-info {
      position: relative;
      z-index: 1;
    }

    .user-name {
      font-size: var(--text-lg);
      font-weight: var(--font-semibold);
      margin-bottom: var(--space-1);
      line-height: var(--leading-tight);
    }

    .user-email {
      font-size: var(--text-sm);
      opacity: 0.9;
      line-height: var(--leading-snug);
    }

    .sidebar .nav-section {
      padding: var(--space-4) var(--space-3) !important;
    }

    .sidebar .nav-section-title {
      font-size: 11px !important;
      font-weight: 600 !important;
      color: var(--gray-500) !important;
      text-transform: uppercase !important;
      letter-spacing: 0.05em !important;
      margin-bottom: var(--space-3) !important;
      padding: 0 var(--space-3) !important;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    .sidebar .nav-links {
      list-style: none !important;
      padding: 0 !important;
      margin: 0 !important;
    }

    .sidebar .nav-links li {
      margin-bottom: var(--space-1) !important;
    }

    .sidebar .nav-link {
      display: flex !important;
      align-items: center !important;
      gap: var(--space-3) !important;
      color: var(--gray-700) !important;
      text-decoration: none !important;
      padding: var(--space-3) !important;
      border-radius: var(--radius-lg) !important;
      transition: var(--transition-base) !important;
      font-weight: 500 !important;
      font-size: 14px !important;
      position: relative !important;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    .sidebar .nav-link:hover {
      background: var(--gray-100) !important;
      color: var(--primary-700) !important;
      transform: translateX(4px) !important;
    }

    .sidebar .nav-link.active {
      background: var(--primary-100) !important;
      color: var(--primary-700) !important;
      border-left: 3px solid var(--primary-600) !important;
    }

    .sidebar .nav-link .material-icons {
      font-size: 20px !important;
      width: 20px !important;
      height: 20px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center;
    }

    .nav-divider {
      height: 1px;
      background: var(--gray-200);
      margin: var(--space-3) var(--space-3);
    }

    .logout-link {
      color: var(--error-600) !important;
    }

    .logout-link:hover {
      background: var(--error-50) !important;
      color: var(--error-700) !important;
    }

    /* Main Content */
    .main-content {
      flex: 1;
      margin-left: 280px;
      transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      min-height: calc(100vh - 100px);
      background: var(--gray-50);
      padding-top: 2rem; /* Increased padding to push content below navbar */
      padding-left: var(--space-6);
      padding-right: var(--space-6);
    }

    .main-content.collapsed {
      margin-left: 72px;
    }

    .main-content.fully-collapsed {
      margin-left: 0;
    }

    /* Mini sidebar navigation */
    .mini-nav {
      padding: var(--space-2) 0;
    }

    .mini-nav-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: var(--space-2);
      margin: var(--space-1) var(--space-2);
      border-radius: var(--radius-md);
      text-decoration: none;
      color: var(--gray-600);
      font-size: 10px;
      transition: all 0.2s ease;
    }

    .mini-nav-item:hover {
      background: var(--gray-100);
      color: var(--primary-600);
    }

    .mini-nav-item.active {
      background: var(--primary-50);
      color: var(--primary-600);
    }

    .mini-nav-item .material-icons {
      font-size: 20px;
      margin-bottom: 4px;
    }

    /* User info in sidebar - consistent across all pages */
    .sidebar .user-info {
      display: flex !important;
      flex-direction: column !important;
      gap: 2px !important;
      flex: 1 !important;
      min-width: 0 !important; /* Allow text to truncate */
    }

    .sidebar .user-name {
      font-weight: 600 !important;
      color: var(--gray-900) !important;
      font-size: 14px !important;
      line-height: 1.2 !important;
      white-space: nowrap !important;
      overflow: hidden !important;
      text-overflow: ellipsis !important;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    .sidebar .user-email {
      font-size: 12px !important;
      color: var(--gray-500) !important;
      line-height: 1.2 !important;
      white-space: nowrap !important;
      overflow: hidden !important;
      text-overflow: ellipsis !important;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }
      left: var(--space-4);
      z-index: calc(var(--z-fixed) + 2);
      width: 44px;
      height: 44px;
      background: var(--primary-600);
      border: none;
      border-radius: var(--radius-md);
      color: white;
      cursor: pointer;
      box-shadow: var(--shadow-lg);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: var(--transition-base);
      font-size: 20px;
    }

    .sidebar-toggle.shifted {
      left: 290px;
    }

    .sidebar-toggle:hover {
      background: var(--primary-700);
      transform: translateY(-1px);
      box-shadow: var(--shadow-xl);
    }

    .sidebar-toggle:active {
      transform: translateY(0);
    }

    /* Overlay for mobile */
    .sidebar-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      z-index: calc(var(--z-fixed) - 1);
      opacity: 0;
      visibility: hidden;
      transition: var(--transition-base);
    }

    .sidebar-overlay.show {
      opacity: 1;
      visibility: visible;
    }

    /* Responsive Design */
    @media (min-width: 1200px) {
      .sidebar-toggle {
        display: block;
      }
      
      .main-content {
        transition: margin-left 0.3s ease;
      }
      
      .sidebar.collapsed {
        transform: translateX(-280px);
      }
      
      .mini-sidebar {
        transform: translateX(0);
      }
    }

    @media (max-width: 1199px) {
      .sidebar {
        position: fixed !important;
        left: -280px !important;
        z-index: 1050 !important;
        transform: translateX(0) !important;
        transition: all 0.3s ease !important;
        width: 280px !important;
      }
      
      .sidebar.open {
        left: 0 !important;
        box-shadow: 0 0 50px rgba(0,0,0,0.3) !important;
      }
      
      .main-content {
        margin-left: 0 !important;
        transition: none !important;
      }
      
      .mini-sidebar {
        display: none !important;
      }
    }

    @media (max-width: 768px) {
      .sidebar {
        position: fixed !important;
        width: 280px !important;
        height: calc(100vh - 90px) !important;
        top: 90px !important;
        left: -280px !important;
        z-index: 1050 !important;
        transition: left 0.3s ease !important;
        background: white !important;
        border-right: 1px solid var(--gray-200) !important;
      }
      
      .sidebar.open {
        left: 0 !important;
      }
      
      .app-header {
        height: 90px !important;
      }
      
      body {
        padding-top: 90px !important;
      }
      
      .app-header-user span {
        display: none;
      }
      
      .menu-toggle {
        width: 36px;
        height: 36px;
      }
    }

    @media (max-width: 640px) {
      .sidebar {
        position: fixed !important;
        width: 100vw !important;
        height: calc(100vh - 90px) !important;
        top: 90px !important;
        left: -100vw !important;
        z-index: 1050 !important;
        transition: left 0.3s ease !important;
        background: white !important;
      }
      
      .sidebar.open {
        left: 0 !important;
      }
      
      .app-header {
        height: 90px !important;
      }
      
      body {
        padding-top: 90px !important;
      }
      
      .menu-toggle {
        width: 40px;
        height: 40px;
      }
      
      .header-left {
        gap: var(--space-2);
      }
      
      .app-header-actions {
        gap: var(--space-2);
      }
    }

    @media (max-width: 480px) {
      .sidebar {
        position: fixed !important;
        height: calc(100vh - 90px) !important;
        top: 90px !important;
        width: 100vw !important;
        left: -100vw !important;
        z-index: 1050 !important;
        transition: left 0.3s ease !important;
      }
      
      .sidebar.open {
        left: 0 !important;
      }
      
      .app-header {
        height: 90px !important;
      }
      
      body {
        padding-top: 90px !important;
      }
      
      .app-header-user {
        gap: var(--space-1) !important;
      }
      
      .menu-toggle {
        width: 32px;
        height: 32px;
      }
      
      .menu-toggle .material-icons {
        font-size: 20px;
      }
    }

    @media (max-width: 360px) {
      .sidebar {
        position: fixed !important;
        height: calc(100vh - 80px) !important;
        top: 80px !important;
        width: 100vw !important;
        left: -100vw !important;
        z-index: 1050 !important;
        transition: left 0.3s ease !important;
      }
      
      .sidebar.open {
        left: 0 !important;
      }
      
      .app-header {
        height: 80px !important;
      }
      
      body {
        padding-top: 80px !important;
      }
    }

    /* Sidebar Overlay for Mobile */
    .sidebar-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.6);
      z-index: 1045;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
      backdrop-filter: blur(2px);
    }

    .sidebar-overlay.show {
      opacity: 1;
      visibility: visible;
    }
  </style>
</head>
<body>
  <!-- Clean Header with Banner -->
  <header class="app-header">
    <div class="header-left">
      <button class="menu-toggle" id="menuToggle">
        <span class="material-icons">menu</span>
      </button>
      <img src="header2.png" alt="SSIPMT Header" class="header-banner">
      <a href="dashboard.php" class="app-header-logo">
        <div class="app-header-title">Faculty Activities</div>
      </a>
    </div>
    <div class="app-header-actions">
      <div class="app-header-user">
        <div class="app-header-avatar">
          <?php echo strtoupper(substr($name, 0, 1)); ?>
        </div>
        <span><?php echo htmlspecialchars($name); ?></span>
      </div>
    </div>
  </header>



  <!-- Full Sidebar -->
  <aside class="sidebar" id="sidebar">
    <!-- Sidebar Header -->
    <div class="sidebar-header">
      <div class="user-avatar">
        <?php echo strtoupper(substr($name, 0, 1)); ?>
      </div>
      <div class="user-info">
        <div class="user-name"><?php echo htmlspecialchars($name); ?></div>
        <div class="user-email"><?php echo htmlspecialchars($email); ?></div>
      </div>
    </div>

    <!-- Navigation -->
    <nav class="nav-section">
      <div class="nav-section-title">Main Navigation</div>
      <ul class="nav-links">
        <li>
          <a href="dashboard.php" class="nav-link active">
            <span class="material-icons">dashboard</span>
            Dashboard
          </a>
        </li>
        <li>
          <a href="tlp.php" class="nav-link">
            <span class="material-icons">school</span>
            Teaching & Learning
          </a>
        </li>
        <li>
          <a href="home.php" class="nav-link">
            <span class="material-icons">article</span>
            Publications & Research
          </a>
        </li>
        <li>
          <a href="pd.php" class="nav-link">
            <span class="material-icons">workspace_premium</span>
            Professional Development
          </a>
        </li>
        <li>
          <a href="la.php" class="nav-link">
            <span class="material-icons">leaderboard</span>
            Leadership & Admin
          </a>
        </li>
        <li>
          <a href="bos.php" class="nav-link">
            <span class="material-icons">groups</span>
            Board of Studies
          </a>
        </li>
        <li>
          <a href="cca.php" class="nav-link">
            <span class="material-icons">event</span>
            Convening Sessions
          </a>
        </li>
        <li>
          <a href="ip.php" class="nav-link">
            <span class="material-icons">public</span>
            International programs
          </a>
        </li>
        <li>
          <a href="mis.php" class="nav-link">
            <span class="material-icons">more_horiz</span>
            Miscellaneous
          </a>
        </li>
      </ul>
    </nav>

    <div class="nav-divider"></div>

    <nav class="nav-section">
      <div class="nav-section-title">Reports & Settings</div>
      <ul class="nav-links">
        <li>
          <a href="reports.php" class="nav-link">
            <span class="material-icons">analytics</span>
            View Reports
          </a>
        </li>
        <li>
          <a href="logout.php" class="nav-link logout-link">
            <span class="material-icons">exit_to_app</span>
            Logout
          </a>
        </li>
      </ul>
    </nav>
  </aside>

  <!-- Mobile Overlay -->
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <!-- Mini Sidebar (shown when collapsed) -->
  <aside class="mini-sidebar" id="miniSidebar">
    <nav class="mini-nav">
      <a href="dashboard.php" class="mini-nav-item active">
        <span class="material-icons">dashboard</span>
        <span>Dashboard</span>
      </a>
      <a href="tlp.php" class="mini-nav-item">
        <span class="material-icons">school</span>
        <span>Teaching</span>
      </a>
      <a href="home.php" class="mini-nav-item">
        <span class="material-icons">article</span>
        <span>Research</span>
      </a>
      <a href="pd.php" class="mini-nav-item">
        <span class="material-icons">workspace_premium</span>
        <span>Professional</span>
      </a>
      <a href="la.php" class="mini-nav-item">
        <span class="material-icons">supervisor_account</span>
        <span>Leadership</span>
      </a>
      <a href="bos.php" class="mini-nav-item">
        <span class="material-icons">groups</span>
        <span>Board</span>
      </a>
      <a href="cca.php" class="mini-nav-item">
        <span class="material-icons">event</span>
        <span>Sessions</span>
      </a>
      <a href="ip.php" class="mini-nav-item">
        <span class="material-icons">public</span>
        <span>International</span>
      </a>
      <a href="mis.php" class="mini-nav-item">
        <span class="material-icons">more_horiz</span>
        <span>Other</span>
      </a>
      <a href="reports.php" class="mini-nav-item">
        <span class="material-icons">analytics</span>
        <span>Reports</span>
      </a>
      <a href="logout.php" class="mini-nav-item">
        <span class="material-icons">logout</span>
        <span>Logout</span>
      </a>
    </nav>
  </aside>

  <!-- Main Content Area -->
  <main class="main-content" id="mainContent">

  <script>
    // Sidebar functionality for both mobile and desktop
    const sidebar = document.getElementById('sidebar');
    const miniSidebar = document.getElementById('miniSidebar');
    const menuToggle = document.getElementById('menuToggle');
    const mainContent = document.getElementById('mainContent');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    let sidebarOpen = true; // Desktop starts with sidebar open
    let isMobile = window.innerWidth < 1200;

    function openSidebar() {
      if (sidebar) {
        sidebar.classList.remove('collapsed');
        sidebar.classList.add('open');
      }
      if (miniSidebar) {
        miniSidebar.style.display = 'none';
      }
      if (isMobile && sidebarOverlay) {
        sidebarOverlay.classList.add('show');
        document.body.style.overflow = 'hidden';
      }
      if (!isMobile && mainContent) {
        mainContent.style.marginLeft = '280px';
      }
      sidebarOpen = true;
    }

    function closeSidebar() {
      if (sidebar) {
        sidebar.classList.remove('open');
        if (!isMobile) {
          sidebar.classList.add('collapsed');
        }
      }
      if (!isMobile && miniSidebar) {
        miniSidebar.style.display = 'block';
      }
      if (isMobile && sidebarOverlay) {
        sidebarOverlay.classList.remove('show');
        document.body.style.overflow = '';
      }
      if (!isMobile && mainContent) {
        mainContent.style.marginLeft = '72px';
      }
      sidebarOpen = false;
    }

    function toggleSidebar() {
      if (sidebarOpen) {
        closeSidebar();
      } else {
        openSidebar();
      }
    }

    // Initialize sidebar state
    function initializeSidebar() {
      isMobile = window.innerWidth < 1200;
      
      if (isMobile) {
        // Mobile: sidebar hidden by default
        if (sidebar) {
          sidebar.classList.remove('collapsed');
          sidebar.classList.remove('open');
        }
        if (miniSidebar) {
          miniSidebar.style.display = 'none';
        }
        if (mainContent) {
          mainContent.style.marginLeft = '0';
        }
        sidebarOpen = false;
      } else {
        // Desktop: sidebar open by default
        if (sidebar) {
          sidebar.classList.remove('collapsed');
          sidebar.classList.add('open');
        }
        if (miniSidebar) {
          miniSidebar.style.display = 'none';
        }
        if (mainContent) {
          mainContent.style.marginLeft = '280px';
        }
        sidebarOpen = true;
      }
    }

    // Event listeners
    if (menuToggle) {
      menuToggle.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        toggleSidebar();
      });
    }

    // Close sidebar when clicking overlay
    if (sidebarOverlay) {
      sidebarOverlay.addEventListener('click', function() {
        if (isMobile) {
          closeSidebar();
        }
      });
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(e) {
      if (isMobile && sidebarOpen) {
        const isClickInsideSidebar = sidebar && sidebar.contains(e.target);
        const isMenuToggle = menuToggle && menuToggle.contains(e.target);
        
        if (!isClickInsideSidebar && !isMenuToggle) {
          closeSidebar();
        }
      }
    });

    // Prevent sidebar from closing when clicking inside
    if (sidebar) {
      sidebar.addEventListener('click', function(e) {
        e.stopPropagation();
      });
    }

    // Set active nav links
    const currentPage = window.location.pathname.split('/').pop();
    
    document.querySelectorAll('.nav-link').forEach(function(link) {
      link.classList.remove('active');
      if (link.getAttribute('href') === currentPage) {
        link.classList.add('active');
      }
    });

    document.querySelectorAll('.mini-nav-item').forEach(function(link) {
      link.classList.remove('active');
      if (link.getAttribute('href') === currentPage) {
        link.classList.add('active');
      }
    });

    // Handle window resize
    window.addEventListener('resize', function() {
      initializeSidebar();
    });

    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
      initializeSidebar();
    });

    // Initialize immediately
    initializeSidebar();
  </script>

</body>
</html>

