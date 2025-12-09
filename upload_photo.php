<?php
session_start();
require_once 'db.php'; // الاتصال بقاعدة البيانات

// التأكد من أن الخبير مسجل الدخول
if (!isset($_SESSION['expert_id'])) {
    header("Location: expert.html");
    exit;
}

// التحقق من وجود الملف والطلب
if (isset($_FILES['photo'])) {
    $expert_id = $_SESSION['expert_id'];
    $photo = $_FILES['photo'];

    // السماح بأنواع معينة من الصور
    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    if (in_array($photo['type'], $allowedTypes) && $photo['size'] <= $maxSize) {
        $extension = strtolower(pathinfo($photo['name'], PATHINFO_EXTENSION));
        $newFileName = 'expert_' . $expert_id . '_' . time() . '.' . $extension;

        $uploadDir = 'uploads/experts_photos/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $uploadPath = $uploadDir . $newFileName;

        if (move_uploaded_file($photo['tmp_name'], $uploadPath)) {
            // حفظ اسم الصورة في قاعدة البيانات
            $stmt = $conn->prepare("UPDATE experts SET photo = ? WHERE id = ?");
            $stmt->bind_param("si", $newFileName, $expert_id);
            $stmt->execute();
            $stmt->close();
        }
    }
}

// العودة إلى صفحة البروفايل
header("Location: expert_profile.php");
exit;
?>
