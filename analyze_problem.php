<?php
session_start();
require_once "db.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = strtolower($_POST['problem_description']);

    $specializations = [
        "Cybersecurity" => ["attack", "hack", "hacked", "unauthorized", "security", "breach", "malware", "phishing", "account", "leak", "ransomware"],
        "IT Support" => ["printer", "not working", "slow", "install", "problem", "support", "crash", "error", "help", "issue"],
        "Software Development" => ["code", "app", "application", "bug", "develop", "function", "logic", "algorithm", "feature"],
        "Networking" => ["router", "ip", "wifi", "lan", "network", "ping", "dns", "modem", "connection", "switch"],
    ];

    $detected_specialization = null; // null بدل 'Other'

    foreach ($specializations as $spec => $keywords) {
        foreach ($keywords as $word) {
            if (stripos($description, $word) !== false) {
                $detected_specialization = $spec;
                break 2;
            }
        }
    }
    
    $experts = [];
    
    // التعديل هنا: إضافة التقييم
    $stmt = $conn->prepare("
        SELECT e.id, e.full_name, e.specialization, 
               (SELECT ROUND(AVG(r.rating), 1) FROM ratings r WHERE r.expert_id = e.id) AS rating
        FROM experts e 
        WHERE e.specialization = ?
    ");
    $stmt->bind_param("s", $detected_specialization);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $experts[] = $row;
    }

    echo json_encode([
        'specialization' => $detected_specialization,
        'experts' => $experts
    ]);
}
?>
