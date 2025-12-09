<?php
// user_update_profile.php

session_start();
require_once 'db.php'; // الاتصال بقاعدة البيانات

// التأكد من أن المستخدم مسجل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: user.html");
    exit;
}

$user_id = $_SESSION['user_id'];

// الحصول على البريد الإلكتروني الجديد من النموذج
$email = $_POST['user_email'];

// تحديث البريد الإلكتروني في قاعدة البيانات
$sql = "UPDATE users SET email = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $email, $user_id);
$stmt->execute();
$stmt->close();

// إذا كانت كلمة المرور قد تم تغييرها
if (!empty($_POST['old_password']) && !empty($_POST['new_password']) && !empty($_POST['confirm_password'])) {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // جلب كلمة المرور الحالية من قاعدة البيانات
    $result = $conn->query("SELECT password FROM users WHERE id = '$user_id'");
    $user = $result->fetch_assoc();

    // التحقق من كلمة المرور القديمة
    if (password_verify($old_password, $user['password'])) {
        if ($new_password === $confirm_password) {
            // تشفير كلمة المرور الجديدة
            $new_password_hashed = password_hash($new_password, PASSWORD_DEFAULT);

            // تحديث كلمة المرور في قاعدة البيانات
            $updatePassword = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $updatePassword->bind_param("si", $new_password_hashed, $user_id);
            $updatePassword->execute();
            $updatePassword->close();
        } else {
            $_SESSION["user_update_error"] ="New password and confirm password do not match.";

        }
    } else {
       $_SESSION["user_update_error"] = "Old password is incorrect.";
       
    }
}

// العودة إلى صفحة البروفايل بعد التحديث
header("Location: user_profile.php");
exit;
?>
