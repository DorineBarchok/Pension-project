<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit;
}

require_once "../config/db.php";

if (!isset($_GET['id'])) {
    header("Location: payment.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("UPDATE payments SET status='Paid' WHERE id=?");
if ($stmt) {
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: Payment.php");
exit;

