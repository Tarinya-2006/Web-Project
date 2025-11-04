<?php
session_start();

// Check if logged in and role is therapist
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'therapist') {
    header("Location: login.php");
    exit();
}

$therapist_id = $_SESSION['userid'];

// Database connection
$conn = new mysqli("localhost", "root", "", "greenlife");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch messages sent to the therapist
$stmt = $conn->prepare("SELECT m.subject, m.body, m.sent_datetime, u.username AS sender_name 
                        FROM messages m 
                        JOIN users u ON m.sender_id = u.id 
                        WHERE m.receiver_id = ?");
$stmt->bind_param("i", $therapist_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Messages from Clients</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 30px; }
        .message-box { background: white; border: 1px solid #ddd; padding: 20px; margin-bottom: 15px; border-radius: 5px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); }
        h2 { text-align: center; }
    </style>
</head>
<body>

<h2>Messages from Clients</h2>

<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="message-box">
            <strong>From:</strong> <?= htmlspecialchars($row['sender_name']) ?><br>
            <strong>Subject:</strong> <?= htmlspecialchars($row['subject']) ?><br>
            <strong>Message:</strong><br> <?= nl2br(htmlspecialchars($row['body'])) ?><br>
            <small><strong>Sent on:</strong> <?= $row['sent_datetime'] ?></small>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No messages found.</p>
<?php endif; ?>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
