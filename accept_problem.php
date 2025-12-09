<?php
include 'db.php';
session_start();
$expertId = $_SESSION['expert_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $notificationId = $_POST['notification_id'];
    // جلب problem_id و user_id
    $query = "SELECT problem_id, user_problems.user_id 
              FROM notifications 
              JOIN user_problems ON notifications.problem_id = user_problems.id 
              WHERE notifications.id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $notificationId);
    $stmt->execute();
    $stmt->bind_result($problemId, $userId);
    $stmt->fetch();
    $stmt->close();
    // تحديث حالة المشكلة إلى accepted
    $update = $conn->prepare("UPDATE user_problems SET status = 'accepted' WHERE id = ?");
    $update->bind_param("i", $problemId);
    $update->execute();
    $update->close();
    // إرسال إشعار للمستخدم
    $message = "Your problem has been accepted and is currently being handled by the expert.";
    $insert = $conn->prepare("INSERT INTO user_notifications (user_id, message, is_read, created_at, problem_id) VALUES (?, ?, 0, NOW(), ?)");
    $insert->bind_param("isi", $userId, $message, $problemId);
    $insert->execute();
    $insert->close();
    // ✅ التأكد من وجود المحادثة أو إنشاؤها
    $chat_check = $conn->prepare("SELECT id FROM chats WHERE user_id = ? AND expert_id = ?");
    $chat_check->bind_param("ii", $userId, $expertId);
    $chat_check->execute();
    $chat_check->bind_result($chatId);
    if ($chat_check->fetch()) {
        // موجود مسبقاً
        $chat_check->close();
    } else {
        $chat_check->close();
        $create_chat = $conn->prepare("INSERT INTO chats (user_id, expert_id, created_at) VALUES (?, ?, NOW())");
        $create_chat->bind_param("ii", $userId, $expertId);
        $create_chat->execute();
        $chatId = $create_chat->insert_id;
        $create_chat->close();
    }
    // ✅ إرجاع chat_id أيضاً في JSON
    echo json_encode([
        'success' => true,
        'problem_id' => $problemId,
        'user_id' => $userId,
        'chat_id' => $chatId
    ]);
}
?>
