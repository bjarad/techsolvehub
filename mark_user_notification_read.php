<?php

session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $notifId = intval($_POST['id']);

    // تأكد أن جلسة المستخدم موجودة
    if (!isset($_SESSION['user_id'])) {
        echo "unauthorized";
        exit;
    }

    $userId = $_SESSION['user_id'];

    // تحديث الإشعار ليصبح مقروءاً
    $stmt = $conn->prepare("UPDATE user_notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $notifId, $userId);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "success";
    } else {
        echo "fail";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "invalid";
}
?>
