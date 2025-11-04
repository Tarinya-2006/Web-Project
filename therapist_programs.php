<?php
session_start();
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'therapist') {
    header("Location: login.php");
    exit();
}
$therapist_id = $_SESSION['userid'];
$conn = new mysqli("localhost", "root", "", "greenlife");

// Handle insert or update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_id = $_POST['client_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO programs (client_id, therapist_id, title, description, start_date, end_date, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisssss", $client_id, $therapist_id, $title, $description, $start_date, $end_date, $status);
    $stmt->execute();
    $stmt->close();
}

// Fetch clients assigned to therapist
$clients = $conn->query("SELECT DISTINCT u.id, u.username FROM appointments a JOIN users u ON a.client_id = u.id WHERE a.therapist_id = $therapist_id");

// Fetch programs assigned by therapist
$programs = $conn->query("
    SELECT p.*, u.username 
    FROM programs p 
    JOIN users u ON p.client_id = u.id 
    WHERE p.therapist_id = $therapist_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Wellness Programs</title>
    <link rel="stylesheet" href="/greenlife_wellness/css/therapistdashboard.css">
    
</head>
<body>

<h2>Assign Wellness Program</h2>
<form method="POST">
    <label>Client</label>
    <select name="client_id" required>
        <?php while($row = $clients->fetch_assoc()): ?>
            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['username']) ?></option>
        <?php endwhile; ?>
    </select>

    <label>Title</label>
    <input type="text" name="title" required>

    <label>Description</label>
    <textarea name="description" rows="4"></textarea>

    <label>Start Date</label>
    <input type="date" name="start_date">

    <label>End Date</label>
    <input type="date" name="end_date">

    <label>Status</label>
    <select name="status">
        <option value="pending">Pending</option>
        <option value="active">Active</option>
        <option value="completed">Completed</option>
    </select>

    <button type="submit">Assign Program</button>
</form>

<h2>Assigned Programs</h2>
<table>
    <tr>
        <th>Client</th>
        <th>Title</th>
        <th>Start</th>
        <th>End</th>
        <th>Status</th>
        <th>Description</th>
    </tr>
    <?php while($p = $programs->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($p['username']) ?></td>
        <td><?= htmlspecialchars($p['title']) ?></td>
        <td><?= $p['start_date'] ?></td>
        <td><?= $p['end_date'] ?></td>
        <td><?= ucfirst($p['status']) ?></td>
        <td><?= htmlspecialchars($p['description']) ?></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
