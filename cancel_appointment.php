<?php
session_start();
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'client') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $appointment_id = (int)$_GET['id'];
    $userid = $_SESSION['userid'];

    $conn = new mysqli("localhost", "root", "", "greenlife");

    $stmt = $conn->prepare("UPDATE appointments SET status = 'cancelled' WHERE appointment_id = ? AND client_id = ? AND status IN ('pending','confirmed')");
    $stmt->bind_param("ii", $appointment_id, $userid);
    $stmt->execute();

    $stmt->close();
    $conn->close();

    header("Location: my_appointments.php?msg=cancelled");
    exit();
} else {
    header("Location: my_appointments.php");
    exit();
}
