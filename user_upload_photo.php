<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id']) || !isset($_FILES['photo'])) {
    exit("Unauthorized access.");
}

$user_id = $_SESSION['user_id'];
$photo = $_FILES['photo'];

$upload_dir = 'uploads/user_photos/';
$filename = time() . '_' . basename($photo['name']);
$target_path = $upload_dir . $filename;

if (move_uploaded_file($photo['tmp_name'], $target_path)) {
    $query = "UPDATE users SET photo = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $filename, $user_id);
    $stmt->execute();
}

header("Location: user_profile.php");
