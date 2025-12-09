<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('db.php'); // الاتصال باستخدام MySQLi

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = $_POST['rating'] ?? null;
    $comment = $_POST['comment'] ?? '';
    $chat_id = $_POST['chat_id'] ?? null;
    $expert_id = $_POST['expert_id'] ?? null;
    $user_id = $_SESSION['user_id'] ?? null;

    if (!$rating || !$chat_id || !$expert_id || !$user_id) {
        echo "Missing data!";
        exit;
    }

    // تأمين البيانات
    $rating = intval($rating);
    $chat_id = intval($chat_id);
    $expert_id = intval($expert_id);
    $user_id = intval($user_id);
    $comment = mysqli_real_escape_string($conn, $comment);

    $sql = "INSERT INTO ratings (user_id, expert_id, rating, comment, chat_id, created_at) 
            VALUES ($user_id, $expert_id, $rating, '$comment', $chat_id, NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "success";
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request!";
}
?>
