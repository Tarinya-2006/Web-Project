<?php
session_start();
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'client') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Emergency Contact - GreenLife Wellness</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f6f5;
            padding: 40px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        h2 {
            color: #5A5A5A;
        }
        p {
            font-size: 18px;
            margin: 15px 0;
        }
        .phone {
            color: #E1C16E;
            font-size: 24px;
            font-weight: bold;
        }
        .email a {
            color: #5A5A5A;
            text-decoration: underline;
        }
        .btn {
            margin-top: 25px;
            display: inline-block;
            padding: 10px 20px;
            background-color: #D4B15F;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
        .btn:hover {
            background-color: #E1C16E;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Emergency Contact Information</h2>

    <p>If you're experiencing a wellness emergency, please contact us immediately:</p>

    <p class="phone">📞 011-1234567</p>
    <p class="email">📧 <a href="mailto:support@greenlife.lk">support@greenlife.lk</a></p>

    <a href="client.php" class="btn">← Back to Dashboard</a>
</div>

</body>
</html>
