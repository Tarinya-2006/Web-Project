<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "greenlife");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['userid'];
$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_username = trim($_POST['username']);
    $new_password = trim($_POST['password']);
    $new_email = trim($_POST['email']);

    if (!empty($new_username) && !empty($new_email)) {
        $stmt = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $new_username, $new_email, $user_id);
        $profile_updated = $stmt->execute();
        $stmt->close();

        if ($profile_updated) {
            $message .= "<p style='color: black;'>Profile updated successfully.</p>";
        } else {
            $message .= "<p style='color: red;'>Failed to update profile.</p>";
        }

        // If password is provided, update it
        if (!empty($new_password)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $hashed_password, $user_id);
            $pass_updated = $stmt->execute();
            $stmt->close();

           
        }
    } else {
        $message = "<p style='color: red;'>Username and email are required.</p>";
    }
}

// Get current user info
$stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Profile | GreenLife Wellness</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f8f5;
            padding: 40px;
        }
        .container {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color:#5A5A5A;
            margin-bottom: 25px;
            text-align: center;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            margin-top: 25px;
            padding: 10px 20px;
            background-color:#D4B15F;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background-color:#E1C16E;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            color:#5A5A5A;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit My Profile</h2>
    
    <?php echo $message; ?>

    <form method="post" action="profile.php">
        <label>Username:</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
        <label>Password (leave blank to keep current):</label>
<input type="password" name="password">


        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

        <button type="submit">Update Profile</button>
    </form>

    <?php
$dashboard = ($_SESSION['role'] === 'therapist') ? "therapist.php" :
             (($_SESSION['role'] === 'admin') ? "admin.php" : "client.php");
?>
<a href="<?= $dashboard ?>">← Back to Dashboard</a>
    
</div>

</body>
</html>
