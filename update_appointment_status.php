<?php
session_start();
require 'db_connect.php'; // your DB connection file

// Check if user is logged in and is therapist or admin
if (!isset($_SESSION['userid']) || !in_array($_SESSION['role'], ['therapist', 'admin'])) {
    die("Unauthorized access.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_id = isset($_POST['appointment_id']) ? (int)$_POST['appointment_id'] : 0;
    $new_status = isset($_POST['status']) ? $_POST['status'] : '';

    $valid_statuses = ['pending', 'confirmed', 'completed', 'cancelled'];
    if ($appointment_id <= 0 || !in_array($new_status, $valid_statuses)) {
        die("Invalid input.");
    }

    // Optional: Ensure therapist can only update their own appointments
    if ($_SESSION['role'] === 'therapist') {
        $stmt = $conn->prepare("SELECT therapist_id FROM appointments WHERE appointment_id = ?");
        $stmt->bind_param("i", $appointment_id);
        $stmt->execute();
        $stmt->bind_result($therapist_id);
        if ($stmt->fetch() && $therapist_id != $_SESSION['userid']) {
            die("You are not allowed to update this appointment.");
        }
        $stmt->close();
    }

    // Update status
    $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE appointment_id = ?");
    $stmt->bind_param("si", $new_status, $appointment_id);

    if ($stmt->execute()) {
        header("Location: manageappointments.php?updated=1");
        exit();
    } else {
        echo "Failed to update status.";
    }

    $stmt->close();
} else {
    header("Location: manageappointments.php");
    exit();
}
?>
