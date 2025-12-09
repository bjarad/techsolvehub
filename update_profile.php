<?php
///expert update profile
session_start();
require_once 'db.php'; // الاتصال بقاعدة البيانات

// التأكد من أن الخبير مسجل الدخول
if (!isset($_SESSION['expert_id'])) {
    header("Location: expert.html");
    exit;
}

$expert_id = $_SESSION['expert_id'];

// الحصول على البيانات المعدلة من النموذج
$email = $_POST['expert_email'];
$phone = $_POST['expert_phone'];
$specialization = $_POST['expert_specialization'];
$experience = $_POST['expert_experience'];
$bio = $_POST['expert_bio'];

// تحديث البيانات الأساسية في قاعدة البيانات
$sql = "UPDATE experts SET email = ?, phone = ?, specialization = ?, experience = ?, bio = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssi", $email, $phone, $specialization, $experience, $bio, $expert_id);
$stmt->execute();
$stmt->close();

// إذا كانت كلمة المرور قد تم تغييرها
if (!empty($_POST['old_password']) && !empty($_POST['new_password']) && !empty($_POST['confirm_password'])) {
    // التحقق من تطابق كلمة المرور القديمة مع التي في قاعدة البيانات
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // جلب كلمة المرور الحالية من قاعدة البيانات
    $result = $conn->query("SELECT password FROM experts WHERE id = '$expert_id'");
    $expert = $result->fetch_assoc();

    // التحقق من كلمة المرور القديمة
    if (password_verify($old_password, $expert['password'])) {
        if ($new_password === $confirm_password) {
            // تشفير كلمة المرور الجديدة
            $new_password_hashed = password_hash($new_password, PASSWORD_DEFAULT);
            
            // تحديث كلمة المرور في قاعدة البيانات
            $updatePassword = $conn->prepare("UPDATE experts SET password = ? WHERE id = ?");
            $updatePassword->bind_param("si", $new_password_hashed, $expert_id);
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
header("Location: expert_profile.php");
exit;
?>
