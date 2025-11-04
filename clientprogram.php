<?php
session_start();
$client_id = $_SESSION['userid'];

$conn = new mysqli("localhost", "root", "", "greenlife");

$sql = "SELECT p.id, p.title, p.status FROM programs p WHERE p.client_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $client_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Wellness Programs</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            padding: 40px;
            color: #333;
        }
        h2 {
            text-align: center;
            color: #1d4ed8;
        }
        .program {
            background: #fff;
            border-radius: 10px;
            margin: 30px auto;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 700px;
        }
        .program h3 {
            color: #2563eb;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        ul {
            list-style-type: none;
            padding-left: 0;
        }
        li {
            padding: 8px 12px;
            margin-bottom: 6px;
            background: #f9fafb;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .no-tasks {
            font-style: italic;
            color: #888;
        }
    </style>
</head>
<body>

<h2>Your Wellness Programs</h2>

<?php
while ($program = $result->fetch_assoc()) {
    echo "<div class='program'>";
    echo "<h3>" . htmlspecialchars($program['title']) . " (" . ucfirst($program['status']) . ")</h3>";

    $task_sql = "SELECT * FROM program_tasks WHERE program_id = ?";
    $task_stmt = $conn->prepare($task_sql);
    $task_stmt->bind_param("i", $program['id']);
    $task_stmt->execute();
    $tasks = $task_stmt->get_result();

    if ($tasks->num_rows > 0) {
        echo "<ul>";
        while ($task = $tasks->fetch_assoc()) {
            $checked = $task['is_completed'] ? "✅" : "⬜";
            echo "<li>$checked " . htmlspecialchars($task['task_description']) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p class='no-tasks'>No tasks added yet.</p>";
    }
    echo "</div>";
    $task_stmt->close();
}

$stmt->close();
$conn->close();
?>


</body>
</html>
