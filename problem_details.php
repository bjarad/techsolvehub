<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['expert_id'])) {
    header("Location: expert.html");
    exit;
}

if (!isset($_GET['problem_id'])) {
    echo "No problem selected.";
    exit;
}

$problem_id = $_GET['problem_id'];

// جلب تفاصيل المشكلة
$stmt = $conn->prepare("SELECT up.*, u.username FROM user_problems up JOIN users u ON up.user_id = u.id WHERE up.id = ?");
$stmt->bind_param("i", $problem_id);
$stmt->execute();
$result = $stmt->get_result();
$problem = $result->fetch_assoc();

if (!$problem) {
    echo "Problem not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Problem Details</title>
  <link rel="stylesheet" href="styles.css"> 
  <style>
    .problem-box {
      max-width: 600px;
      margin: 60px auto;
      padding: 30px;
      background: #fff;
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
      border-radius: 12px;
    }

    .problem-box h2 {
      margin-bottom: 20px;
      color: #333;
    }

    .problem-box p {
      font-size: 16px;
      margin-bottom: 10px;
    }

    .action-buttons {
      margin-top: 20px;
      display: flex;
      justify-content: space-between;
    }

    .action-buttons button {
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
    }

    .accept-btn {
      background-color: #28a745;
      color: white;
    }

    .reject-btn {
      background-color: #dc3545;
      color: white;
    }
  </style>
</head>
<body>

<div class="problem-box">
  <h2>Problem from: <?= htmlspecialchars($problem['username']) ?></h2>
  <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($problem['description'])) ?></p>
  <p><strong>Specialization:</strong> <?= htmlspecialchars($problem['specialization']) ?></p>
  <p><strong>Date:</strong> <?= htmlspecialchars($problem['created_at']) ?></p>

  <div class="action-buttons">
    <form method="post" action="accept_problem.php">
      <input type="hidden" name="problem_id" value="<?= $problem_id ?>">
      <button type="submit" class="accept-btn">Accept</button>
    </form>

    <form method="post" action="reject_problem.php">
      <input type="hidden" name="problem_id" value="<?= $problem_id ?>">
      <button type="submit" class="reject-btn">Reject</button>
    </form>
  </div>
</div>

</body>
</html>
