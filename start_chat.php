<?php
session_start();
require 'db.php'; // ملف الاتصال بقاعدة البيانات

if (!isset($_SESSION['expert_id']) || !isset($_GET['user_id']) || !isset($_GET['problem_id'])) {
    die("Access Denied");
}

$expert_id = $_SESSION['expert_id'];
$user_id = $_GET['user_id'];
$problem_id = $_GET['problem_id'];

// تحقق إذا كانت المحادثة موجودة مسبقًا
$stmt = $conn->prepare("SELECT id FROM chats WHERE user_id = ? AND expert_id = ? AND problem_id = ?");
$stmt->bind_param("iii", $user_id, $expert_id, $problem_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $chat = $result->fetch_assoc();
    $chat_id = $chat['id'];
} else {
    // إنشاء محادثة جديدة
    $stmt = $conn->prepare("INSERT INTO chats (user_id, expert_id, problem_id) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $user_id, $expert_id, $problem_id);
    $stmt->execute();
    $chat_id = $stmt->insert_id;
}

// تحويل الخبير إلى صفحة المحادثة
header("Location: expert_chat.php?chat_id=$chat_id");
exit;
