<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['user_role'];
$name = $_SESSION['user_name'];
$display_role = ($role === 'cr') ? 'Class Representative' : ucfirst($role);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Classroom Management</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="background-animation"></div>
    <div class="app-container">
        
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <h2>Classroom</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="#" class="nav-item active">Dashboard</a>
                
                <?php if ($role === 'admin'): ?>
                    <a href="#" class="nav-item">Manage Users</a>
                    <a href="#" class="nav-item">System Settings</a>
                <?php endif; ?>
                
                <?php if ($role === 'cr'): ?>
                    <a href="#" class="nav-item">Manage Classes</a>
                    <a href="#" class="nav-item">Announcements</a>
                <?php endif; ?>
                
                <?php if ($role === 'student'): ?>
                    <a href="#" class="nav-item">My Classes</a>
                    <a href="#" class="nav-item">Assignments</a>
                <?php endif; ?>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
            <!-- Topbar -->
            <header class="topbar">
                <div class="user-info">
                    <span class="role-badge">
                        <?php echo htmlspecialchars($display_role); ?>
                    </span>
                    <a href="logout.php" class="secondary-btn">Logout</a>
                </div>
            </header>

            <!-- Dashboard Content -->
            <div class="dashboard-content-area">
                <div class="welcome-message">
                    <h1>Welcome back, <?php echo htmlspecialchars($name); ?>!</h1>
                    <p>Access your classroom resources here.</p>
                </div>

                <?php if ($role === 'admin'): ?>
                    <div class="role-block">
                        <h3>Admin Console</h3>
                        <div class="card-grid">
                            <div class="card">Manage Users</div>
                            <div class="card">System Settings</div>
                            <div class="card">Global Reports</div>
                            <div class="card">Audit Logs</div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($role === 'cr'): ?>
                    <div class="role-block">
                        <h3>Class Representative Tools</h3>
                        <div class="card-grid">
                            <div class="card" onclick="location.href='book_classroom.php'">Book Classroom</div>
                            <div class="card">Manage Classes</div>
                            <div class="card">Announcements</div>
                            <div class="card">Schedule Meetings</div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($role === 'student'): ?>
                    <div class="role-block">
                        <h3>Student Corner</h3>
                        <div class="card-grid">
                            <div class="card">My Classes</div>
                            <div class="card">Assignments</div>
                            <div class="card">Grades</div>
                            <div class="card">Study Materials</div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </main>
        
    </div>
</body>

</html>