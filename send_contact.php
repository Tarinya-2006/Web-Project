<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "greenlife";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form values
$name = $_POST['name'];
$email = $_POST['email']; // optional — you can remove this
$subject = $_POST['subject'];
$message = $_POST['message'];

// Insert into a table called 'contact_messages'
$sql = "INSERT INTO contact_messages (name, email, subject, message)
        VALUES ('$name', '$email', '$subject', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Message saved successfully.'); window.location.href='../contactus.html';</script>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>

