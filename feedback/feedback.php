<?php
session_start();
include '../includes/db.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rating'], $_POST['comment'])) {
    $user_id = $_SESSION['user_id'] ?? null;
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);

    if ($user_id && $rating >= 1 && $rating <= 5 && $comment !== '') {
        $stmt = $conn->prepare("INSERT INTO feedback (user_id, rating, comment) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $rating, $comment);
        $stmt->execute();
        $stmt->close();
    }
}

// Get all feedback entries with user names
$query = "SELECT f.*, u.name FROM feedback f JOIN users u ON f.user_id = u.user_id ORDER BY f.created_at DESC";
$feedbacks = $conn->query($query);

if (!$feedbacks) {
    die("Query Error: " . $conn->error);
}

// Average rating & breakdown
$avg_stmt = $conn->query("SELECT 
  ROUND(AVG(rating),2) AS avg_rating,
  SUM(rating = 5) AS r5,
  SUM(rating = 4) AS r4,
  SUM(rating = 3) AS r3,
  SUM(rating = 2) AS r2,
  SUM(rating = 1) AS r1,
  COUNT(*) AS total
FROM feedback");
$avg_data = $avg_stmt->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Feedback & Ratings</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 30px; }
    h2, h3 { margin-bottom: 20px; }
    .avg-rating { font-size: 1.3em; color: #f39c12; }
    .bar { height: 10px; background: #ddd; border-radius: 4px; margin: 4px 0; }
    .bar-fill { height: 10px; background: #f39c12; border-radius: 4px; }
    .feedback-card {
      background: white;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .feedback-card .stars { color: #f1c40f; }
    .feedback-card .user { font-weight: bold; }
    .feedback-card .date { color: #888; font-size: 0.9em; }
    form textarea { width: 100%; padding: 8px; border-radius: 5px; }
    form select, button {
      padding: 8px 12px;
      margin-top: 8px;
      border: none;
      border-radius: 5px;
    }
  </style>
</head>
<body>

  <h2>Feedback & Ratings</h2>

  <div class="avg-rating">
    Average Rating: <?= $avg_data['avg_rating'] ?> ⭐ (<?= $avg_data['total'] ?> reviews)
  </div>

  <div>
    <?php for ($i = 5; $i >= 1; $i--): ?>
      <p><?= $i ?> ⭐ (<?= $avg_data["r$i"] ?>)</p>
      <div class="bar">
        <div class="bar-fill" style="width: <?= $avg_data['total'] ? ($avg_data["r$i"] / $avg_data['total'] * 100) : 0 ?>%"></div>
      </div>
    <?php endfor; ?>
  </div>

  <?php if (isset($_SESSION['user_id'])): ?>
  <h3>Leave a Feedback</h3>
  <form method="POST">
    <label for="rating">Rating:</label>
    <select name="rating" required>
      <option value="">--Select--</option>
      <?php for ($i = 5; $i >= 1; $i--): ?>
        <option value="<?= $i ?>"><?= $i ?> ⭐</option>
      <?php endfor; ?>
    </select>
    <br><br>
    <textarea name="comment" rows="4" placeholder="Write your feedback..." required></textarea>
    <br>
    <button type="submit">Submit</button>
  </form>
  <?php endif; ?>

  <h3>What Users Are Saying</h3>

  <?php while ($row = $feedbacks->fetch_assoc()): ?>
    <div class="feedback-card">
      <p class="user">@<?= htmlspecialchars($row['name']) ?>:</p>
      <p class="stars"><?= str_repeat("⭐", (int)$row['rating']) ?></p>
      <p><?= nl2br(htmlspecialchars($row['comment'])) ?></p>
      <p class="date">
        <?= isset($row['created_at']) ? htmlspecialchars($row['created_at']) : '' ?>
      </p>
    </div>
  <?php endwhile; ?>

</body>
</html>
