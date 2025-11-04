<?php
session_start();

// Check if therapist is logged in
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'therapist') {
    header("Location: login.php");
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "greenlife";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Therapist ID from session
$therapist_id = $_SESSION['userid'];

// Fetch appointments assigned to this therapist
$sql = "SELECT 
            a.appointment_id, 
            a.appointment_date, 
            a.appointment_time, 
            a.status, 
            s.service_name, 
            u.username AS client_name 
        FROM appointments a
        JOIN services s ON a.service_id = s.service_id
        JOIN users u ON a.client_id = u.id
        WHERE a.therapist_id = ?
        ORDER BY a.appointment_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $therapist_id);
$stmt->execute();
$result = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Therapist Appointments</title>
    <link rel="stylesheet" href="/greenlife_wellness/css/therapistdashboard.css"> 
</head> 
<body>

<h2 style="text-align:center">Your Appointments</h2>

<table>
    <tr>
        <th>Date</th>
        <th>Time</th>
        <th>Service</th>
        <th>Client</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                <td><?php echo htmlspecialchars($row['appointment_time']); ?></td>
                <td><?php echo htmlspecialchars($row['service_name']); ?></td>
                <td><?php echo htmlspecialchars($row['client_name']); ?></td>
                <td><?php echo ucfirst($row['status']); ?></td>
                <td>
                    <form method="POST" action="update_appointment_status.php">
                        <input type="hidden" name="appointment_id" value="<?php echo $row['appointment_id']; ?>">
                        <select name="status">
                            <option value="pending" <?php if ($row['status'] == 'pending') echo 'selected'; ?>>Pending</option>
                            <option value="confirmed" <?php if ($row['status'] == 'confirmed') echo 'selected'; ?>>Confirmed</option>
                            <option value="completed" <?php if ($row['status'] == 'completed') echo 'selected'; ?>>Completed</option>
                            <option value="cancelled" <?php if ($row['status'] == 'cancelled') echo 'selected'; ?>>Cancelled</option>
                        </select>
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="6">No appointments found.</td>
        </tr>
    <?php endif; ?>
</table>

<div class="back-btn">
    <a href="therapist.php">← Back to Dashboard</a>
</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
