<?php
session_start();
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'client') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "greenlife");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['userid'];

$stmt = $conn->prepare("SELECT * FROM programs WHERE client_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Wellness Programs</title>
    <link rel="stylesheet" href="/greenlife_wellness/css/dashboard.css">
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
            background-color:#E1C16E;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <h2>Your Wellness Programs</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Program Name</th>
                <th>Description</th>
                <th>Start</th>
                <th>End</th>
                <th>Status</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td><?= $row['start_date'] ?></td>
                    <td><?= $row['end_date'] ?></td>
                    <td><?= ucfirst($row['status']) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>You are not enrolled in any programs currently.</p>
    <?php endif; ?>

    <?php
    $stmt->close();
    $conn->close();
    ?>
</body>
</html>
