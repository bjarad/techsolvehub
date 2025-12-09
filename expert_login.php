
<?php

session_start();
include 'db.php'; // الاتصال بقاعدة البيانات

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["login-email"]);
    $password = trim($_POST["login-password"]);

    // التحقق من أن البريد الإلكتروني وكلمة المرور غير فارغين
    if (empty($email) || empty($password)) {
        echo "❌ Please fill in both fields.";
        exit();
    }

    // التحقق من وجود الخبير في قاعدة البيانات
    $stmt = $conn->prepare("SELECT id, password FROM experts WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();

        // التحقق من كلمة المرور باستخدام الدالة password_verify
        if (password_verify($password, $hashed_password)) {
            
            $_SESSION['expert_id'] = $id;// تخزين ID الخبير في الجلسة
            $_SESSION['email'] = $email;
            echo "✅ Login successful!";
            header("Location: expert_profile.php");
            exit();
        } else {
            echo "❌ Incorrect password. Please try again.";
        }
    } else {
        echo "❌ No account found with that email.";
    }

    $stmt->close();
    $conn->close();
}
?>
