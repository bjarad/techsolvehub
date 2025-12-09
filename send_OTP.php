<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;//calling phpmailer which is responsible on sending emails
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php'; // تحميل مكتبة PHPMailer
//shows errors
error_reporting(E_ALL);
ini_set('display_errors', 1);
//   verify the rquest is POST?
if ($_SERVER["REQUEST_METHOD"] === "POST") { //take 
    $email = trim($_POST['email']);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    //verify the email correctness
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "❌ Invalid email address.";
        exit();
    }
    // generate a random number and store it in the session 
    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;
    $_SESSION['email'] = $email;
    $_SESSION['otp_expires'] = time() + (5 * 60); // valid for 5 minute only
    // prepare Gmail to send mail
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username = "techsolvehub2@gmail.com";         // the gmail (the account will send messages)
        $mail->Password = "hdbs mssd ixvz aiba";            // pass of app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom($mail->Username, 'TechSolveHub');
        $mail->addAddress($email);
        $mail->Subject = 'Your verification code';
        $mail->Body = "Your verification code is: $otp. It is valid for 5 minutes.";

        if ($mail->send()) {
            echo "✅ Verification code has been sent to your email!";
        } else {
            echo "❌ Failed to send verification email.";
        }
    } catch (Exception $e) {
        echo "❌ Error sending email" . $mail->ErrorInfo;
    }
}
?>
