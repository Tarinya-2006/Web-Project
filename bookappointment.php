<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "greenlife";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Assume client ID from session (logged-in user)
    if (!isset($_SESSION['userid'])) {
        // Not logged in
        die("You must be logged in to book an appointment.");
    }
    $client_id = $_SESSION['userid'];

    $therapist_id = isset($_POST['therapist_id']) ? (int)$_POST['therapist_id'] : 0;
    $service_id = isset($_POST['service_id']) ? (int)$_POST['service_id'] : 0;
    $appointment_date = isset($_POST['appointment_date']) ? sanitize_input($_POST['appointment_date']) : '';
    $appointment_time = isset($_POST['appointment_time']) ? sanitize_input($_POST['appointment_time']) : '';
    $notes = isset($_POST['notes']) ? sanitize_input($_POST['notes']) : '';

    $errors = [];

    // Validate inputs
    if ($therapist_id <= 0) {
        $errors[] = "Please select a valid therapist.";
    }
    if ($service_id <= 0) {
        $errors[] = "Please select a valid service.";
    }
    if (empty($appointment_date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $appointment_date)) {
        $errors[] = "Please select a valid appointment date.";
    }
    if (empty($appointment_time) || !preg_match('/^\d{2}:\d{2}$/', $appointment_time)) {
        $errors[] = "Please select a valid appointment time.";
    }

    // Check roles in DB (client and therapist)
    if (empty($errors)) {
        // Check client role
        $stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->bind_param("i", $client_id);
        $stmt->execute();
        $stmt->bind_result($client_role);
        if ($stmt->fetch()) {
            if ($client_role !== 'client') {
                $errors[] = "You are not authorized to book appointments as a client.";
            }
        } else {
            $errors[] = "Client ID does not exist.";
        }
        $stmt->close();
    }

    if (empty($errors)) {
        // Check therapist role
        $stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->bind_param("i", $therapist_id);
        $stmt->execute();
        $stmt->bind_result($therapist_role);
        if ($stmt->fetch()) {
            if ($therapist_role !== 'therapist') {
                $errors[] = "Selected therapist is invalid.";
            }
        } else {
            $errors[] = "Therapist ID does not exist.";
        }
        $stmt->close();
    }

    // If no errors, insert appointment
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO appointments (client_id, therapist_id, service_id, appointment_date, appointment_time, status, notes) VALUES (?, ?, ?, ?, ?, 'pending', ?)");
        if ($stmt) {
            $stmt->bind_param("iiisss", $client_id, $therapist_id, $service_id, $appointment_date, $appointment_time, $notes);
            if ($stmt->execute()) {
                // Redirect to a success page or back with a success message
                header("Location: ../greenlife.html?success=1");
                exit();
            } else {
                $errors[] = "Database error: Could not save appointment.";
            }
            $stmt->close();
        } else {
            $errors[] = "Database error: Unable to prepare statement.";
        }
    }

    // Display errors if any (avoid output before headers in production)
    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo "<p style='color:red;'>" . $error . "</p>";
        }
        echo '<p><a href="../greenlife.html">Go back to booking page</a></p>';
    }
} else {
    // Invalid access
    header("Location: ../greenlife.html");
    exit();
}

$conn->close();
?>
