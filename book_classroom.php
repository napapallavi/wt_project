<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'cr') {
    header("Location: login.php");
    exit();
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cr_id = $_SESSION['user_id'];
    $room_name = $_POST['room_name'];
    $booking_date = $_POST['booking_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $purpose = $_POST['purpose'];

    $stmt = $conn->prepare("INSERT INTO bookings (cr_id, room_name, booking_date, start_time, end_time, purpose) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $cr_id, $room_name, $booking_date, $start_time, $end_time, $purpose);
    
    if ($stmt->execute()) {
        $message = "Classroom booking requested successfully!";
        $message_type = "success";
    } else {
        $message = "An error occurred while booking the classroom.";
        $message_type = "danger";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Classroom - Classroom Management</title>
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
                <a href="dashboard.php" class="nav-item">Dashboard</a>
                <a href="book_classroom.php" class="nav-item active">Book Classroom</a>
                <a href="#" class="nav-item">Manage Classes</a>
                <a href="#" class="nav-item">Announcements</a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
            <!-- Topbar -->
            <header class="topbar">
                <div class="user-info">
                    <span class="role-badge">Class Representative</span>
                    <a href="logout.php" class="secondary-btn">Logout</a>
                </div>
            </header>

            <!-- Dashboard Content -->
            <div class="dashboard-content-area" style="max-width: 800px;">
                <div class="welcome-message">
                    <h1>Book Classroom</h1>
                    <p>Request a classroom reservation.</p>
                </div>

                <div class="role-block">
                    <?php if ($message): ?>
                        <div class="alert <?php echo $message_type; ?>">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>

                    <form action="book_classroom.php" method="POST">
                        <div class="input-group">
                            <label for="room_name">Classroom Name/Number</label>
                            <input type="text" id="room_name" name="room_name" placeholder="e.g. Room 101" required>
                        </div>
                        
                        <div class="input-group">
                            <label for="booking_date">Date</label>
                            <input type="date" id="booking_date" name="booking_date" required>
                        </div>

                        <div class="name-group">
                            <div class="input-group">
                                <label for="start_time">Start Time</label>
                                <input type="time" id="start_time" name="start_time" required>
                            </div>
                            <div class="input-group">
                                <label for="end_time">End Time</label>
                                <input type="time" id="end_time" name="end_time" required>
                            </div>
                        </div>

                        <div class="input-group">
                            <label for="purpose">Purpose of Booking</label>
                            <input type="text" id="purpose" name="purpose" placeholder="e.g. Study session, meeting" required>
                        </div>

                        <button type="submit" class="primary-btn">Submit Request</button>
                    </form>
                </div>
            </div>
        </main>
        
    </div>
</body>

</html>
