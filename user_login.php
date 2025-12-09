<?php
session_start();
require 'db.php'; // الاتصال بقاعدة البيانات
ob_start();
file_put_contents("test_log.txt", "Login script accessed.\n", FILE_APPEND);

error_reporting(E_ALL);
ini_set('display_errors', 1);
// التحقق من أن الطلب قادم عن طريق POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    // جلب بيانات الإدخال من النموذج
    $email = trim($_POST['login-email']);
    $password = trim($_POST['login-password']);

    // تنظيف الإدخالات
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    echo "❌ Invalid email format.<br>";
    // التحقق من صحة البريد
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        
        exit();
    }

    // التحقق مما إذا كان المستخدم موجود في قاعدة البيانات
    $stmt = $conn->prepare("SELECT id, email, username, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // إذا وُجد المستخدم
    if ($result->num_rows === 1) {
        
        $user = $result->fetch_assoc();

        // التحقق من تطابق كلمة المرور
        if (password_verify($password, $user['password'])) {
            // تخزين معلومات المستخدم في الجلسة
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_username'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];

            // التوجيه إلى صفحة البروفايل
            echo "✅ Successfully logged in!";
           
            


            exit();
        } else {
            echo "❌ Incorrect password.";
        }
    } else {
        echo "❌ No account found with this email.";
    }

    $stmt->close();
}
?>
