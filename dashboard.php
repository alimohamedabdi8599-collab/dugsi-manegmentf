<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
// Session Timeout
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 300)) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=1");
    exit;
}
$_SESSION['last_activity'] = time();

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$allowed_pages = ['dashboard', 'students', 'attendance', 'fees', 'reports', 'users'];
if (!in_array($page, $allowed_pages))
    $page = 'dashboard';

require_once 'config/db.php';
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$currentUser = $stmt->fetch();
$userAvatar = isset($currentUser['profile_picture']) && $currentUser['profile_picture'] ? 'assets/uploads/' . $currentUser['profile_picture'] : 'https://ui-avatars.com/api/?name=' . $currentUser['username'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= ucfirst($page) ?> - Dugsiga Manager</title>
    <link rel="stylesheet" href="assets/css/index.css">
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="app-container">
        <aside class="sidebar">
            <div class="brand"><i data-feather="hexagon"
                    style="margin-right: 0.5rem; fill: rgba(59, 130, 246, 0.2);"></i> Architect</div>
            <div class="nav-menu">
                <div class="nav-category">Main</div>
                <a href="?page=dashboard" class="nav-link <?= $page == 'dashboard' ? 'active' : '' ?>"><i
                        data-feather="grid"></i> Dashboard</a>
                <a href="?page=users" class="nav-link <?= $page == 'users' ? 'active' : '' ?>"><i
                        data-feather="user"></i> Users</a>
                <div class="nav-category" style="margin-top: 1.5rem;">Academic</div>
                <a href="?page=students" class="nav-link <?= $page == 'students' ? 'active' : '' ?>"><i
                        data-feather="users"></i> Students</a>
                <a href="?page=attendance" class="nav-link <?= $page == 'attendance' ? 'active' : '' ?>"><i
                        data-feather="calendar"></i> Attendance</a>
                <div class="nav-category" style="margin-top: 1.5rem;">Finance</div>
                <a href="?page=fees" class="nav-link <?= $page == 'fees' ? 'active' : '' ?>"><i
                        data-feather="dollar-sign"></i> Fees</a>
                <a href="?page=reports" class="nav-link <?= $page == 'reports' ? 'active' : '' ?>"><i
                        data-feather="file-text"></i> Reports</a>
            </div>
        </aside>
        <div class="main-wrapper">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="btn-outline" style="border:none; padding: 0.5rem;"
                        onclick="document.querySelector('.sidebar').classList.toggle('open')"><i
                            data-feather="menu"></i></button>
                    <div class="search-box"><i data-feather="search"></i><input type="text" placeholder="Search...">
                    </div>
                </div>
                <div class="topbar-right">
                    <div class="user-profile">
                        <img src="<?= $userAvatar ?>" class="user-avatar">
                        <div style="font-size: 0.875rem; line-height: 1.2;">
                            <div style="font-weight: 600;">
                                <?= htmlspecialchars($currentUser['first_name'] . ' ' . $currentUser['last_name']) ?></div>
                            <div style="font-size: 0.75rem; color: var(--text-secondary);">
                                <?= $currentUser['user_type'] ?></div>
                        </div>
                        <a href="logout.php" style="color: var(--danger); margin-left: 0.5rem;" title="Logout"><i
                                data-feather="log-out" style="width: 16px;"></i></a>
                    </div>
                </div>
            </header>
            <div class="content">
                <div style="margin-bottom: 2rem;">
                    <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);"><?= ucfirst($page) ?>
                    </h2>
                </div>
                <?php
                $view_path = "views/{$page}.php";
                if (file_exists($view_path))
                    include $view_path;
                else
                    echo "<div class='card'>View not found.</div>";
                ?>
            </div>
        </div>
    </div>
    <script src="assets/js/app.js"></script>
</body>

</html>