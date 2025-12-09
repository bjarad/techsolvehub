<?php
session_start();
require_once 'db.php';
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // تأكد أن المستخدم مسجل الدخول
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['error' => 'User not logged in.']);
        exit;
    }
    $user_id = $_SESSION['user_id'];
    $expert_id = isset($_POST['expert_id']) ? intval($_POST['expert_id']) : 0;
    $problem_description = trim($_POST['problem'] ?? '');

    if (empty($problem_description) || $expert_id === 0) {
        echo json_encode(['error' => 'Missing problem description or expert ID.']);
        exit;
    }
    // جلب اسم المستخدم من قاعدة البيانات
    $user_query = $conn->prepare("SELECT username FROM users WHERE id = ?");
    $user_query->bind_param("i", $user_id);
    $user_query->execute();
    $user_result = $user_query->get_result();

    if ($user_result->num_rows === 0) {
        echo json_encode(['error' => 'User not found.']);
        exit;
    }

    $user_row = $user_result->fetch_assoc();
    $username = $user_row['username'];
    // تحليل التخصص تلقائيًا
    $description = strtolower($problem_description);
    $specialization = "Other";
    $specializations = [
        "Cybersecurity" => ["attack", "hacked", "unauthorized", "security", "breach", "malware", "phishing", "account", "leak", "ransomware"],
        "IT Support" => ["printer", "not working", "slow", "install", "problem", "support", "crash", "error", "help", "issue"],
        "Software Development" => ["code", "app", "application", "bug", "develop", "function", "logic", "algorithm", "feature"],
        "Networking" => ["router", "ip", "wifi", "lan", "network", "ping", "dns", "modem", "connection", "switch"],
    ];
    foreach ($specializations as $spec => $keywords) {
        foreach ($keywords as $word) {
            if (strpos($description, $word) !== false) {
                $specialization = $spec;
                break 2;
            }
        }
    }
    // حفظ المشكلة في جدول user_problems
    $stmt = $conn->prepare("
        INSERT INTO user_problems (user_id, expert_id, description, specialization, created_at, status)
        VALUES (?, ?, ?, ?, NOW(), 'pending')
    ");
    $stmt->bind_param("iiss", $user_id, $expert_id, $problem_description, $specialization);
    // الحصول على ID الخاص بالمشكلة المضافة
    if ($stmt->execute()) {      
$problem_id = $stmt->insert_id;
$notif_message = "New request from user: $username";
// حفظ الإشعار مع problem_id
$notif_stmt = $conn->prepare("
    INSERT INTO notifications (expert_id, message, is_read, created_at, problem_id)
    VALUES (?, ?, 0, NOW(), ?)
");
$notif_stmt->bind_param("isi", $expert_id, $notif_message, $problem_id);
if ($notif_stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Problem sent successfully and expert notified.'
    ]);
}else {
    echo json_encode(['error' => 'Failed to send notification: ' . $notif_stmt->error]);
}
$notif_stmt->close();
 } else {
        echo json_encode(['error' => 'Failed to save problem: ' . $stmt->error]);
    }

    // تنظيف
    $stmt->close();
    $user_query->close();
    $conn->close();
}
?>
