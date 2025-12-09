
<?php
// الاتصال بقاعدة البيانات
require_once 'db.php'; // استدعاء ملف الاتصال بقاعدة البيانات

// التحقق من أن الجلسة تحتوي على خبير مسجل
session_start();
if (!isset($_SESSION['expert_id'])) {
    // إذا لم يكن الخبير مسجلاً، إعادة التوجيه إلى صفحة تسجيل الدخول
    header("Location: login.php");
    exit();
}

// استرجاع بيانات الخبير من قاعدة البيانات
$expert_id = $_SESSION['expert_id']; // الحصول على id الخبير من الجلسة
$query = "SELECT * FROM experts WHERE id = ?"; // استعلام لجلب بيانات الخبير
$stmt = $conn->prepare($query); // التحضير للاستعلام
$stmt->bind_param("i", $expert_id); // ربط المتغير مع الاستعلام
$stmt->execute(); // تنفيذ الاستعلام
$result = $stmt->get_result(); // الحصول على النتيجة
$expert = $result->fetch_assoc(); // تحويل النتيجة إلى مصفوفة

if (!$expert) {
    // إذا لم يتم العثور على الخبير، إعادة التوجيه إلى صفحة الخطأ
    header("Location: error.php");
    exit();
}

// حساب المتوسط
$ratingQuery = "SELECT AVG(rating) as average_rating FROM ratings WHERE expert_id = $expert_id";
$result = mysqli_query($conn, $ratingQuery);

$averageRating = 0;
if ($row = mysqli_fetch_assoc($result)) {
    $averageRating = round($row['average_rating'], 1); // مثلا 4.2
}

// ✅ جلب التعليقات الخاصة بالخبير
$comments = [];
$commentQuery = "
    SELECT ratings.comment, users.username
    FROM ratings 
    JOIN users ON ratings.user_id = users.id 
    WHERE ratings.expert_id = $expert_id
    AND ratings.comment IS NOT NULL
    AND ratings.comment != ''
    ORDER BY ratings.created_at DESC
    LIMIT 10
";
$commentResult = mysqli_query($conn, $commentQuery);

if ($commentResult && mysqli_num_rows($commentResult) > 0) {
    while ($row = mysqli_fetch_assoc($commentResult)) {
        $comments[] = $row;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Expert Profile</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    /* Base Reset */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Inter', sans-serif;
    }

    body {
      background:linear-gradient(to right, #e0f7fa, #f1f8e9);;
      
      color: #333;
    }

     /* Top navbar */
     .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #ffffff;
      padding: 16px 24px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .left-section {
      display: flex;
      align-items: center;
      gap: 12px;
      cursor: pointer;
    }

    .profile-pic {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #ff7e00;
    }

    .expert-name {
      font-weight: 600;
      font-size: 16px;
      color: #333;
    }

    .expert-rating {
      font-size: 14px;
      color: #666;
      margin-top: 4px;
    }

    .right-section {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .icon-btn {
      position: relative;
      background: none;
      border: none;
      cursor: pointer;
      transition: transform 0.2s;
    }

    .icon-btn:hover {
      transform: scale(1.1);
    }

    .icon-btn img {
      width: 24px;
      height: 24px;
    }

    .notification-badge {
      position: absolute;
      top: -6px;
      right: -6px;
      background: red;
      color: white;
      font-size: 12px;
      padding: 2px 6px;
      border-radius: 50%;
    }
    /* Welcome Section*/
    .welcome-section{
      text-align: center;
      margin: 50px auto 30px;
    }
    .welcome-section h1{
      font-size: 28px;
      color: #333;
    }
/*user comments section*/
.user-comments{
  background: #ffffff;
  padding: 24px;
  text-align: center;
  width:100%;
  max-width: 600px;
  margin:0 auto;
  border-radius:12px ;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.user-comments h2 {
  font-size: 20px;
  color:#444;
  margin-bottom: 16px;

}
.comments-marquee {
      height: 60px;
      overflow: hidden;
      position: relative;
    }

    .comments-marquee .comment {
      font-size: 16px;
      color: #666;
      animation: scrollUp 12s linear infinite;
      padding: 8px 0;
    }

    @keyframes scrollUp {
      0%   { transform: translateY(100%); }
      20%  { transform: translateY(0%); }
      40%  { transform: translateY(-100%); }
      60%  { transform: translateY(-200%); }
      80%  { transform: translateY(-300%); }
      100% { transform: translateY(-400%); }
    }

    /* Side panel for editing expert profile */
    .side-panel {
      position: fixed;
      top: 0;
      left: -320px;
      width: 300px;
      height: 100%;
      background: rgb(249, 249, 249);
      box-shadow: 2px 0 12px #333;
      transition: left 0.3s ease-in-out;
      padding: 24px;
      z-index: 1000;
      max-height:100vh;
      overflow-y: auto;
    }

    .side-panel.open {
      left: 0;
    }

    .side-panel h3 {
      margin-bottom: 16px;
      color: orange;
    }

    .side-panel label {
      font-size: 14px;
      color: #555;
    }

    .side-panel input,
    .side-panel textarea {
      width: 100%;
      padding: 8px 10px;
      margin: 6px 0 16px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .side-panel textarea {
      resize: none;
      height: 80px;
    }

    .side-panel button {
      background: #ff7e00;
      color: white;
      padding: 10px 16px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      width: 100%;
      transition: background 0.3s, transform 0.2s;
    }

    .side-panel button:hover {
      background: #e76f00;
      transform: scale(1.02);
    }

    /* Notification Dropdown Styling */
    .notification-dropdown {
      position: absolute;
      right: 24px;
      top: 64px;
      width: 280px;
      background: #ffff;
      box-shadow: 0 4px 16px #333;
      border-radius: 8px;
      display: none;
      z-index: 100;
    }

    .notification-dropdown ul {
      list-style: none;
      padding: 12px;
      max-height: 300px;
      overflow-y: auto;
    }

    .notification-dropdown li {
      padding: 10px;
      border-bottom: 1px solid #eee;
      font-size: 14px;
      word-wrap: break-word;
      
  border-radius: 6px;
  transition: background-color 0.3s ease;
  margin-bottom: 4px;

    }

    .notification-dropdown li:last-child {
      border-bottom: none;
    }
    .notification-dropdown.show{
      display: block;
    }
    /* الإشعار المقروء */
.notification.read {
    background-color: #f4f4f4;
    color: #888;
}

/* الإشعار غير المقروء */
.notification.unread {
    background-color: #f0f8ff;
    font-weight: bold;
    border-left: 4px solid rgb(149, 165, 173);
}
/* تنسيق النافذة المنبثقة */
.modal {
  display: none; /* إخفاء النافذة عند البداية */
  position: fixed;
  z-index: 1;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  overflow: auto;
  padding-top: 60px;
}
#problem-box {
  background-color: #f9f9f9;
  border-left: 5px solid #007bff;
  padding: 15px;
  border-radius: 8px;
  font-size: 16px;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  line-height: 1.6;
  color: #333;
  white-space: pre-wrap; /* لدعم التنسيقات والفقرات */
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.modal-content {
  background-color: #fff;
  margin: 5% auto;
  padding: 20px;
  border-radius: 10px;
  width: 80%;
  max-width: 600px;
}

.buttons {
  margin-top: 20px;
  text-align: center;
}

.buttons button {
  padding: 10px 20px;
  margin: 0 10px;
  cursor: pointer;
  border: none;
  border-radius: 5px;
}

#accept-btn {
  background-color: #4CAF50;
  color: white;
}

#reject-btn {
  background-color: #f44336;
  color: white;
}


  </style>
</head>
<body>

  <!-- Top Navigation Bar -->
  <div class="topbar">
    <div class="left-section" onclick="toggleSidePanel()">
    <form id="uploadForm" action="upload_photo.php" method="POST" enctype="multipart/form-data" style="display:inline;">
  <label for="photoInput">
  
  <img src="uploads/experts_photos/<?php echo $expert['photo']; ?>" class="profile-pic" />

  
  </label>
  <input type="file" name="photo" id="photoInput" accept="image/*" style="display: none;" onchange="document.getElementById('uploadForm').submit();">
  <input type="hidden" name="expert_id" value="<?php echo $_SESSION['expert_id']; ?>">
</form>


      <div>
      <span class="expert-name"><?php echo $expert['full_name']; ?></span>
      <div class="expert-rating">⭐ <?php echo $averageRating; ?> / 5</div>
      </div>
    </div>

    <div class="right-section">
      <button class="icon-btn" onclick="window.location.href='expert_chats_list.php'">
        <img src="https://cdn-icons-png.flaticon.com/128/589/589708.png" alt="Chats">
      </button>
      <button class="icon-btn" onclick="toggleNotifications()">
        <img src="https://cdn-icons-png.flaticon.com/128/2645/2645897.png" alt="Notifications">
        <span class="notification-badge" id="notif-count">0</span>
      </button>
      <!-- قائمة الإشعارات -->
<div id="notification-dropdown" class="notification-dropdown">
  <ul id ="notification-list">
  </ul>
  

</div>

      <button class="icon-btn" onclick="window.location.href='logout.php'">
        <img src="https://cdn-icons-png.flaticon.com/128/11019/11019316.png" alt="Logout">
      </button>
    </div>
  </div>
  <div class="welcome-section">
    <h1>Welcome back, <?php echo $expert['full_name']; ?>!</h1>
  </div>

  <!-- قسم تعديل بيانات الخبير -->
  <div class="side-panel" id="profile-panel">
    <h3>Edit Profile</h3>
    <form id="edit-profile-form" method="POST" action="update_profile.php">
      <!-- حقل البريد الإلكتروني -->
      <label for="expert-email">Email</label>
      <input type="email" id="expert-email" name="expert_email" value="<?php echo $expert['email']; ?>" />

      <!-- حقل رقم الهاتف -->
      <label for="expert-phone">Phone Number</label>
      <input type="text" id="expert-phone" name="expert_phone" value="<?php echo $expert['phone']; ?>" />

      <!-- حقل التخصص -->
      <label for="expert-specialization">Specialization</label>
      <input type="text" id="expert-specialization" name="expert_specialization" value="<?php echo $expert['specialization']; ?>" />

      <!-- حقل الخبرة -->
      <label for="expert-experience">Experience</label>
      <input type="text" id="expert-experience" name="expert_experience" value="<?php echo $expert['experience']; ?>" />

      <!-- حقل النبذة الشخصية -->
      <label for="expert-bio">Bio</label>
      <textarea id="expert-bio" name="expert_bio"><?php echo $expert['bio']; ?></textarea>

      <!-- حقل كلمة المرور -->
      <label for="expert-password">Password</label>
      <input type="password" id="expert-password" name="expert_password" value="" placeholder="•••••••••" readonly onclick="askPasswordChange()" style="cursor: pointer;" />

      <div id="password-change-fields" style="display: none;">
        <label for="old-password">Current Password</label>
        <input type="password" id="old-password" name="old_password" placeholder="Enter current password" />

        <label for="new-password">New Password</label>
        <input type="password" id="new-password" name="new_password" placeholder="Enter new password" />

        <label for="confirm-password">Confirm New Password</label>
        <input type="password" id="confirm-password" name="confirm_password" placeholder="Confirm new password" />
      </div>
      <?php // this php to see if old password match password writen here, and new passwor is = confirm password
      if (isset($_SESSION['user_update_error'])): ?>
    <div style="color: red; margin-top: 10px;">
        <?php
        echo $_SESSION['user_update_error'];
        unset($_SESSION['user_update_error']); // مسح الرسالة بعد عرضها
        ?>
    </div>
<?php endif; ?>

      <button type="submit">Save Changes</button>
    </form>
  </div>
  
  <!-- قسم التعليقات من المستخدمين -->
  <!-- قسم التعليقات من المستخدمين -->
<div class="user-comments">
  <h2>User Feedback</h2>
  <div class="comments-marquee">
    <?php if (!empty($comments)): ?>
      <?php foreach ($comments as $comment): ?>
        <div class="comment">
          "<?php echo htmlspecialchars($comment['comment']); ?>" – <?php echo htmlspecialchars($comment['username']); ?>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="comment">No feedback available yet.</div>
    <?php endif; ?>
  </div>
</div>

  <!-- نافذة منبثقة لعرض تفاصيل المشكلة -->

<!-- Modal لعرض تفاصيل المشكلة -->
<div id="notification-modal" class="modal">
  <div class="modal-content">
    <h3 style="margin-bottom: 10px; color: #333;">Problem Description</h3>
    
    <div id="problem-box">
      <p id="problem-message"></p>
    </div>

    <div id="problem-time" style="margin-top: 10px; font-size: 12px; color: #888;"></div>

    <div class="buttons">
      <button id="accept-btn">Accept</button>
      <button id="reject-btn">Reject</button>
    </div>
    
    
  </div>
</div>


  <!-- JavaScript Section -->
  <script>
    

    //--------------------الإشعارات والدردشة-------------------------------------
    // Toggle the side panel visibility
function toggleSidePanel() {
  const panel = document.getElementById('profile-panel');
  panel.classList.toggle('open');
}

  // Toggle notifications dropdown
function toggleNotifications() {
  const dropdown = document.getElementById('notification-dropdown');
  const countBadge = document.getElementById('notif-count');

  // إظهار أو إخفاء القائمة
  dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';

  // إخفاء الإشارة الحمراء عند الفتح
  if (dropdown.style.display === 'block') {
    countBadge.style.display = 'none';
  }
}

// Close modal
function closeModal() {
  document.getElementById('notification-modal').style.display = 'none';
}

// Ask user if they want to change password
function askPasswordChange() {
  const confirmed = confirm("Do you want to change your password?");
  if (confirmed) {
    document.getElementById("password-change-fields").style.display = "block";
  }
}

// Close panel or dropdown on outside click
window.addEventListener('click', function (e) {
  const panel = document.getElementById('profile-panel');
  const dropdown = document.getElementById('notification-dropdown');

  if (!panel.contains(e.target) && !e.target.closest('.left-section')) {
    panel.classList.remove('open');
  }

  if (!dropdown.contains(e.target) && !e.target.closest('[onclick*="toggleNotifications"]')) {
    dropdown.style.display = 'none';
  }
});

document.addEventListener("DOMContentLoaded", function () {
  // فتح النافذة المنبثقة لعرض تفاصيل المشكلة
  function showProblemDetails(notification) {
    const modal = document.getElementById('notification-modal');
    const message = document.getElementById('problem-message');
    const time = document.getElementById('problem-time');

    // تحديث المحتوى داخل النافذة المنبثقة
    message.textContent = notification.description || notification.message;
    time.textContent = "Time: " + notification.time;

    // إظهار النافذة
    modal.style.display = 'block';

    // إضافة وظيفة الأزرار
    const acceptBtn = document.getElementById('accept-btn');
    const rejectBtn = document.getElementById('reject-btn');

    acceptBtn.onclick = function () {
      // عند قبول المشكلة
      acceptProblem(notification.id);
      modal.style.display = 'none'; // إخفاء النافذة
    };

    rejectBtn.onclick = function () {
      // عند رفض المشكلة
      rejectProblem(notification.id);
      modal.style.display = 'none'; // إخفاء النافذة
    };
  }
  
function acceptProblem(notificationId) {
  const xhr = new XMLHttpRequest();
  xhr.open('POST', 'accept_problem.php', true);
  xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

  xhr.onload = function () {
    if (xhr.status === 200) {
      const response = JSON.parse(xhr.responseText);
      if (response.success) {
        const chatId = response.chat_id; // استخدام chat_id
        window.location.href = 'expert_chat.php?chat_id=' + chatId; // الانتقال باستخدام chat_id
      } else {
        console.error('Error: ' + response.error);
      }
    } else {
      console.error('Request failed with status: ' + xhr.status);
    }
  };

  xhr.send('notification_id=' + notificationId);
}




  // وظيفة رفض المشكلة
  function rejectProblem(notificationId) {
    // إرسال طلب رفض المشكلة
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'reject_problem.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function () {
      if (xhr.status === 200) {
        const response = JSON.parse(xhr.responseText);
        if (response.success) {
          alert('Problem rejected');
         
        } else {
          console.error('Error: ' + response.error);
        }
      }
    };
    xhr.send('notification_id=' + notificationId);
  }

  // جلب الإشعارات عند تحميل الصفحة
  function fetchNotifications() {
    fetch("get_notification.php")
      .then((response) => response.json())
      .then((data) => {
        const list = document.getElementById("notification-list");
        const notifCount = document.getElementById("notif-count"); // العنصر الذي يعرض العدَّاد الأحمر
        list.innerHTML = "";
        let unreadNotifications = 0; // عداد الإشعارات غير المقروءة

        data.notifications.forEach((notif) => {
          const li = document.createElement("li");
          li.classList.add("notification");
          li.classList.add(notif.is_read == 0 ? "unread" : "read");

          // عند الضغط على الإشعار
          li.onclick = function () {
            markAsRead(notif.id);
            showProblemDetails(notif); // عرض تفاصيل المشكلة
            li.classList.remove("unread"); // تحديث الحالة إلى "مقروء"
            li.classList.add("read");
          };

          const message = document.createElement("span");
          message.textContent = notif.message;

          const timeSpan = document.createElement("span");
          timeSpan.textContent = " • " + notif.time;
          timeSpan.style.fontSize = "11px";
          timeSpan.style.color = "#888";
          timeSpan.style.marginLeft = "5px";

          li.appendChild(message);
          li.appendChild(timeSpan);
          list.appendChild(li);

          // إذا كانت الإشعار غير مقروء
          if (notif.is_read == 0) {
            unreadNotifications++;
          }
        });

        // تحديث العدَّاد الأحمر
        if (unreadNotifications > 0) {
          notifCount.textContent = unreadNotifications;
          notifCount.style.display = "inline-block"; // إظهار العدَّاد الأحمر
        } else {
          notifCount.style.display = "none"; // إخفاء العدَّاد الأحمر إذا لا توجد إشعارات غير مقروءة
        }
      })
      .catch((error) => {
        console.error("Error loading notifications:", error);
      });
  }

  fetchNotifications();
  setInterval(fetchNotifications, 30000); // تحديث كل 30 ثانية
})

// عند النقر على إشعار معين - إرسال طلب تحديث لحالته
function markAsRead(notificationId) {
  const xhr = new XMLHttpRequest();
  xhr.open('POST', 'mark_notification_read.php', true);
  xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

  xhr.onload = function () {
    if (xhr.status === 200) {
      const response = JSON.parse(xhr.responseText);
      if (response.success) {
        document.getElementById('notification-' + notificationId).classList.remove("unread");
        document.getElementById('notification-' + notificationId).classList.add("read");
        updateNotificationBadge(); // تحديث العداد بعد القراءة
      } else {
        console.error('Error: ' + response.error);
      }
    }
  };

  xhr.send('notification_id=' + notificationId);
}

function updateNotificationBadge() {
  const notifCount = document.getElementById("notif-count");
  const unreadNotifications = document.querySelectorAll(".notification.unread").length;
  notifCount.textContent = unreadNotifications;

  if (unreadNotifications > 0) {
    notifCount.style.display = "inline-block";
  } else {
    notifCount.style.display = "none"; // إخفاء العداد إذا كانت لا توجد إشعارات غير مقروءة
  }
}





  </script>
</body>
</html>

