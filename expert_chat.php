
<?php
session_start();
include 'db.php';
// تحقق من أن الخبير مسجل دخوله
if (!isset($_SESSION['expert_id']) || !isset($_GET['chat_id'])) {
    die("Invalid access. Expert or chat ID not set.");
}
$expert_id = $_SESSION['expert_id'];
$chat_id = $_GET['chat_id'];
// استرجاع بيانات المحادثة
$checkChatQuery = "SELECT user_id FROM chats WHERE id = ? AND expert_id = ? LIMIT 1";
$stmt = $conn->prepare($checkChatQuery);
$stmt->bind_param("ii", $chat_id, $expert_id);
$stmt->execute();
$result = $stmt->get_result();
$chatData = $result->fetch_assoc();
if (!$chatData) {
    die("This chat does not exist or you do not have access to it.");
}
$user_id = $chatData['user_id'];
// استرجاع اسم المستخدم
//$userQuery = "SELECT username, photo FROM users WHERE id = ?";
$userQuery = "SELECT username, photo FROM users WHERE id = ?";
$stmt = $conn->prepare($userQuery);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$userResult = $stmt->get_result();
$userData = $userResult->fetch_assoc();
$user_name = $userData['username'];
$user_photo = $userData['photo'];
// استرجاع الرسائل الخاصة بالمحادثة
$query = "SELECT * FROM messages WHERE chat_id = ? ORDER BY created_at ASC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $chat_id);
$stmt->execute();
$result = $stmt->get_result();
$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Expert Chat</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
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
      overflow: hidden;
      display: flex;
      flex-direction: column;
      height: 85vh;
      position: relative;
    }
    .chat-header {
      background-color: #00796b;
      color: white;
      padding: 18px;
      font-size: 18px;
      font-weight: bold;
      display: flex;
      justify-content: space-between;/* توزيع العناصر بين اليمين واليسار*/
      align-items: center;
    }
    .chat-header .video-call-btn {
    background-color: white;  /* خلفية بيضاء */
    color: #00796b;  /* نفس اللون الأساسي */
    border: 2px solid #00796b;  /* حد بلون متناسق مع خلفية الصفحة */
    padding: 8px 20px;  /* المسافات داخل الزر */
    border-radius: 8px;  /* حواف مدورة */
    font-size: 16px;
    font-weight: bold;  /* جعل النص ثقيلًا لإبرازه */
    cursor: pointer;
    transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease; /* تأثيرات التغيير اللطيفة */
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.chat-header .video-call-btn:hover {
    background-color:rgb(217, 233, 239);  /* تغيير اللون إلى الأخضر الداكن عند المرور */
    color: white;  /* تغيير اللون إلى الأبيض للنص عند المرور */
    border-color: #00796b;  /* تغيير الحد إلى نفس اللون */
}

.chat-header .video-call-btn:active {
    background-color: #004d40;  /* تغيير الخلفية عند النقر */
    border-color: #004d40;  /* تغيير اللون عند النقر */
    color: white;  /* النص يبقى أبيض عند النقر */
}
    .chat-body {
      padding: 20px;
      flex: 1;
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
  </style>
</head>
<body>
    <div class="chat-container">
    <div class="chat-header" style="display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center;">
            <img src="uploads/user_photos/<?= htmlspecialchars($user_photo) ?>" 
                 alt="User Photo" 
                 style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover; margin-right: 10px;">
            <span class="user-name">Chat with User: <?= htmlspecialchars($user_name) ?></span>
        </div>
        <button class="video-call-btn" onclick="startVideoCall()">📹</button>
    </div>
    <div class="chat-body" id="chatMessages">
      <?php foreach ($messages as $msg): ?>
        <div class="message <?= $msg['sender_id'] == $expert_id ? 'expert' : 'user' ?>" id="message-<?= $msg['message_id'] ?>">
          <?= htmlspecialchars($msg['message_content']) ?>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="chat-input">
      <textarea id="messageInput" rows="2" placeholder="Type your message..."></textarea>
      <button onclick="sendMessage()">Send</button>
    </div>
  </div>
  <script>
    // تعريف الثوابت باستخدام القيم المرسلة من PHP
    const CHAT_ID = <?= json_encode($chat_id) ?>;
    const USER_ID = <?= json_encode($user_id) ?>;
    const EXPERT_ID = <?= json_encode($expert_id) ?>;
    // دالة بدء مكالمة الفيديو
    function startVideoCall() {
        alert("Microsoft Teams integration coming soon...");
    }
    // دالة إرسال الرسالة
    function sendMessage() {
        const input = document.getElementById("messageInput");
        const msg = input.value.trim();  // أخذ الرسالة من حقل الإدخال
        if (msg === "") return;  // إذا كانت الرسالة فارغة لا يتم إرسالها
        // إضافة الرسالة إلى واجهة المستخدم قبل الإرسال (لتحديث المحادثة بشكل فوري)
        const messageElement = document.createElement('div');
        messageElement.className = "message expert";  // تمييز الرسالة بأنها من الخبير
        messageElement.textContent = msg;
        const chatBox = document.getElementById("chatMessages");
        chatBox.appendChild(messageElement);
        chatBox.scrollTop = chatBox.scrollHeight;  // التمرير للأسفل لعرض الرسالة الجديدة
        // إرسال الرسالة عبر fetch إلى `send_message.php`
        fetch("send_message.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: new URLSearchParams({
                message: msg,  // محتوى الرسالة
                chat_id: CHAT_ID,  // معرّف الدردشة
                receiver_id: USER_ID,  // معرّف المستخدم المستقبل للرسالة
                sender_type: 'expert'  // لأن الخبير هو المرسل
            })
        })
        .then(response => response.json())  // تحليل الاستجابة بتنسيق JSON
        .then(data => {
            if (data.success) {
                // إضافة كود هنا إذا أردت تحديث واجهة المستخدم بعد الإرسال
            } else {
                alert("Error sending message: " + data.error);  // عرض الخطأ في حالة فشل الإرسال
            }
        })
        .catch(err => {
            console.error('Request failed', err);  // التعامل مع الأخطاء في fetch
        });

        input.value = "";  // إعادة تعيين حقل الإدخال بعد إرسال الرسالة
    }
    // دالة لجلب الرسائل بشكل دوري
    function fetchMessages() {
        fetch("get_messages.php?chat_id=" + CHAT_ID)  // استدعاء API جلب الرسائل
            .then(res => res.json())  // تحليل الاستجابة
            .then(data => {
                const chatBox = document.getElementById("chatMessages");
                chatBox.innerHTML = "";  // تفريغ الرسائل الحالية لعرض الرسائل الجديدة
                // إضافة كل رسالة في المحادثة
                data.forEach(msg => {
                    const messageElement = document.createElement('div');
                    messageElement.className = "message " + (msg.sender_id == EXPERT_ID ? 'expert' : 'user');
                    messageElement.textContent = msg.message_content;
                    chatBox.appendChild(messageElement);
                });

                chatBox.scrollTop = chatBox.scrollHeight;  // التمرير لأسفل بعد إضافة الرسائل
            })
            .catch(err => {
                console.error("Error fetching messages:", err);  // التعامل مع الأخطاء في جلب الرسائل
            });
    }
    // استدعاء `fetchMessages` كل 2 ثانية للحصول على الرسائل الجديدة بشكل دوري
    setInterval(fetchMessages, 2000);
  </script>
</body>
</html>
