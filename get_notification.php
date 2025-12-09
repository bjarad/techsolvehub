<?php




require_once 'db.php';
session_start();

$expert_id = $_SESSION['expert_id'];


// الاستعلام لجلب الإشعارات + وصف المشكلة المرتبط بها
$query = "SELECT n.*, p.description 
          FROM notifications n
          LEFT JOIN user_problems p ON n.problem_id = p.id
          WHERE n.expert_id = ?
          ORDER BY n.created_at DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $expert_id);
$stmt->execute();

$result = $stmt->get_result();

$notifications = [];
$unreadCount = 0;

while ($row = $result->fetch_assoc()) {
    $notifications[] = [
        'id' => $row['id'],
        'message' => $row['message'],
        'is_read' => $row['is_read'],
        'time' => $row['created_at'],
        'problem_id' => $row['problem_id'],
        'description' => $row['description'] // وصف المشكلة
    ];

    if ($row['is_read'] == 0) {
        $unreadCount++;
    }
}

header('Content-Type: application/json');
echo json_encode([
    'notifications' => $notifications,
    'unread_count' => $unreadCount
]);

$stmt->close();
$conn->close();

?>