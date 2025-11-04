<?php
session_start();

if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'therapist') {
    header("Location: login.php");
    exit();
}

$therapist_id = $_SESSION['userid'];

// Database connection
$conn = new mysqli('localhost', 'root', '', 'greenlife');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch distinct clients who have appointments with this therapist
$sql = "
    SELECT DISTINCT u.id, u.username, u.email
    FROM users u
    JOIN appointments a ON u.id = a.client_id
    WHERE a.therapist_id = ?
    ORDER BY u.username ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $therapist_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Clients - Therapist Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 80%; border-collapse: collapse; margin: auto; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color:#E1C16E; color: white; }
        tr:hover { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>

<h2>My Clients</h2>

<?php if ($result->num_rows > 0): ?>
    <table>
        <tr>
            <th>Client Name</th>
            <th>Email</th>
          
        </tr>
        <?php while ($client = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($client['username']); ?></td>
                <td><?php echo htmlspecialchars($client['email']); ?></td>
                
            </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <p style="text-align:center;">No clients found.</p>
<?php endif; ?>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
