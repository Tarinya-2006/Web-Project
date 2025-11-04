<?php
session_start();

// Redirect if not logged in or not a client
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'client') {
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

// Get client ID
$client_id = $_SESSION['userid'];

// Fetch appointments
$sql = "SELECT a.appointment_id,a.appointment_date, a.appointment_time, a.status, s.service_name AS service_name, t.username AS therapist_name
        FROM appointments a
        JOIN services s ON a.service_id = s.service_id
        LEFT JOIN users t ON a.therapist_id = t.id
        WHERE a.client_id = ?
        ORDER BY a.appointment_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $client_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Your Appointments</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background-color: #f9f9f9;
        }
        h2 {
            text-align: center;
        }
        table {
            margin: auto;
            width: 90%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 14px;
            text-align: center;
        }
        th {
            background-color:#E1C16E;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .back-btn {
            margin: 30px auto;
            display: block;
            text-align: center;
        }
        .back-btn a {
            text-decoration: none;
            background-color: #E1C16E;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<h2>Your Appointments</h2>

<table>
    <tr>
        <th>Date</th>
        <th>Time</th>
        <th>Service</th>
        <th>Therapist</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                <td><?php echo htmlspecialchars($row['appointment_time']); ?></td>
                <td><?php echo htmlspecialchars($row['service_name']); ?></td>
                <td><?php echo htmlspecialchars($row['therapist_name'] ?? 'Pending Assignment'); ?></td>
                <td><?php echo ucfirst($row['status']); ?></td>
                <td>
                    <?php if (in_array(strtolower($row['status']), ['pending', 'confirmed'])): ?>
                        <a href="cancel_appointment.php?id=<?php echo $row['appointment_id']; ?>" 
                           onclick="return confirm('Are you sure you want to cancel this appointment?');"
                           style="color: white; background-color: #d9534f; padding: 6px 12px; text-decoration: none; border-radius: 4px;">
                           Cancel
                        </a>
                    <?php else: ?>
                        <span style="color: gray;">cancelled</span>
                    <?php endif; ?>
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
    <a href="client.php">← Back to Dashboard</a>
</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
