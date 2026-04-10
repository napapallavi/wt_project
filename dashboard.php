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
    <div class="container" style="max-width:1000px;">
        <div class="dashboard" style="display:block;">
            <div class="dashboard-header">
                <h2>Dashboard</h2>
                <div class="user-info">
                    <span class="role-badge">
                        <?php echo htmlspecialchars($display_role); ?>
                    </span>
                    <a href="logout.php" class="secondary-btn" style="text-decoration:none;">Logout</a>
                </div>
            </div>

            <div class="dashboard-content">
                <div class="welcome-message">
                    <h1>Welcome back,
                        <?php echo htmlspecialchars($name); ?>!
                    </h1>
                    <p>Access your classroom resources here.</p>
                </div>

                <?php if ($role === 'admin'): ?>
                    <div class="role-block">
                        <h3>Admin Console</h3>
                        <div class="card-grid">
                            <div class="card">Manage Users</div>
                            <div class="card">System Settings</div>
                            <div class="card">Global Reports</div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($role === 'cr'): ?>
                    <div class="role-block">
                        <h3>Class Representative Tools</h3>
                        <div class="card-grid">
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
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>