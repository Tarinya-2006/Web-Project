<?php
session_start();
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'client') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "greenlife");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$results = [];
$searchQuery = "";

if (isset($_GET['query']) && trim($_GET['query']) !== "") {
    $searchQuery = trim($_GET['query']);
    $search = "%" . $conn->real_escape_string($searchQuery) . "%";

    $stmt = $conn->prepare("SELECT * FROM services WHERE (service_name LIKE ? OR category LIKE ?) AND is_active = 1");
    $stmt->bind_param("ss", $search, $search);
    $stmt->execute();
    $results = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Search Wellness Services - GreenLife</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background-color: #f4f8f5;
        }
        h2 {
            color: #333;
        }
        form {
            margin-bottom: 20px;
        }
        input[type="text"] {
            padding: 10px;
            width: 300px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #E1C16E;
            color: white;
        }
         button {
            padding: 10px 15px;
            background-color: #E1C16E;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background-color: #D4B15F;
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

<h2>Search Wellness Services</h2>

<form method="GET" action="searchservices.php">
    <input type="text" name="query" placeholder="Enter service name or category..." value="<?= htmlspecialchars($searchQuery); ?>" required>
    <button type="submit">Search</button>
</form>

<?php if (!empty($searchQuery)): ?>
    <h3>Search Results for: <em><?= htmlspecialchars($searchQuery); ?></em></h3>
<?php endif; ?>

<?php if ($results && $results->num_rows > 0): ?>
    <table>
        <tr>
            <th>Service Name</th>
            <th>Category</th>
            <th>Description</th>
            <th>Duration (mins)</th>
            <th>Price (LKR)</th>
        </tr>
        <?php while ($row = $results->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['service_name']) ?></td>
                <td><?= htmlspecialchars($row['category']) ?></td>
                <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
                <td><?= $row['duration_minutes'] ?></td>
                <td><?= number_format($row['price'], 2) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php elseif (!empty($searchQuery)): ?>
    <p>No services found for your search.</p>
<?php endif; ?>

<a href="client.php" class="btn">Back to Dashboard</a>


</body>
</html>
