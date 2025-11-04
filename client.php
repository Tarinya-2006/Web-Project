<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "greenlife";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Session check
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'client') {
    header("Location: login.php");
    exit();
}

// Fetch client data
$user_id = $_SESSION['userid'];
$appointment_count = 0;
$program_count = 0;
$message_count = 0;

try {
    // Appointment count
    $stmt = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE client_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($appointment_count);
    $stmt->fetch();
    $stmt->close();

    // Active program count
    $stmt = $conn->prepare("SELECT COUNT(*) FROM programs WHERE client_id = ? AND status = 'active'");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($program_count);
    $stmt->fetch();
    $stmt->close();

    // Unread messages count
   
$stmt = $conn->prepare("SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($message_count);
$stmt->fetch();
$stmt->close();


} catch (mysqli_sql_exception $e) {
    error_log("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Client Dashboard | GreenLife Wellness</title>
  <link rel="stylesheet" href="/greenlife_wellness/css/clientdashboard.css">
</head>
<body>

  <!-- Navbar -->
  
      <div class="dashboard">
        <!-- Sidebar Navigation -->
        <div class="sidebar">
            <h2>GREEN LIFE WELLNESS</h2>
            <ul>
                <li><a href="client.php">DASHBOARD</a></li>
                <li><a href="appointments.php">APPOINTMENTS</a></li>
                <li><a href="searchservices.php">SEARCH SERVICES</a></li>
                <li><a href="messages.php">INQUIRIES</a></li>
                <li><a href="profile.php">PROFILE</a></li>
                <li><a href="logout.php">LOGOUT</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Welcome Banner -->
            <div class="welcome-banner">
                <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
                <p>Role- <?php echo htmlspecialchars($_SESSION['role']); ?></p>
                <p>Your wellness journey starts here.</p>
            </div>
            
            <!-- Quick Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Appointments</h3>
                    <p><?php echo $appointment_count; ?> scheduled</p>
                     <a href="appointments.php" class="btn">View Appointments</a>
                </div>
                
                <div class="stat-card">
                    <h3>Wellness Programs</h3>
                    <p><?php echo $program_count; ?> active</p>
                    <a href="programs.php" class="btn">View Programs</a>
                </div>
                
                <div class="stat-card">
                    <h3>Messages</h3>
                    
                    <p><?php echo $message_count; ?> new</p>
      <a href="viewmessage.php" class="btn">View Message</a>
                </div>
                
                <div class="stat-card">
                    <h3>Wellness Streak</h3>
                    <div class="number">14</div>
                    <p>days</p>
                    <div class="progress-bar">
                        <div class="progress"></div>
                    </div>
                </div>
            </div>
            
            <!-- Features Grid -->
            <div class="features-grid">
                <div class="feature-card">
                    <h3>Quick Actions</h3>
                    <a href="bookappointment.php" class="btn" style="margin: 5px 0; display: block;">Book Appointment</a>
                    <a href="feedback.php" class="btn" style="margin: 5px 0; display: block;">Submit Feedback</a>
                    <a href="emergencycontact.php" class="btn" style="margin: 5px 0; display: block;">Emergency Contact</a>
                </div>
                
                <div class="feature-card">
                    <h3>Recommended Services</h3>
                    <ul>
                        <li>Hot Stone Massage</li>
                        <li>Yoga Class (Friday 9AM)</li>
                        <li>Nutrition Consultation</li>
                    </ul>
                    <a class="btn btn-outline" style="margin-top: 15px;">More Available</a>
                </div>
                
                <div class="feature-card">
                    <h3>Health Progress</h3>
                    <p><strong>Sleep Quality:</strong> 7.5 hrs/night</p>
                    <div class="progress-bar">
                        <div class="progress" style="width: 80%;"></div>
                    </div>
                    
                    <p><strong>Hydration:</strong> 6/8 glasses</p>
                    <div class="progress-bar">
                        <div class="progress" style="width: 75%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>