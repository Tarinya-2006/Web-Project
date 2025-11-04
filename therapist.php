<?php
session_start();

// Ensure therapist is logged in
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'therapist') {
    header("Location: login.php");
    exit();
}

$therapist_id = $_SESSION['userid'];

// Database connection
$conn = new mysqli("localhost", "root", "", "greenlife");

// Fetch counts
$appointment_count = 0;
$client_count = 0;
$unread_count = 0;

$stmt = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE therapist_id = ?");
$stmt->bind_param("i", $therapist_id);
$stmt->execute();
$stmt->bind_result($appointment_count);
$stmt->fetch();
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(DISTINCT client_id) FROM appointments WHERE therapist_id = ?");
$stmt->bind_param("i", $therapist_id);
$stmt->execute();
$stmt->bind_result($client_count);
$stmt->fetch();
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0");
$stmt->bind_param("i", $therapist_id);
$stmt->execute();
$stmt->bind_result($unread_count);
$stmt->fetch();
$stmt->close();

// Get total appointments and completed ones for this therapist
$stmt = $conn->prepare("
    SELECT 
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed,
        COUNT(*) AS total
    FROM appointments
    WHERE therapist_id = ?
");
$stmt->bind_param("i", $therapist_id);
$stmt->execute();
$stmt->bind_result($completed, $total);
$stmt->fetch();
$stmt->close();

$progress_percent = ($total > 0) ? round(($completed / $total) * 100) : 0;
// Fetch upcoming appointments for this therapist
$today = date("Y-m-d");

$stmt = $conn->prepare("
    SELECT a.appointment_date, a.appointment_time, u.username AS client_name, s.service_name
    FROM appointments a
    JOIN users u ON a.client_id = u.id
    JOIN services s ON a.service_id = s.service_id
    WHERE a.therapist_id = ? AND a.appointment_date >= ?
    ORDER BY a.appointment_date, a.appointment_time
");
$stmt->bind_param("is", $therapist_id, $today);
$stmt->execute();
$upcoming_result = $stmt->get_result();


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Therapist Dashboard | GreenLife Wellness</title>
    <link rel="stylesheet" href="/greenlife_wellness/css/therapistdashboard.css">
</head>
<body>
<div class="dashboard">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>GREEN LIFE WELLNESS</h2>
        <ul>
            <li><a href="therapist.php">Dashboard</a></li>
            <li><a href="therapist_programs.php">Programs</a></li>
            <li><a href="messages.php">Messages</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="welcome-banner">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            <p>Role- <?php echo htmlspecialchars($_SESSION['role']); ?></p>
            <p>Here’s your current status overview.</p>
        </div>

        <div class="stats-grid">
                <div class="stat-card">
                <img src="/greenlife_wellness/images/appointment.png" alt="Appointments" class="card-icon">
                <h3>Appointments</h3>
                <h3><?php echo $appointment_count; ?></h3>
               <a href="therapistappointment.php" class="btn">View Appointments</a>
            </div>
            <div class="stat-card">
                <img src="/greenlife_wellness/images/client.png" alt="Appointments" class="card-icon">
                <h3>Clients</h3>
                <h3><?php echo $client_count; ?></h3>
               <a href="therapistclients.php" class="btn">View Clients</a>
            </div>
            <div class="stat-card">
                <img src="/greenlife_wellness/images/message.png" alt="Appointments" class="card-icon">
                <h3>Unread Messages</h3>
                <h3><?php echo $unread_count; ?></h3>
                <a href="therapistmessages.php" class="btn">View Messages</a>
            </div>
            
        </div>
        <h3>Client Progress</h3>
<div class="progress-bar">
    <div class="progress" style="width: <?php echo $progress_percent; ?>%;"></div>
</div>
<p><?php echo $progress_percent; ?>% completed</p>

<h2>Upcoming Appointments</h2>
<div class="appointment-list">
  <?php if ($upcoming_result->num_rows > 0): ?>
    <?php while ($row = $upcoming_result->fetch_assoc()): ?>
      <div class="appointment-box">
        <p><strong>Client:</strong> <?= htmlspecialchars($row['client_name']) ?></p>
        <p><strong>Service:</strong> <?= htmlspecialchars($row['service_name']) ?></p>
        <p><strong>Date:</strong> <?= $row['appointment_date'] ?></p>
        <p><strong>Time:</strong> <?= $row['appointment_time'] ?></p>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p>No upcoming appointments.</p>
  <?php endif; ?>
</div>


    </div>
</div>
</body>
</html>