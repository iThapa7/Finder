<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get all current user items
$sql = "SELECT * FROM items WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Fetch all opposite-type items from others (used as match candidates)
$all_items = [];
$opp_stmt = $conn->prepare("SELECT item_id, description, image_path, type, location, date FROM items WHERE user_id != ?");
$opp_stmt->bind_param("i", $user_id);
$opp_stmt->execute();
$opp_result = $opp_stmt->get_result();
while ($row = $opp_result->fetch_assoc()) {
    $all_items[] = [
        'id' => $row['item_id'],
        'desc' => $row['description'],
        'image' => $row['image_path'],
        'type' => $row['type'],
        'location' => $row['location'],
        'date' => $row['date']
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Items</title>
  <style>
    body { font-family: Arial; background: #f8f8f8; padding: 30px; }
    .item-card { background: white; border-radius: 10px; padding: 20px; margin-bottom: 30px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
    .item-card img { max-width: 100%; height: auto; margin-top: 10px; border-radius: 8px; }
    .item-card p { margin: 6px 0; }
    .match-box { background: #eef; padding: 10px; margin-top: 10px; border-radius: 8px; }
    .match-box ul { padding-left: 20px; }
  </style>
</head>
<body>

<h2>My Submitted Items</h2>

<?php while ($row = $result->fetch_assoc()): ?>
  <div class="item-card">
    <p><strong>Type:</strong> <?= htmlspecialchars($row['type']) ?></p>
    <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($row['description'])) ?></p>
    <p><strong>Date:</strong> <?= htmlspecialchars($row['date']) ?></p>
    <p><strong>Location:</strong> <?= htmlspecialchars($row['location']) ?></p>
    <p><strong>Contact:</strong> <?= htmlspecialchars($row['contact']) ?></p>

    <?php
    $imgPath = $row['image_path'];
    if (!empty($imgPath) && file_exists("../" . ltrim($imgPath, '/'))) {
        echo '<img src="../' . htmlspecialchars(ltrim($imgPath, '/')) . '" alt="Item Image">';
    }

    // Call Python AI matching script
    $candidates = array_filter($all_items, fn($i) => $i['type'] !== $row['type']);
    $input = [
      "item" => [
        "id" => $row['item_id'],
        "desc" => $row['description'],
        "image" => $row['image_path'],
        "type" => $row['type'],
        "location" => $row['location'],
        "date" => $row['date']
      ],
      "candidates" => array_values($candidates)
    ];

    $json = json_encode($input);
    $cmd = "python3 ../matching/my_items.py";
    $descriptorspec = [0 => ["pipe", "r"], 1 => ["pipe", "w"], 2 => ["pipe", "w"]];
    $process = proc_open($cmd, $descriptorspec, $pipes);
    $matches = [];

    if (is_resource($process)) {
        fwrite($pipes[0], $json);
        fclose($pipes[0]);
        $output = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        proc_close($process);
        $matches = json_decode($output, true) ?? [];
    }
    ?>

    <?php if (!empty($matches)): ?>
      <div class="match-box">
        <h4>Top AI Matches</h4>
        <ul>
          <?php foreach ($matches as $match): ?>
            <li>
              <strong>Description:</strong> <?= htmlspecialchars($match['desc']) ?><br>
              <strong>Total Score:</strong> <?= round($match['score'], 3) ?><br>
              <strong>Semantic:</strong> <?= round($match['semantic_similarity'], 3) ?><br>
              <strong>Location Match:</strong> <?= $match['location_match'] ? 'Yes' : 'No' ?><br>
              <strong>Date Score:</strong> <?= round($match['date_score'], 2) ?><br>

              <form action="confirm_match.php" method="POST" style="margin-top: 5px;">
                <input type="hidden" name="item_id" value="<?= htmlspecialchars($row['item_id']) ?>">
                <input type="hidden" name="matched_item_id" value="<?= htmlspecialchars($match['id']) ?>">
                <button type="submit">✅ Confirm Match</button>
              </form>
              <hr>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
  </div>
<?php endwhile; ?>

</body>
</html>
