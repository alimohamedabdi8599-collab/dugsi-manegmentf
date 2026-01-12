<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$allowed_pages = ['dashboard', 'students', 'attendance', 'fees', 'reports'];

if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= ucfirst($page) ?> - Dugsiga Manager
    </title>
    <link rel="stylesheet" href="assets/css/index.css">
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modal-overlay.show {
            opacity: 1;
        }
    </style>
</head>

<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div style="margin-bottom: 2.5rem; display: flex; align-items: center; gap: 0.75rem;">
                <i data-feather="hexagon" style="color: var(--primary);"></i>
                <h2 style="font-size: 1.25rem;">Dugsiga</h2>
            </div>

            <nav style="flex: 1;">
                <a href="?page=dashboard" class="nav-link <?= $page == 'dashboard' ? 'active' : '' ?>">
                    <i data-feather="grid"></i> Dashboard
                </a>
                <a href="?page=students" class="nav-link <?= $page == 'students' ? 'active' : '' ?>">
                    <i data-feather="users"></i> Students
                </a>
                <a href="?page=attendance" class="nav-link <?= $page == 'attendance' ? 'active' : '' ?>">
                    <i data-feather="calendar"></i> Attendance
                </a>
                <a href="?page=fees" class="nav-link <?= $page == 'fees' ? 'active' : '' ?>">
                    <i data-feather="dollar-sign"></i> Fees
                </a>
                <a href="?page=reports" class="nav-link <?= $page == 'reports' ? 'active' : '' ?>">
                    <i data-feather="file-text"></i> Reports
                </a>
            </nav>

            <a href="logout.php" class="nav-link" style="color: var(--danger);">
                <i data-feather="log-out"></i> Logout
            </a>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h2 style="font-size: 1.75rem; margin-bottom: 0.25rem;">
                        <?= ucfirst($page) ?>
                    </h2>
                    <p style="color: #64748b;">Welcome back, Admin</p>
                </div>
            </header>

            <div id="content-area">
                <?php
                $view_path = "views/{$page}.php";
                if (file_exists($view_path)) {
                    include $view_path;
                } else {
                    echo "<div class='glass-panel' style='padding: 2rem;'>View not found.</div>";
                }
                ?>
            </div>
        </main>
    </div>

    <script src="assets/js/app.js"></script>
</body>

</html>