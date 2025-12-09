
<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';
// Show errors (for development only)
error_reporting(E_ALL);
ini_set('display_errors', 1);
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "❌ Invalid email address.";
        exit();
    }
    $otp = rand(100000, 999999);
    $_SESSION['user_otp'] = $otp;
    $_SESSION['user_email'] = $email;
    $_SESSION['user_otp_expires'] = time() + (5 * 60); // Valid for 5 minutes
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username = "techsolvehub2@gmail.com";
        $mail->Password = "hdbs mssd ixvz aiba";
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->setFrom($mail->Username, 'TechSolveHub');
        $mail->addAddress($email);
        $mail->Subject = 'Your TechSolveHub Verification Code';
        $mail->Body = "Your OTP code is: $otp. It is valid for 5 minutes.";
        if ($mail->send()) {
            echo "✅ Verification code has been sent to your email.";
        } else {
            echo "❌ Failed to send the verification email.";
        }
    } catch (Exception $e) {
        echo "❌ Error sending email: " . $mail->ErrorInfo;
    }
}
?>
