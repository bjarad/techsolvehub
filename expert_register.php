<?php
// تضمين ملف الاتصال بقاعدة البيانات
session_start();
include 'db.php';
// تفعيل عرض جميع الأخطاء أثناء التطوير
error_reporting(E_ALL);
ini_set('display_errors', 1);
// التأكد من أن الطلب هو POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // استقبال البيانات من النموذج
    $full_name = trim($_POST["full_name"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $phone = trim($_POST["phone"] ?? '');
    $specialization = trim($_POST["specialization"] ?? '');
    $other_specialization = trim($_POST["other_specialization"] ?? '');
    $experience = trim($_POST["experience"] ?? '');
    $bio = trim($_POST["bio"] ?? '');
    $password = trim($_POST["password"] ?? '');
    $confirm_password = trim($_POST["confirm_password"] ?? '');
    $rating = 0; // التقييم الافتراضي عند التسجيل الجديد
    $created_at = date("Y-m-d H:i:s"); // وقت التسجيل
    // **التحقق من أن جميع الحقول المطلوبة ليست فارغة**
    if (empty($full_name) || empty($email) || empty($phone) || empty($specialization) || empty($experience) || empty($password) || empty($confirm_password)) {
        echo "❌ error, please fill all fileds";
        exit();
    }
    // **التحقق من صحة البريد الإلكتروني**
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "❌ error, incorect email address";
        exit();
    }
    // **التحقق من رقم الهاتف (يجب أن يكون أرقام فقط)**
    if (!preg_match("/^[0-9]{10,15}$/", $phone)) {
        echo "❌ error, incorrect phone number";
        exit();
    }
    // **التحقق من أن كلمتي المرور متطابقتين**
    if ($password !== $confirm_password) {
        echo "❌ error,passwords does not matching";
        exit();
    }
    // **التحقق مما إذا كان البريد الإلكتروني مسجلاً مسبقًا**
    $stmt = $conn->prepare("SELECT id FROM experts WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        echo "❌ error, email alredey register";
        $stmt->close();
        exit();
    }
    $stmt->close();
    // **تشفير كلمة المرور لحماية الحسابات**
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
// التحقق من التحقق من OTP قبل التسجيل
if (!isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true) {
    echo "❌ before register you must verify OTP";
    exit();
}
    // **إذا كان المستخدم اختار "Other"، استخدم القيمة التي أدخلها**
    $final_specialization = ($specialization == "Other") ? $other_specialization : $specialization;
    // **إعداد استعلام إدخال البيانات إلى قاعدة البيانات**
    $sql = "INSERT INTO experts (full_name, email, phone, specialization, experience, bio, password, rating, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    // **تحضير الاستعلام لمنع هجمات SQL Injection**
    if ($stmt = $conn->prepare($sql)) {
        // **ربط القيم مع الاستعلام**
        $stmt->bind_param("ssssissis", $full_name, $email, $phone, $final_specialization, $experience, $bio, $hashed_password, $rating, $created_at);
}
         else {
            echo "❌ error while register" . $stmt->error;
        }
        if ($stmt->execute()) {
            $_SESSION['email'] = $email;
            echo "✅ your registeration succsseful, you can log in";
            exit();
        }
         
    else {
        echo "❌ خطأ في تحضير الاستعلام: " . $conn->error;
    }

    // **إغلاق الاتصال بقاعدة البيانات بعد الانتهاء**
    $conn->close();
}
?>
