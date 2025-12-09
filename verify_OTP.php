
<?php
session_start();//session start

// تأكد من إدخال OTP
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $entered_otp = trim($_POST['otp']);

    // verify OTP from the session
    if (!isset($_SESSION['otp']) || !isset($_SESSION['otp_expires'])) {
        echo "❌ No verification data found. Please request a code first.";
        exit();
    }

    // verify the expired OTP
    if (time() > $_SESSION['otp_expires']) {
        unset($_SESSION['otp'], $_SESSION['otp_expires'], $_SESSION['email']);
        echo "❌ The verification code has expired. Please request a new one.";
        exit();
    }

    // if the enterd OTP = stored OTP then show this message
    if ($entered_otp == $_SESSION['otp']) {
        echo "✅ Email verified successfully!";
        $_SESSION['otp_verified'] = true; // تأكيد التحقق من OTP


        // يمكنك الآن إكمال التسجيل أو المتابعة
        // unset($_SESSION['otp'], $_SESSION['otp_expires'], $_SESSION['email']); // اختياري: مسح الجلسة
    } else {
        echo "❌ Incorrect verification code. Please try again.";
    }
}
?>

