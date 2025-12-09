<?php
session_start(); // Start the session

// Ensure the request is POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $entered_otp = trim($_POST['otp']);

    // Check if session variables exist
    if (!isset($_SESSION['user_otp']) || !isset($_SESSION['user_otp_expires'])) {
        echo "❌ No verification data found. Please request a code first.";
        exit();
    }

    // Check for OTP expiration
    if (time() > $_SESSION['user_otp_expires']) {
        unset($_SESSION['user_otp'], $_SESSION['user_otp_expires'], $_SESSION['user_email']);
        echo "❌ The verification code has expired. Please request a new one.";
        exit();
    }

    // Validate entered OTP
    if ($entered_otp == $_SESSION['user_otp']) {
        $_SESSION['user_otp_verified'] = true;
        echo "✅ Email verified successfully!";
    } else {
        echo "❌ Incorrect verification code. Please try again.";
    }
}
?>
