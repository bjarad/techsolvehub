<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['chat_id'])) {
    die("Unauthorized access");
}

$user_id = $_SESSION['user_id'];
$chat_id = $_GET['chat_id'];

// استعلام جلب بيانات المحادثة والخبير
//$chat_query = $conn->query("SELECT c.*, e.full_name, e.id AS expert_id FROM chats c INNER JOIN experts e ON c.expert_id = e.id WHERE c.id = $chat_id AND c.user_id = $user_id");
$chat_query = $conn->query("SELECT c.*, e.full_name, e.photo, e.id AS expert_id FROM chats c INNER JOIN experts e ON c.expert_id = e.id WHERE c.id = $chat_id AND c.user_id = $user_id");
if ($chat_query->num_rows == 0) {
    die("This chat does not exist or you do not have access to it.");
}
$chat = $chat_query->fetch_assoc();

// استعلام جلب الرسائل
$message_query = $conn->query("SELECT * FROM messages WHERE chat_id = $chat_id ORDER BY created_at ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Chat with Expert</title>
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f4f6f7;
      margin: 0;
    }
    .chat-container {
      max-width: 900px;
      margin: 40px auto;
      background: #fff;
      border-radius: 14px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
      display: flex;
      flex-direction: column;
      height: 90vh;
      overflow: hidden;
    }

    .chat-header {
      background-color: #00796b;
      color: white;
      padding: 18px;
      font-size: 18px;
      font-weight: bold;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .video-call-btn {
      background-color: white;
      color: #00796b;
      border: 2px solid #00796b;
      padding: 8px 20px;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
    }
    .video-call-btn:hover {
      background-color: rgb(217, 233, 239);
      color: white;
    }

    .chat-body {
      flex: 1;
      padding: 20px;
      overflow-y: auto;
      background-color: #e1e8e1;
      display: flex;
      flex-direction: column;
    }

    .message {
      max-width: 60%;
      margin-bottom: 14px;
      padding: 12px 16px;
      border-radius: 18px;
      position: relative;
      font-size: 15px;
      line-height: 1.5;
      word-wrap: break-word;
    }

    .user {
      background-color: #b2dfdb;
      align-self: flex-end;
      border-top-right-radius: 0;
      text-align: right;
    }

    .expert {
      background-color: #cfd8dc;
      align-self: flex-start;
      border-top-left-radius: 0;
      text-align: left;
    }

    .sent-label {
      font-size: 11px;
      color: gray;
      margin-top: 4px;
    }

    /* ✅ شريط التقييم فوق مربع الإدخال */
    .rating-toggle {
      text-align: center;
      padding: 10px;
      background: #fafafa;
      border-top: 1px solid #ccc;
    }

    .rating-toggle button {
      background: none;
      border: none;
      color: #00796b;
      font-weight: bold;
      cursor: pointer;
      font-size: 15px;
    }

    .chat-input {
      display: flex;
      padding: 12px;
      background-color: #fff;
      border-top: 1px solid #ccc;
    }

    .chat-input textarea {
      flex: 1;
      padding: 10px;
      border-radius: 8px;
      font-size: 14px;
      resize: none;
      border: 1px solid #ccc;
    }

    .chat-input button {
      background-color: #00796b;
      color: white;
      border: none;
      padding: 0 20px;
      margin-left: 10px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
    }

    /* ✅ نافذة التقييم */
    .modal-overlay {
      display: none;
      position: fixed;
      z-index: 999;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background-color: rgba(0, 0, 0, 0.6);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .modal-content {
      background-color: #fff;
      padding: 25px;
      width: 400px;
      border-radius: 12px;
      box-shadow: 0 5px 25px rgba(0,0,0,0.3);
      text-align: center;
    }

    .stars .star {
      font-size: 30px;
      color: #ccc;
      cursor: pointer;
      transition: color 0.2s;
    }

    .stars .star.selected {
      color: #f4b400;
    }

    #comment {
      width: 100%;
      margin-top: 15px;
      border-radius: 8px;
      padding: 8px;
      border: 1px solid #ccc;
      resize: vertical;
    }

    .modal-buttons {
      margin-top: 15px;
      display: flex;
      justify-content: space-between;
    }

    .modal-buttons button {
      padding: 8px 20px;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
    }

    .modal-buttons .cancel-btn {
      background-color: #ccc;
      color: black;
    }

    .modal-buttons button:not(.cancel-btn) {
      background-color: #00796b;
      color: white;
    }
  </style>
</head>
<body>

<div class="chat-container">

  
<!-- ✅ رأس المحادثة -->
<div class="chat-header" style="display: flex; align-items: center; justify-content: space-between;">
    <div style="display: flex; align-items: center;">
        <img src="uploads/experts_photos/<?= htmlspecialchars($chat['photo'] ?? 'default.jpg') ?>" alt="Expert Photo" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 10px;">
        <span>Chat with Expert: <?= htmlspecialchars($chat['full_name']) ?></span>
    </div>
    <button class="video-call-btn" onclick="startVideoCall()">📹 Video Call</button>
</div>

  <!-- ✅ جسم المحادثة والرسائل -->
  <div class="chat-body" id="messages">
    <?php while ($msg = $message_query->fetch_assoc()): ?>
      <div class="message <?= $msg['sender_type'] === 'user' ? 'user' : 'expert' ?>">
        <?= htmlspecialchars($msg['message_content']) ?>
        <?php if ($msg['sender_type'] === 'user'): ?>
          <div class="sent-label">Sent</div>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  </div>

  <!-- ✅ شريط تقييم الخبير -->
<div class="rating-toggle">
  <button onclick="openRatingModal()">⭐ Rate Expert</button>
</div>

<!-- ✅ نافذة التقييم -->
<div id="ratingModal" class="modal-overlay" style="display: none;">
  <div class="modal-content">
    <h3>Rate your experience</h3>
    
    <!-- ⭐ شريط النجوم -->
    <div class="stars" id="stars">
      <span class="star" data-value="1">★</span>
      <span class="star" data-value="2">★</span>
      <span class="star" data-value="3">★</span>
      <span class="star" data-value="4">★</span>
      <span class="star" data-value="5">★</span>
    </div>
    
    <!-- 📝 مربع التعليقات -->
    <textarea id="comment" rows="3" placeholder="Leave a comment..."></textarea>
    
    <!-- ✅ أزرار التقديم والإلغاء -->
    <div class="modal-buttons">
      <button onclick="submitRating()">Submit</button>
      <button onclick="closeRatingModal()" class="cancel-btn">Cancel</button>
    </div>
  </div>
</div>

  <!-- ✅ إدخال الرسالة -->
  <div class="chat-input">
    <textarea id="messageInput" rows="2" placeholder="Type your message..."></textarea>
    <button onclick="sendMessage()">Send</button>
  </div>

</div>

<script>
// ✅ فتح نافذة التقييم عند الضغط على "Rate Expert"

document.addEventListener('DOMContentLoaded', function () {
  document.getElementById('rateExpertBtn').addEventListener('click', function() {
    openRatingModal(); // فتح نافذة التقييم عند الضغط على الزر
  });
});

// ✅ فتح نافذة التقييم
function openRatingModal() {
  document.getElementById('ratingModal').style.display = 'flex';
}

// ✅ إغلاق نافذة التقييم عند الضغط بالخارج
document.getElementById('ratingModal').addEventListener('click', function(event) {
  if (event.target === document.getElementById('ratingModal')) {
    closeRatingModal();
  }
});

// ✅ زر إغلاق النافذة
function closeRatingModal() {
  document.getElementById('ratingModal').style.display = 'none';
}

// ✅ اختيار النجوم
let selectedRating = 0;
document.querySelectorAll('.star').forEach(star => {
  star.addEventListener('click', function () {
    selectedRating = this.getAttribute('data-value');
    document.querySelectorAll('.star').forEach(s => s.classList.remove('selected'));
    for (let i = 0; i < selectedRating; i++) {
      document.querySelectorAll('.star')[i].classList.add('selected');
    }
  });
});

// ✅ إرسال التقييم
function submitRating() {
  if (selectedRating === 0) {
    alert("Please select a rating");
    return;
  }

  const comment = document.getElementById('comment').value;
  const chatId = <?= $chat_id ?>;
  const expertId = <?= $chat['expert_id'] ?>;

  fetch('submit_rating.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: new URLSearchParams({
      rating: selectedRating,
      comment: comment,
      chat_id: chatId,
      expert_id: expertId
    })
  })
  .then(res => res.text())
  .then(data => {
    alert("Thank you for your feedback!");
    closeRatingModal();
  })
  .catch(err => {
    alert("An error occurred while submitting your rating.");
  });
}

// ✅ إرسال رسالة
function sendMessage() {
  const message = document.getElementById('messageInput').value.trim();
  const chatId = <?= $chat_id ?>;
  const receiverId = <?= $chat['expert_id'] ?>;
  const senderType = 'user';

  if (message !== "") {
    const params = new URLSearchParams();
    params.append("message", message);
    params.append("chat_id", chatId);
    params.append("receiver_id", receiverId);
    params.append("sender_type", senderType);

    fetch("send_message.php", {
      method: "POST",
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: params.toString()
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert("Error: " + data.error);
      }
    })
    .catch(err => {
      console.error("Error:", err);
    });
  }
}

// ✅ تنبيه الفيديو الوهمي
function startVideoCall() {
  alert("Video call feature will be available soon.");
}

</script>

</body>
</html>
