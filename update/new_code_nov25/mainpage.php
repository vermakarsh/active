<?php
// sidebar-menu.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        /* Button to open sidebar */
        .open-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #007BFF;
            color: white;
            border: none;
            padding: 12px 16px;
            cursor: pointer;
            border-radius: 5px;
            z-index: 999;
            font-size: 16px;
        }

        .open-btn:hover {
            background-color: #0056b3;
        }

        /* Sidebar styling */
        .sidebar {
            height: 100%;
            width: 0;
            position: fixed;
            top: 0;
            right: 0;
            background-color: #111;
            overflow-x: hidden;
            transition: 0.5s;
            padding-top: 60px;
            z-index: 1000;
        }

        .sidebar a {
            padding: 15px 25px;
            text-decoration: none;
            font-size: 18px;
            color: #ccc;
            display: block;
            transition: 0.3s;
        }

        .sidebar a:hover {
            color: #fff;
            background-color: #333;
        }

        .sidebar .close-btn {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 30px;
            color: #fff;
            cursor: pointer;
        }

        /* Main content */
        .main-content {
            padding: 20px;
            margin-right: 0;
            transition: margin-right 0.5s;
        }

        /* Active class: used to show sidebar */
        .sidebar.active {
            width: 300px;
        }

        .main-content.active {
            margin-right: 300px;
        }
    </style>
</head>
<body>

<!-- Button to open the sidebar -->
<button class="open-btn" id="openSidebar">☰ Menu</button>

<!-- Right Sidebar -->
<div class="sidebar" id="sidebar">
    <span class="close-btn" id="closeSidebar">&times;</span>
    <a href="#teaching">Teaching and Learning</a>
    <a href="home.php">Publication & Research</a>
    <a href="#professional">Professional Development</a>
    <a href="#leadership">Leadership and Administration</a>
</div>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <h1>Welcome to the Dashboard</h1>
    <p>Click the menu button (top-right) to open the right-side navigation.</p>
    <!-- You can include dynamic PHP content here -->
    <?php
    // Example PHP dynamic content
    echo "<p>Current time: " . date("Y-m-d H:i:s") . "</p>";
    ?>
</div>

<script>
    // Get DOM elements
    const sidebar = document.getElementById("sidebar");
    const openBtn = document.getElementById("openSidebar");
    const closeBtn = document.getElementById("closeSidebar");
    const mainContent = document.getElementById("mainContent");

    // Open sidebar
    openBtn.addEventListener("click", () => {
        sidebar.classList.add("active");
        mainContent.classList.add("active");
    });

    // Close sidebar
    closeBtn.addEventListener("click", () => {
        sidebar.classList.remove("active");
        mainContent.classList.remove("active");
    });

    // Optional: Close sidebar when clicking outside
    window.addEventListener("click", (event) => {
        if (event.target === sidebar) {
            sidebar.classList.remove("active");
            mainContent.classList.remove("active");
        }
    });
</script>

</body>
</html>
