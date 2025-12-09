
<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access");
}

$user_id = $_SESSION['user_id'];

// Fetch all chats with expert names
//$query = $conn->query("SELECT c.*, e.full_name FROM chats c INNER JOIN experts e ON c.expert_id = e.id WHERE c.user_id = $user_id ORDER BY c.created_at DESC");
$query = $conn->query("SELECT c.*, e.full_name, e.photo FROM chats c INNER JOIN experts e ON c.expert_id = e.id WHERE c.user_id = $user_id ORDER BY c.created_at DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Chats - TechSolveHub</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #3a3a3a;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .chat-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .chat-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #fafafa;
            border-radius: 8px;
            margin-bottom: 15px;
            padding: 15px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .chat-item:hover {
            background-color: #e9ecef;
        }

        .chat-info {
            display: flex;
            align-items: center;
            flex-grow: 1;
            margin-right: 15px;
        }

        .chat-info img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 15px;
        }

        .chat-info h4 {
            margin: 0;
            font-size: 18px;
            color: #2c3e50;
        }

        .chat-info p {
            margin: 5px 0;
            font-size: 14px;
            color: #7f8c8d;
        }

        .chat-time {
            font-size: 12px;
            color: #95a5a6;
            text-align: right;
        }

        .message-preview {
            font-size: 14px;
            color: #34495e;
        }

        .no-chats {
            text-align: center;
            color: #bdc3c7;
            font-size: 16px;
            margin-top: 50px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Your Chats</h2>

    <?php if ($query->num_rows > 0): ?>
        <ul class="chat-list">
            <?php while ($chat = $query->fetch_assoc()): ?>
                <?php
                    // Fetch the latest message of the chat
                    $chat_id = $chat['id'];
                    $msg_query = $conn->query("SELECT * FROM messages WHERE chat_id = $chat_id ORDER BY created_at DESC LIMIT 1");
                    $last_message = $msg_query->fetch_assoc();
                ?>
                <li class="chat-item" onclick="window.location.href='user_chat.php?chat_id=<?= $chat_id ?>'">
                    <div class="chat-info">
                        <!-- عرض صورة الخبير -->
                        <?php if ($chat['photo']): ?>
                            <img src="uploads/experts_photos/<?= htmlspecialchars($chat['photo']) ?>" alt="Expert Photo">
                        <?php else: ?>
                            <img src="uploads/experts_photos/default.jpg" alt="Expert Photo">
                        <?php endif; ?>
                        
                        <div>
                            <h4>Chat with Expert: <?= htmlspecialchars($chat['full_name']) ?></h4>
                            <p class="message-preview"><?= htmlspecialchars($last_message['message_content']) ?></p>
                        </div>
                    </div>
                    <div class="chat-time">
                        <p><?= date('d M Y, H:i', strtotime($last_message['created_at'])) ?></p>
                    </div>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p class="no-chats">You currently have no chats.</p>
    <?php endif; ?>
</div>

</body>
</html>
