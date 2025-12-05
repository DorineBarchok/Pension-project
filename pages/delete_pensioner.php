<?php
session_start();

// Block access if not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit;
}

require_once "../config/db.php";

// Check if ID is provided
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM pensioners WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        header("Location: manage_pensioners.php?deleted=1");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("Location: manage_pensioners.php");
    exit;
}
?>
