<?php
session_start();
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // استلام البيانات
    $chat_id = $_POST['chat_id'] ?? null;
    $message = trim($_POST['message'] ?? '');
    $receiver_id = $_POST['receiver_id'] ?? null;
    $sender_type = $_POST['sender_type'] ?? null;
    $sender_id = null;

    // التحقق من المدخلات
    if (!$chat_id || !$message || !$receiver_id || !$sender_type) {
        echo json_encode(['success' => false, 'error' => 'Missing required fields.']);
        exit;
    }

    // تحديد من هو المرسل: خبير أو مستخدم
    if ($sender_type == 'user' && isset($_SESSION['user_id'])) {
        $sender_id = $_SESSION['user_id'];
    } elseif ($sender_type == 'expert' && isset($_SESSION['expert_id'])) {
        $sender_id = $_SESSION['expert_id'];
    } else {
        echo json_encode(['success' => false, 'error' => 'User or expert not authenticated.']);
        exit;
    }
    // إدخال الرسالة في قاعدة البيانات
    $stmt = $conn->prepare("INSERT INTO messages (chat_id, sender_id, receiver_id, sender_type, message_content) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiss", $chat_id, $sender_id, $receiver_id, $sender_type, $message);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to send message.']);
    }
}
?>
