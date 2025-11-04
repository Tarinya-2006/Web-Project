<?php
session_start();
require 'db_connect.php'; // DB connection file

if (!isset($_SESSION['userid']) || ($_SESSION['role'] !== 'therapist' && $_SESSION['role'] !== 'admin')) {
    die("Unauthorized access.");
}

$user_id = $_SESSION['userid'];
$user_role = $_SESSION['role'];

if ($user_role === 'admin') {
    $sql = "SELECT a.*, 
                   u.username AS client_name, 
                   t.username AS therapist_name, 
                   s.service_name 
            FROM appointments a
            JOIN users u ON a.client_id = u.id
            JOIN users t ON a.therapist_id = t.id
            JOIN services s ON a.service_id = s.service_id
            ORDER BY a.appointment_date, a.appointment_time";
    $stmt = $conn->prepare($sql);
} else {
    $sql = "SELECT a.*, 
                   u.username AS client_name, 
                   s.service_name 
            FROM appointments a
            JOIN users u ON a.client_id = u.id
            JOIN services s ON a.service_id = s.service_id
            WHERE a.therapist_id = ?
            ORDER BY a.appointment_date, a.appointment_time";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Appointments</title>
      <link rel="stylesheet" href="/greenlife_wellness/css/dashboard.css">
</head>
<body>

<h2>Manage Appointments</h2>

<?php while ($row = $result->fetch_assoc()): ?>
    <div class="appointment">
        <p><strong>Client:</strong> <?= htmlspecialchars($row['client_name']) ?></p>
        <?php if ($user_role === 'admin'): ?>
            <p><strong>Therapist:</strong> <?= htmlspecialchars($row['therapist_name']) ?></p>
        <?php endif; ?>
        <p><strong>Service:</strong> <?= htmlspecialchars($row['service_name']) ?></p>
        <p><strong>Date:</strong> <?= htmlspecialchars($row['appointment_date']) ?></p>
        <p><strong>Time:</strong> <?= htmlspecialchars($row['appointment_time']) ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($row['status']) ?></p>

        <form method="post" action="update_appointment_status.php">
            <input type="hidden" name="appointment_id" value="<?= $row['appointment_id'] ?>">
            <select name="status">
                <option value="pending" <?= $row['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="confirmed" <?= $row['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                <option value="completed" <?= $row['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                <option value="cancelled" <?= $row['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
            <button type="submit">Update</button>
        </form>
    </div>
<?php endwhile; ?>

</body>
</html>
