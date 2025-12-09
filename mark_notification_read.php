<?php
session_start();
require_once 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['expert_id'])) {
    echo json_encode(['error' => 'Expert not logged in.']);
    exit;
}

if (isset($_POST['notification_id'])) {
    $notification_id = intval($_POST['notification_id']);
    $expert_id = $_SESSION['expert_id'];

    $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND expert_id = ?");
    $stmt->bind_param("ii", $notification_id, $expert_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Failed to update notification status.']);
    }

    $stmt->close();
} else {
    echo json_encode(['error' => 'Notification ID is required.']);
}

$conn->close();
?>
