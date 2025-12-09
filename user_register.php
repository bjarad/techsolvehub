<?php
session_start();
include 'db.php';

// Show all errors (for development)
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? '');
    $username = trim($_POST["username"] ?? '');
    $password = trim($_POST["password"] ?? '');
    $confirm_password = trim($_POST["confirm_password"] ?? '');
    $created_at = date("Y-m-d H:i:s");

    // Check required fields
    if (empty($email) || empty($password) || empty($confirm_password) || empty($username)) {
        echo "❌ Error: Please fill in all required fields.";
        exit();
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "❌ Error: Invalid email address.";
        exit();
    }

    // Passwords match
    if ($password !== $confirm_password) {
        echo "❌ Error: Passwords do not match.";
        exit();
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        echo "❌ Error: Email is already registered.";
        $stmt->close();
        exit();
    }
    $stmt->close();

    // Check OTP verification
    if (!isset($_SESSION['user_otp_verified']) || $_SESSION['user_otp_verified'] !== true) {
        echo "❌ Please verify your email with the OTP before registering.";
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Insert new user
    $sql = "INSERT INTO users (email, username, password, created_at) VALUES (?, ?, ?, ?)";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssss", $email, $username, $hashed_password, $created_at);

        if ($stmt->execute()) {
            $_SESSION['user_email'] = $email;
            echo "✅ Registration successful! You can now log in.";
            exit();
        } else {
            echo "❌ Error during registration: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "❌ Error preparing the statement: " . $conn->error;
    }

    $conn->close();
}
?>
