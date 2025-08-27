<?php
session_start();
include '../includes/db.php';

// Get both IDs from GET
$item_id = isset($_GET['item_id']) ? (int)$_GET['item_id'] : 0;
$matched_item_id = isset($_GET['matched_item_id']) ? (int)$_GET['matched_item_id'] : 0;
$score = $_GET['score'] ?? null;

if ($item_id === 0) {
    echo "❌ Missing item ID.";
    exit();
}

// Fetch item details for $item_id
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
    /* Your styles here */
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

    <?php if (!empty($item['image_path']) && file_exists($item['image_path'])): ?>
      <img src="../<?= htmlspecialchars(ltrim($item['image_path'], './')) ?>" alt="Item Image">
    <?php endif; ?>

    <hr>
    <h4>Submitted By</h4>
    <p><strong>Name:</strong> <?= htmlspecialchars($item['username']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($item['email']) ?></p>

    <form method="post" action="../items/confirm_match.php" onsubmit="return confirm('Are you sure this item is matched and should be moved to history?');">
      <input type="hidden" name="item_id" value="<?= htmlspecialchars($item_id) ?>">
      <input type="hidden" name="matched_item_id" value="<?= htmlspecialchars($matched_item_id) ?>">
      <button type="submit" style="margin-top: 20px;">✅ Confirm & Move to History</button>
    </form>

    <a href="../user/status.php" class="btn-back">⬅️ Back to Status</a>
  </div>
</body>
</html>
