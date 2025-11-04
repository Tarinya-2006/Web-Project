<?php
session_start();
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "greenlife");

$users_result = $conn->query("SELECT COUNT(*) AS total FROM users");
$appointments_result = $conn->query("SELECT COUNT(*) AS total FROM appointments");
$programs_result = $conn->query("SELECT COUNT(*) AS total FROM programs");



// Store results in variables
$users_count = $users_result->fetch_assoc()['total'];
$appointment_count = $appointments_result->fetch_assoc()['total'];
$program_count = $programs_result->fetch_assoc()['total'];


// Database connection
$conn = new mysqli("localhost", "root", "", "greenlife");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch feedback with usernames
$sql = "SELECT f.message, f.created_at, u.username 
        FROM feedback f 
        JOIN users u ON f.client_id = u.id 
        ORDER BY f.created_at DESC";
$result = $conn->query($sql);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | GreenLife Wellness</title>
    <link rel="stylesheet" href="/greenlife_wellness/css/admindashboard.css">
</head>
<body>

<div class="dashboard">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>GREEN LIFE WELLNESS</h2>
        <ul>
            <li><a href="admindashboard.php">Dashboard</a></li>
            <li><a href="adminusers.php">Manage Users</a></li>
            <li><a href="manageappointments.php">Manage Appointments</a></li>
            <li><a href="manageservices.php">Manage Services</a></li>
            <li><a href="view_inquries.php">View Inquries</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="welcome-banner">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
            <p>Role- <?php echo htmlspecialchars($_SESSION['role']); ?><p>
            <p>Here's your system overview at a glance.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Users</h3>
               <div class="number"><?php echo $users_count; ?></div>
        <a class="btn" href="manageusers.php">View</a>
            </div>
            <div class="stat-card">
                <h3>Appointments</h3>
               <div class="number"><?php echo $appointment_count; ?></div>
        <a class="btn" href="manageappointments.php">View</a>
            </div>
          
            <div class="stat-card">
                <h3>Message</h3>
                  
        <a class="btn" href="messages.php">Click</a>
            </div>
</div>
</br>
 <div class="main-content">
<div class="admin-section">
  <h2>Client Feedback</h2>
  <table border="1" cellpadding="10">
    <thead>
      <tr>
        <th>Client</th>
        <th>Feedback</th>
        <th>Date Submitted</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
          <td><?= $row['created_at'] ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

</body>
</html>
