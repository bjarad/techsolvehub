<?php
session_start();
include 'db.php';

if (!isset($_GET['chat_id'])) {
    echo 'Invalid chat_id';
    exit;
}

$chat_id = intval($_GET['chat_id']);

// Fetch messages for the selected chat
$query = "SELECT m.sender_id, m.message_content, m.sender_type, m.created_at, u.full_name 
          FROM messages m
          LEFT JOIN users u ON m.sender_id = u.id
          WHERE m.chat_id = ?
          ORDER BY m.created_at ASC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $chat_id);
$stmt->execute();
$messages = $stmt->get_result();

while ($message = $messages->fetch_assoc()):
?>
    <div class="message <?= $message['sender_type'] === 'user' ? 'user-message' : 'expert-message' ?>">
        <strong><?= $message['sender_type'] === 'user' ? 'User' : 'Expert' ?>:</strong>
        <p><?= $message['message_content'] ?></p>
        <small><?= $message['created_at'] ?></small>
    </div>
<?php endwhile; ?>


