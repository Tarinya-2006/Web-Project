<?php
session_start();

// Ensure user is logged in and has admin role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Connect to the database
$conn = new mysqli("localhost", "root", "", "greenlife");

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query all users from the 'users' table
$result = $conn->query("SELECT * FROM users");

// Optional: handle query failure
if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!-- Include external CSS for styling -->
<link rel="stylesheet" href="/greenlife_wellness/css/dashboard.css"> 

<h2>Manage Users</h2>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>  <!-- escape id as well, just in case -->
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['role']) ?></td>
            <td>
                <a href="edit_user.php?id=<?= urlencode($row['id']) ?>">Edit</a> |
                <a href="delete_user.php?id=<?= urlencode($row['id']) ?>" onclick="return confirm('Delete this user?')">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php
// Close the database connection (optional but recommended)
$conn->close();
?>

