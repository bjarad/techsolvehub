<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

// التحقق من الجلسة
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit;
}

// التحقق من الحقول
if (!isset($_POST['message'], $_POST['chat_id'], $_POST['receiver_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing required field']);
    exit;
}

$message = trim($_POST['message']);
$chat_id = intval($_POST['chat_id']);
$receiver_id = intval($_POST['receiver_id']);
$sender_id = $_SESSION['user_id'];

if ($message === '') {
    echo json_encode(['status' => 'error', 'message' => 'Message is empty']);
    exit;
}

// إدخال الرسالة في قاعدة البيانات
$stmt = $conn->prepare("INSERT INTO messages (chat_id, sender_id, receiver_id, message_content) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiis", $chat_id, $sender_id, $receiver_id, $message);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt->error]);
}
?>
