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

// Ensure user is logged in
if (!isset($_SESSION['userid'])) {
    echo "You must be logged in to send messages.";
    exit();
}

$sender_id = $_SESSION['userid'];
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $receiver_id = isset($_POST['receiver_id']) ? (int)$_POST['receiver_id'] : 0;
    $subject = isset($_POST['subject']) ? htmlspecialchars(trim($_POST['subject'])) : '';
    $body = isset($_POST['body']) ? htmlspecialchars(trim($_POST['body'])) : '';

    if ($receiver_id <= 0 || empty($subject) || empty($body)) {
        $errors[] = "All fields are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, subject, body) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $sender_id, $receiver_id, $subject, $body);
        if ($stmt->execute()) {
            $success = "Message sent successfully!";
        } else {
            $errors[] = "Error sending message.";
        }
        $stmt->close();
    }
}

// Fetch users to populate receiver dropdown (except the sender)
$users = [];
$stmt = $conn->prepare("SELECT id, username FROM users WHERE id != ?");
$stmt->bind_param("i", $sender_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Send Message - GreenLife Wellness</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #f4f6fb;
    padding: 40px;
    color: #1e293b;
}

h2 {
    text-align: center;
    color:black; 
    margin-bottom: 30px;
}

form {
    max-width: 500px;
    margin: 0 auto;
    background: white;
    padding: 25px 30px;
    border-radius: 10px;
    
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: black; /* blue-800 */
}

select, input[type="text"], textarea {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 20px;
    border: 2px solid#B2BEB5.; /* blue-300 */
    border-radius: 6px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

select:focus, input[type="text"]:focus, textarea:focus {
    border-color: black; /* blue-600 */
    outline: none;
    box-shadow: 0 0 8px rgba(19, 19, 20, 0.5);
}

button {
    background-color: #E1C16E; /* blue-600 */
    color: white;
    border: none;
    padding: 12px 25px;
    font-size: 1rem;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    width: 100%;
}

button:hover {
    background-color: black; /* blue-800 */
}

p {
    text-align: center;
    font-weight: 600;
}

p[style*="color: green"] {
    color: #16a34a; /* green-600 for success */
}


</style>
</head>
<body>

<h2>Send Message</h2>

<?php
if ($success) {
    echo "<p style='color: green;'>$success</p>";
}
if ($errors) {
    foreach ($errors as $error) {
        echo "<p style='color: red;'>$error</p>";
    }
}
?>

<form method="POST" action="">
    <label for="receiver_id">Receiver:</label>
    <select name="receiver_id" required>
        <option value="">-- Select Receiver --</option>
        <?php foreach ($users as $user): ?>
            <option value="<?php echo $user['id']; ?>">
                <?php echo htmlspecialchars($user['username']); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label for="subject">Subject:</label>
    <input type="text" name="subject" required />
    <br><br>

    <label for="body">Message:</label><br />
    <textarea name="body" rows="5" cols="40" required></textarea>
    <br><br>

    <button type="submit">Send Message</button>
</form>

</body>
</html>
