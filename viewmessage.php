<<?php
session_start();

// DB connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "greenlife";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure user is logged in
if (!isset($_SESSION['userid'])) {
    echo "<p style='color:red;'>You must be logged in to view messages.</p>";
    exit();
}

$user_id = $_SESSION['userid'];

// SENT MESSAGES
$stmt_sent = $conn->prepare("SELECT m.id, m.subject, m.body, m.sent_datetime, u.username AS receiver_name 
                             FROM messages m 
                             JOIN users u ON m.receiver_id = u.id 
                             WHERE m.sender_id = ?");
$stmt_sent->bind_param("i", $user_id);
$stmt_sent->execute();
$result_sent = $stmt_sent->get_result();

// RECEIVED MESSAGES
$stmt_received = $conn->prepare("SELECT m.id, m.subject, m.body, m.sent_datetime, u.username AS sender_name 
                                 FROM messages m 
                                 JOIN users u ON m.sender_id = u.id 
                                 WHERE m.receiver_id = ?");
$stmt_received->bind_param("i", $user_id);
$stmt_received->execute();
$result_received = $stmt_received->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Messages - GreenLife Wellness</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
      background-color: #f7f9f7;
      color: #333;
    }
    h2 {
      color:#333;
      margin-bottom: 10px;
    }
    ul {
      list-style-type: none;
      padding-left: 0;
    }
    li {
      background: white;
      border: 1px solid #ccc;
      border-radius: 6px;
      padding: 15px 20px;
      margin-bottom: 15px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    strong {
      color: black;
    }
    hr {
      border: none;
      border-top: 1px solid #eee;
      margin: 10px 0;
    }
    p.no-messages {
      font-style: italic;
      color: #777;
    }
  </style>
</head>
<body>

<h2>Your Sent Messages</h2>
<?php
if ($result_sent->num_rows > 0) {
    echo "<ul>";
    while ($row = $result_sent->fetch_assoc()) {
        echo "<li><strong>To:</strong> " . htmlspecialchars($row['receiver_name']) . "<br>";
        echo "<strong>Subject:</strong> " . htmlspecialchars($row['subject']) . "<br>";
        echo "<strong>Message:</strong> " . nl2br(htmlspecialchars($row['body'])) . "<br>";
        echo "<strong>Sent:</strong> " . $row['sent_datetime'] . "<hr></li>";
    }
    echo "</ul>";
} else {
    echo "<p class='no-messages'>No sent messages found.</p>";
}
?>

<h2> Received Messages (Replies)</h2>
<?php
if ($result_received->num_rows > 0) {
    echo "<ul>";
    while ($row = $result_received->fetch_assoc()) {
        echo "<li><strong>From:</strong> " . htmlspecialchars($row['sender_name']) . "<br>";
        echo "<strong>Subject:</strong> " . htmlspecialchars($row['subject']) . "<br>";
        echo "<strong>Message:</strong> " . nl2br(htmlspecialchars($row['body'])) . "<br>";
        echo "<strong>Received:</strong> " . $row['sent_datetime'] . "<hr></li>";
    }
    echo "</ul>";
} else {
    echo "<p class='no-messages'>No received messages found.</p>";
}
?>

</body>
</html>

<?php
$stmt_sent->close();
$stmt_received->close();
$conn->close();
?>
