<?php
session_start();
include '../includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "❌ Invalid item ID.";
    exit();
}

$item_id = (int)$_GET['id'];
$score = $_GET['score'] ?? null;
$match_id = $_GET['match_id'] ?? null;

$sql = "SELECT items.*, users.name AS username, users.email
        FROM items
        JOIN users ON users.user_id = items.user_id
        WHERE items.item_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $item_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "❌ Item not found.";
    exit();
}

$item = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Matched Item Details</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f0f0f0; padding: 30px; }
    .card {
      background: #fff;
      border-radius: 8px;
      padding: 25px;
      max-width: 500px;
      margin: auto;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    h2 { margin-top: 0; }
    p { margin: 8px 0; }
    .score { font-size: 14px; color: #666; margin-bottom: 10px; }
    img { max-width: 100%; border-radius: 6px; margin-top: 15px; }
    hr { margin: 20px 0; }
    .btn-back, .btn-confirm, .btn-cancel {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 15px;
      text-decoration: none;
      border-radius: 5px;
      background-color: #007bff;
      color: white;
      border: none;
      cursor: pointer;
    }
    .btn-confirm { background-color: green; }
    .btn-cancel { background-color: red; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Matched Item Details</h2>

    <?php if ($score): ?>
      <p class="score"><strong>Match Score:</strong> <?= htmlspecialchars(number_format($score, 3)) ?></p>
    <?php endif; ?>

    <p><strong>Type:</strong> <?= htmlspecialchars($item['type']) ?></p>
    <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($item['description'])) ?></p>
    <p><strong>Date:</strong> <?= htmlspecialchars($item['date']) ?></p>
    <p><strong>Location:</strong> <?= htmlspecialchars($item['location']) ?></p>
    <p><strong>Contact:</strong> <?= htmlspecialchars($item['contact']) ?></p>

    <?php if (!empty($item['image_path'])): ?>
      <img src="../uploads/<?= htmlspecialchars($item['image_path']) ?>" alt="Item Image">
    <?php endif; ?>

    <hr>
    <h4>Submitted By</h4>
    <p><strong>Name:</strong> <?= htmlspecialchars($item['username']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($item['email']) ?></p>

    <form method="post" action="../items/confirm_match.php" style="display:inline;">
      <input type="hidden" name="item_id" value="<?= htmlspecialchars($item_id) ?>">
      <?php if ($match_id): ?>
        <input type="hidden" name="match_id" value="<?= htmlspecialchars($match_id) ?>">
      <?php endif; ?>
      <input type="hidden" name="action" value="confirm">
      <button type="submit" class="btn-confirm" onclick="return confirm('Are you sure this is your item?');">✅ Confirm</button>
    </form>

    <a href="../user/status.php" class="btn-back">⬅️ Back to Status</a>
  </div>
</body>
</html>
