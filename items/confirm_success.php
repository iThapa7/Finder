<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch the latest confirmed history entry for this user
$query = "
    SELECT h.item_id, h.matched_item_id, h.confirmed_at, 
           i.description, i.date, i.location, i.image_path, i.type
    FROM history h
    JOIN items i ON h.item_id = i.item_id
    WHERE i.user_id = ?
    ORDER BY h.confirmed_at DESC
    LIMIT 1
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$match = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Match Confirmed</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f0f0f0; padding: 50px; text-align: center; }
    .box {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      display: inline-block;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      max-width: 500px;
    }
    img {
      max-width: 200px;
      margin-top: 15px;
      border-radius: 8px;
    }
    button {
      margin: 15px;
      padding: 10px 20px;
      background-color: #28a745;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover {
      background-color: #218838;
    }
  </style>
</head>
<body>

<div class="box">
  <h2>✅ Match Confirmed!</h2>
  <p>Your item has been moved to your records.</p>

  <?php if ($match): ?>
    <h3>Latest Confirmed Match:</h3>
    <p><b>Type:</b> <?= htmlspecialchars($match['type']) ?></p>
    <p><b>Description:</b> <?= htmlspecialchars($match['description']) ?></p>
    <p><b>Date:</b> <?= htmlspecialchars($match['date']) ?></p>
    <p><b>Location:</b> <?= htmlspecialchars($match['location']) ?></p>
    <?php if (!empty($match['image_path'])): ?>
      <img src="../uploads/<?= htmlspecialchars($match['image_path']) ?>" alt="Item image">
    <?php endif; ?>
    <p><i>Confirmed at: <?= htmlspecialchars($match['confirmed_at']) ?></i></p>
  <?php else: ?>
    <p>No recent confirmed matches found.</p>
  <?php endif; ?>

  <br>
  <a href="../user/dashboard.php"><button>Back to Dashboard</button></a>
</div>

</body>
</html>
