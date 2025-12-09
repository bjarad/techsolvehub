<?php
require_once 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
if (!$user) {
    header("Location: error.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>User Profile</title>
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(to right, #e0f7fa, #f1f8e9);
      margin: 0;
    }

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 16px 24px;
      background: #fff;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .left-section {
      display: flex;
      align-items: center;
      gap: 12px;
      cursor: pointer;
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

   
    .profile-pic {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #2196f3;
    }

    .user-name {
      font-weight: 600;
    }

    .side-panel {
      position: fixed;
      left: -350px;
      top: 0;
      width: 300px;
      height: 100%;
      background: #fafafa;
      padding: 24px;
      box-shadow: 2px 0 12px #ccc;
      transition: left 0.3s ease-in-out;
    }

    .side-panel.open {
      left: 0;
    }

    .side-panel h3 {
      color:#e76f00;
    }

    .side-panel input {
      width: 100%;
      padding: 8px;
      margin: 6px 0 16px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .side-panel button {
      background:#ff7e00;
      color: #fff;
      padding: 10px 16px;
      border: none;
      border-radius: 6px;
      width: 100%;
      cursor: pointer;
    }

    .side-panel button:hover {
      background: #e76f00;
      transform: scale(1.02);
    }

    /* style notification*/
.notification-dropdown {
  position: absolute;
  right: 20px;
  top: 64px;
  width: 280px;
  background: #fff;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* إصلاح الأخطاء في box-shadow */
  border-radius: 8px;
  border: 1px solid #ddd;
  display: none;
  z-index: 999;
  max-height: 400px;
  overflow-y: auto;
  padding: 10px 0;
}

.notification-dropdown ul {
  list-style: none;
  margin: 0;
  padding: 0;
}

.notification-dropdown li {
  padding: 12px 15px; /* زيادة التباعد لتكون أكثر وضوحًا */
  border-bottom: 1px solid #eee;
  font-size: 14px;
  cursor: pointer;
  transition: background-color 0.3s ease; /* إضافة تأثير للتغيير عند المرور */
}

.notification-dropdown li:hover {
  background-color: #f9f9f9; /* تغيير الخلفية عند المرور */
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
  display: none; /* إخفاء بشكل افتراضي */
  z-index: 1000;
}

.notification-badge.show {
  display: inline-block; /* إظهار عند الحاجة */
}

.notification {
  padding: 10px;
  border-radius: 5px;
}

.notification.unread {
  font-weight: bold; /* تمييز الإشعارات غير المقروءة */
}

.notification.read {
  color: #888; /* لون أفتح للإشعارات المقروءة */
}

    

    .problem-section {
      max-width: 700px;
      margin: 40px auto;
      padding: 24px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(190, 174, 174, 0.08);
    }

    .problem-section h2 {
      margin-bottom: 16px;
      color:#00796B;
      font-size: 24px;
    }

    .problem-section textarea {
      width: 100%;
      height: 120px;
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      resize: none;
      font-size: 16px;
      margin-bottom: 16px;
    }

    .problem-section button {
      padding: 12px 24px;
      background-color: #00796B;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
    }

    .problem-section button:hover {
      background:rgb(6, 133, 118);
      transform: scale(1.03);
    }
    /*--------------------style for experts----------------------------*/

    #experts-list {
  padding: 15px;
}

.expert-card {
  background-color: #f9f9f9;
  border: 1px solid #ddd;
  border-left: 5px solid #4a90e2;
  border-radius: 10px;
  padding: 15px 20px;
  margin-bottom: 15px;
  transition: 0.3s ease;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
}

.expert-card:hover {
  background-color: #f0f8ff;
  transform: translateY(-3px);
}

.expert-name {
  font-size: 18px;
  font-weight: bold;
  color: #333;
}

.expert-specialization {
  font-size: 14px;
  color: #666;
  margin-top: 5px;
  margin-bottom: 10px;
}

.send-btn {
  background-color: #4a90e2;
  color: white;
  border: none;
  padding: 8px 14px;
  border-radius: 5px;
  cursor: pointer;
  font-size: 14px;
}

.send-btn:hover {
  background-color: #357ab8;
}
.stars {
  display: flex;
  gap: 2px;
  margin-top: 5px;
}

.star {
  font-size: 20px;
}

.yellow-star {
  color: #ffcc00;
}

.gray-star {
  color: #d3d3d3;
}
  </style>
</head>
<body>

<div class="topbar">
  <div class="left-section" onclick="togglePanel()">
    <form id="uploadForm" action="user_upload_photo.php" method="POST" enctype="multipart/form-data" style="display:inline;">
      <label for="photoInput">
        <img src="uploads/user_photos/<?php echo $user['photo']; ?>" class="profile-pic" />
      </label>
      <input type="file" name="photo" id="photoInput" accept="image/*" style="display:none;" onchange="document.getElementById('uploadForm').submit();">
      <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">
    </form>
    <div class="user-name"><?php echo $user['username']; ?></div>
  </div>
    <?php
// افترض أن المستخدم لديه أكثر من محادثة
$user_id = $_SESSION['user_id'];
$query = $conn->query("SELECT * FROM chats WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 1");
$chat = $query->fetch_assoc();
$chat_id = $chat['id'];
?>
<div class="right-section">
<button class="icon-btn" onclick="window.location.href='user_chats_list.php'">
  <img src="https://cdn-icons-png.flaticon.com/128/589/589708.png" alt="Chats">
</button>
    <button class="icon-btn" onclick="toggleNotifications()">
      <img src="https://cdn-icons-png.flaticon.com/128/2645/2645897.png" alt="Notifications">
      <span class="notification-badge" id="notif-count">0</span>
    </button>
    <div id="notification-dropdown" class="notification-dropdown">
      <ul id="notif-list">
        </ul>
    </div>
    <button class="icon-btn" onclick="window.location.href='logout.php'">
      <img src="https://cdn-icons-png.flaticon.com/128/11019/11019316.png" alt="Logout">
    </button>
  </div>
</div>

<div id="panel" class="side-panel">
  <h3>Edit Profile</h3>
  <form method="POST" action="user_update_profile.php">
    <label>Email</label>
    <input type="email" name="email" value="<?php echo $user['email']; ?>" required />

    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="••••••••" readonly onclick="askPasswordChange()" style="cursor: pointer;" />

    <div id="password-change-fields" style="display: none;">
      <label for="old-password">Current Password</label>
      <input type="password" name="old_password" id="old-password" placeholder="Enter current password" />
      <label for="new-password">New Password</label>
      <input type="password" name="new_password" id="new-password" placeholder="Enter new password" />
      <label for="confirm-password">Confirm New Password</label>
      <input type="password" name="confirm_password" id="confirm-password" placeholder="Confirm new password" />
    </div>

    <?php if (isset($_SESSION['user_update_error'])): ?>
      <div style="color: red; margin-top: 10px;"><?php echo $_SESSION['user_update_error']; unset($_SESSION['user_update_error']); ?></div>
    <?php endif; ?>

    <button type="submit">Save Changes</button>
  </form>
</div>
<!-------------------added for fonding experts---->
<form id="problem-form" method="POST">
  <div class="problem-section">
    <h2>Describe Your Problem</h2>
    <textarea name="problem_description" id="problem-description" placeholder="Explain what issue you're facing..." required></textarea>
    
    <!-- زر التحليل باستخدام GPT -->
    <button type="button" id="analyze-button">Find Expert</button>
    
    <!-- هنا يتم عرض النتيجة -->
    <div id="analysis-result" class="mt-3"></div>
    
    <!-- بعد اختيار الخبير، يتم عرض القائمة هنا -->
    <div id="experts-list" style="display:none; margin-top: 30px;">
      <h3>Available Experts</h3>
      <ul id="experts"></ul>
    </div>
  </div>
</form>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

function togglePanel() {
  document.getElementById("panel").classList.toggle("open");
}

function toggleNotifications() {
  const dropdown = document.getElementById('notification-dropdown');
  dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
}

function askPasswordChange() {
  const confirmed = confirm("Do you want to change your password?");
  if (confirmed) {
    document.getElementById("password-change-fields").style.display = "block";
  }
}

window.addEventListener('click', function (e) {
  const panel = document.getElementById('panel');
  const dropdown = document.getElementById('notification-dropdown');

  if (!panel.contains(e.target) && !e.target.closest('.left-section')) {
    panel.classList.remove('open');
  }

  if (!dropdown.contains(e.target) && !e.target.closest('[onclick*="toggleNotifications"]')) {
    dropdown.style.display = 'none';
  }
});

// هذا الكود يرسل وصف المشكلة إلى PHP ويحصل على التخصص المناسب:

document.getElementById("analyze-button").addEventListener("click", function () {
  const description = document.getElementById("problem-description").value.trim();

  // تحقق إذا كان المستخدم كتب وصف المشكلة
  if (description === "") {
    document.getElementById("analysis-result").innerHTML = "<p style='color:red;'>Please describe your problem first.</p>";
    return;
  }

  // إرسال المشكلة إلى السيرفر لتحليل التخصص وإرجاع قائمة الخبراء
  fetch("analyze_problem.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: "problem_description=" + encodeURIComponent(description),
  })
    .then((res) => res.json())
    .then((data) => {
      
      if (data.specialization) {
  document.getElementById("analysis-result").innerHTML = `
    <div style="background: #e0f7fa; padding: 15px 20px; border-radius: 12px; border-left: 6px solid #00796b; display: flex; align-items: center; gap: 10px; margin-top: 20px;">
      <img src="https://cdn-icons-png.flaticon.com/512/103/103085.png" width="28" height="28" alt="icon" />
      <div>
        <strong style="color: #00796b;">Detected Specialization:</strong> ${data.specialization}
      </div>
    </div>
  `;
} else {
  document.getElementById("analysis-result").innerHTML = `
    <div style="background: #ffebee; padding: 15px 20px; border-radius: 12px; border-left: 6px solid #d32f2f; color: #c62828; margin-top: 20px;">
      <strong>No matching specialization found.</strong> Please try to rephrase your problem.
    </div>
  `;
  return;
}
      // عرض الخبراء إن وجدوا
      displayExperts(data.experts, data.specialization);
    })
    .catch((error) => {
      console.error("Error:", error);
      document.getElementById("analysis-result").innerHTML = "<p style='color:red;'>Something went wrong. Try again later.</p>";
    });
});

// دالة للحصول على التقييم على شكل نجوم
function getStarRating(rating) {
  let stars = '';
  
  // إضافة النجوم الصفراء بناءً على التقييم
  for (let i = 0; i < Math.floor(rating); i++) {
    stars += '<span class="star yellow-star">&#9733;</span>';
  }

  // إضافة النجوم الرمادية لبقية النجوم
  for (let i = Math.floor(rating); i < 5; i++) {
    stars += '<span class="star gray-star">&#9733;</span>';
  }

  return stars;
}

// دالة لعرض الخبراء مع النجوم
function displayExperts(experts, specialization) {
  const list = document.getElementById("experts");
  list.innerHTML = ""; // تفريغ القائمة القديمة

  if (experts.length === 0) {
    list.innerHTML = "<p>No experts available in this specialization.</p>";
    document.getElementById("experts-list").style.display = "block";
    return;
  }

  // لكل خبير، نضيف بطاقة (card) فيها اسمه وتخصصه وزر الإرسال
  experts.forEach((expert) => {
    const li = document.createElement("li");

    // إضافة النجوم بناءً على تقييم الخبير
    const starRating = getStarRating(expert.rating); // الحصول على التقييم من الخبير

    li.innerHTML = `
      <div class="expert-card">
        <div class="expert-name">${expert.full_name}</div>
        <div class="expert-specialization">Specialization: ${expert.specialization}</div>
        
        <!-- عرض النجوم -->
        <div class="stars">
          ${starRating}
        </div>
        
        <button class="send-btn" onclick="sendProblemToExpert(${expert.id})">Send Problem</button>
      </div>
    `;
    list.appendChild(li);
  });

  // عرض قسم الخبراء بعد التحليل
  document.getElementById("experts-list").style.display = "block";
}
// دالة إرسال المشكلة للخبير المحدد
function sendProblemToExpert(expertId) {
  const description = document.getElementById("problem-description").value.trim();

  fetch("send_problem_to_expert.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body:
      "expert_id=" + encodeURIComponent(expertId) +
      "&problem=" + encodeURIComponent(description),
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.message) {
        alert(data.message);
      } else if (data.error) {
        alert("Error: " + data.error);
      }
    })
    .catch((error) => {
      console.error("Error:", error);
      alert("Something went wrong while sending the problem.");
    });
}
// جلب الإشعارات عند تحميل الصفحة
document.addEventListener("DOMContentLoaded", function () {
  fetchNotifications();
});
function fetchNotifications() {
  fetch("get_user_notification.php")
    .then(res => res.json())
    .then(data => {
      const notifList = document.getElementById("notif-list");
      const notifCount = document.getElementById("notif-count");
      notifList.innerHTML = "";

      let unreadCount = 0;

      if (data.length === 0) {
        notifList.innerHTML = "<li style='padding:10px;'>لا توجد إشعارات.</li>";
        notifCount.style.display = "none";
        return;
      }

      data.forEach(notif => {
  const li = document.createElement("li");
  li.style.padding = "10px";
  li.style.borderBottom = "1px solid #ddd";
  li.style.backgroundColor = notif.is_read == 0 ? "#e9f5ff" : "#fff";
  li.setAttribute("data-id", notif.id); // مهم!

  li.innerHTML = `
    <div>
      <p style="margin:0;">${notif.message}</p>
      <small style="color:gray;">${new Date(notif.created_at).toLocaleString()}</small>
    </div>
  `;
  // عند النقر على الإشعار
  li.addEventListener("click", function () {
    markAsRead(notif.id, li);
  });

  notifList.appendChild(li);

  if (notif.is_read == 0) unreadCount++;
});
      // تحديث العداد
      if (unreadCount > 0) {
        notifCount.innerText = unreadCount;
        notifCount.style.display = "inline-block";
      } else {
        notifCount.style.display = "none";
      }
    })
    .catch(err => {
      console.error("Error fetching notifications", err);
    });
}
//is the notification read or not
function markAsRead(notifId, element) {
  fetch("mark_user_notification_read.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: "id=" + notifId,
  })
    .then((res) => res.text())
    .then((result) => {
      if (result === "success") {
        // غيّر اللون
        element.style.backgroundColor = "#fff";

        // تحديث العداد
        const countSpan = document.getElementById("notif-count");
        let current = parseInt(countSpan.innerText);
        if (!isNaN(current) && current > 0) {
          const newCount = current - 1;
          if (newCount === 0) {
            countSpan.style.display = "none";
          } else {
            countSpan.innerText = newCount;
          }
        }
      }
    })
    .catch((err) => console.error("Error marking as read", err));
}
</script>
</body>
</html>


