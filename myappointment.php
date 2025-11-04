<?php
session_start();
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'client') {
    header("Location: login.php");
    exit();
}

$userid = $_SESSION['userid'];
$conn = new mysqli("localhost", "root", "", "greenlife");

$sql = "SELECT a.appointment_id, a.appointment_date, a.appointment_time, a.status,
               s.service_name, t.username AS therapist_name
        FROM appointments a
        JOIN services s ON a.service_id = s.service_id
        JOIN users t ON a.therapist_id = t.id
        WHERE a.client_id = ?
        ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userid);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Appointments</title>
    <style>
        body { font-family: Arial; margin: 20px; background-color: #f0f4f7; }
        table { border-collapse: collapse; width: 100%; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background-color: #e8f0fe; }
        .cancel-btn {
            color: #e60000;
            font-weight: bold;
            text-decoration: none;
        }
        .cancel-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>My Appointments</h2>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'cancelled'): ?>
    <p style="color: green;">Appointment cancelled successfully.</p>
<?php endif; ?>

<?php if ($result->num_rows > 0): ?>
<table>
    <tr>
        <th>Service</th>
        <th>Therapist</th>
        <th>Date</th>
        <th>Time</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['service_name']) ?></td>
        <td><?= htmlspecialchars($row['therapist_name']) ?></td>
        <td><?= $row['appointment_date'] ?></td>
        <td><?= $row['appointment_time'] ?></td>
        <td><?= ucfirst($row['status']) ?></td>
        <td>
            <?php if (in_array($row['status'], ['pending', 'confirmed'])): ?>
                <a class="cancel-btn" href="cancel_appointment.php?id=<?= $row['appointment_id'] ?>" onclick="return confirm('Are you sure you want to cancel this appointment?');">Cancel</a>
            <?php else: ?>
                -
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<?php else: ?>
    <p>No appointments found.</p>
<?php endif; ?>

</body>
</html>
