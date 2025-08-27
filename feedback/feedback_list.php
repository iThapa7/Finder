<?php
session_start();
include '../includes/db.php';

// TODO: Add admin authentication check here
// For demo, anyone logged in can see feedback

if (!isset($_SESSION['user_id'])) {
  header("Location: ../auth/login.php");
  exit();
}

$sql = "SELECT f.feedback_id, f.rating, f.comment, f.created_at, u.name FROM feedback f JOIN users u ON f.user_id = u.user_id ORDER BY f.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Feedback List - Finder</title>
<style>
  body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px; }
  table { border-collapse: collapse; width: 100%; background: white; box-shadow: 0 0 10px #ccc; }
  th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
  th { background-color: #007BFF; color: white; }
  tr:nth-child(even) { background-color: #f2f2f2; }
  h2 { margin-bottom: 15px; }
</style>
</head>
<body>
  <h2>All Feedback & Reviews</h2>
  <table>
    <thead>
      <tr>
        <th>User</th>
        <th>Rating</th>
        <th>Comment</th>
        <th>Submitted At</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= str_repeat('★', $row['rating']) . str_repeat('☆', 5 - $row['rating']) ?></td>
            <td><?= nl2br(htmlspecialchars($row['comment'])) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="4" style="text-align:center;">No feedback found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>
