<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit("Access denied.");
}

$conn = new mysqli("localhost", "root", "", "greenlife");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle adding new service
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_service'])) {
    $name = $_POST['service_name'];
    $desc = $_POST['description'];
    $stmt = $conn->prepare("INSERT INTO services (service_name, description) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $desc);
    $stmt->execute();
    $stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']); // Refresh to show updated list
    exit();
}

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_service'])) {
    $service_id = (int)$_POST['service_id'];
    $stmt = $conn->prepare("DELETE FROM services WHERE service_id = ?");
    $stmt->bind_param("i", $service_id);
    $stmt->execute();
    $stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']); // Refresh to show updated list
    exit();
}

$result = $conn->query("SELECT * FROM services");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Manage Services</title>
<link rel="stylesheet" href="/greenlife_wellness/css/dashboard.css"> 
</head>
<body>

<h2>Manage Services</h2>

<form method="POST">
    <input type="text" name="service_name" placeholder="Service Name" required>
    <textarea name="description" placeholder="Description"></textarea>
    <button type="submit" name="add_service">Add Service</button>
</form>

<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Description</th>
    <th>Actions</th>
  </tr>
  <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($row['service_id']) ?></td>
      <td><?= htmlspecialchars($row['service_name']) ?></td>
      <td><?= htmlspecialchars($row['description']) ?></td>
      <td>
        <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this service?');">
          <input type="hidden" name="service_id" value="<?= $row['service_id'] ?>">
          <button type="submit" name="delete_service" class="delete-btn">Delete</button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>
</table>

</body>
</html>
