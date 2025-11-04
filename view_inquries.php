<?php
session_start();
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "greenlife");

$role_filter = isset($_GET['role']) ? $_GET['role'] : '';

// Fetch messages with optional filter
$query = "
    SELECT m.*, u.username, u.role
    FROM messages m
    JOIN users u ON m.sender_id = u.id
";
if ($role_filter) {      
    $query .= " WHERE u.role = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $role_filter);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($query);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - View Inquiries</title>
    <style>
        body {
            font-family: Arial;
            background: #f8f9fa;
            padding: 20px;
        }
        h2 {
            color: #333;
            text-align:center;
        }
        .filter {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: left;
        }
        th {
            background: #E1C16E;
            color: white;
        }
    </style>
</head>
<body>

<h2>Admin Panel - View Inquiries</h2>

<div class="filter">
    <form method="get" action="">
        <label for="role">Filter by Role:</label>
        <select name="role" onchange="this.form.submit()">
            <option value="">All</option>
            <option value="client" <?= $role_filter === 'client' ? 'selected' : '' ?>>Clients</option>
            <option value="therapist" <?= $role_filter === 'therapist' ? 'selected' : '' ?>>Therapists</option>
        </select>
    </form>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Role</th>
        <th>Subject</th>
        <th>Message</th>
        <th>Date and Time</th>
        <th>Status</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= $row['role'] ?></td>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td><?= nl2br(htmlspecialchars($row['body'])) ?></td>
            <td><?= $row['sent_datetime'] ?></td>
            <td><?= ucfirst($row['is_read']) ?></td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
