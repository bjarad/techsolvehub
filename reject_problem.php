<?php
include 'db.php';
session_start();
$expertId = $_SESSION['expert_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $notificationId = $_POST['notification_id'];
    // جلب problem_id و user_id من قاعدة البيانات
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
    // تحديث حالة المشكلة إلى rejected
    $update = $conn->prepare("UPDATE user_problems SET status = 'rejected' WHERE id = ?");
    $update->bind_param("i", $problemId);
    $update->execute();
    $update->close();
    // إرسال إشعار للمستخدم
    $message = "Sorry, your problem has been rejected by the expert.";
    $insert = $conn->prepare("INSERT INTO user_notifications (user_id, message, is_read, created_at, problem_id) VALUES (?, ?, 0, NOW(), ?)");
    $insert->bind_param("isi", $userId, $message, $problemId);
    $insert->execute();
    $insert->close();

    echo json_encode(['success' => true]);
}
?>
