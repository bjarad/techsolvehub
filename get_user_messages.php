<?php
include 'db.php';

// التحقق من وجود chat_id وصحته
if (!isset($_GET['chat_id']) || !is_numeric($_GET['chat_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid chat_id']);
    exit();
}

$chat_id = (int) $_GET['chat_id']; // نحوله لرقم صحيح لحمايته

// استعلام جلب الرسائل
$query = "SELECT * FROM messages WHERE chat_id = ? ORDER BY created_at ASC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $chat_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}

// إرسال النوع JSON
header('Content-Type: application/json');
echo json_encode($messages);
?>
