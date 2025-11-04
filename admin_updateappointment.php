<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'therapist') {
    echo "Unauthorized access.";
    exit();
}

$conn = new mysqli("localhost", "root", "", "greenlife");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$therapist_id = $_SESSION['user_id'];
$today = date("Y-m-d");

$sql = "SELECT a.*, u.username AS client_name, s.service_name
        FROM appointments a
        JOIN users u ON a.client_id = u.id
        JOIN services s ON a.service_id = s.service_id
        WHERE a.therapist_id = ? AND a.appointment_date >= ?
        ORDER BY a.appointment_date ASC, a.appointment_time ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $therapist_id, $today);
$stmt->execute();
$result = $stmt->get_result();

$appointments = [];

while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}

echo json_encode($appointments);
$conn->close();
?>
