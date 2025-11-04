<?php
session_start();

// Ensure the user is logged in as a client
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'client') {
    header("Location: login.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "greenlife");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$client_id = $_SESSION['userid'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $feedback = trim($_POST['feedback']);

    if (!empty($feedback)) {
        $stmt = $conn->prepare("INSERT INTO feedback (client_id, message, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("is", $client_id, $feedback);
        if ($stmt->execute()) {
            $message = "<p style='color:black;'>Thank you for your feedback!</p>";
        } else {
            $message = "<p style='color:red;'>Error submitting feedback.</p>";
        }
        $stmt->close();
    } else {
        $message = "<p style='color:red;'>Please enter your feedback before submitting.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Feedback - GreenLife</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f8f5;
            padding: 40px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #5A5A5A;
            margin-bottom: 25px;
        }

        textarea {
            width: 100%;
            height: 150px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
        }

        button {
            background-color: #D4B15F;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 20px;
        }

        button:hover {
            background-color: #E1C16E;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #5A5A5A;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2> Submit Feedback</h2>
        <?php echo $message; ?>

        <form method="POST">
            <textarea name="feedback" placeholder="Write your feedback here..." required></textarea><br>
            <button type="submit">Submit Feedback</button>
        </form>

        <a href="client.php">←Back to Dashboard</a>
    </div>
</body>
</html>
