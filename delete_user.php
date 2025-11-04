<?php
session_start();
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $conn = new mysqli("localhost", "root", "", "greenlife");
    $id = intval($_GET['id']);

    // Prevent deleting own account
    if ($_SESSION['userid'] == $id) {
        header("Location: manageusers.php?error=1");
        exit();
    }

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: manageusers.php?deleted=1");
    exit();
}
?>
