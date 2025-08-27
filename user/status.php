<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM items WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$all_items = [];
$opposite_sql = "SELECT item_id, description, image_path, type FROM items WHERE user_id != ?";
$opposite_stmt = $conn->prepare($opposite_sql);
$opposite_stmt->bind_param("i", $user_id);
$opposite_stmt->execute();
$opposite_result = $opposite_stmt->get_result();
while ($row = $opposite_result->fetch_assoc()) {
    $all_items[] = [
        'id' => $row['item_id'],
        'desc' => $row['description'],
        'image' => $row['image_path'],
        'type' => $row['type']
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Status</title>
  <style>
    body { font-family: Arial; background: #f8f8f8; padding: 30px; }
    .item-card { background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
    .item-card img { max-width: 100%; height: auto; margin-top: 10px; border-radius: 8px; }
    .item-card p { margin: 6px 0; }
    .match-box { background: #eef; padding: 10px; margin-top: 10px; border-radius: 8px; }
  </style>
</head>
<body>

<h2>Status & Suggestions</h2>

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

    set_time_limit(60);
    $candidates = array_slice(array_filter($all_items, fn($i) => $i['type'] !== $row['type']), 0, 10);
    $input = [
        "item" => [
            "id" => $row['item_id'],
            "desc" => $row['description'],
            "image" => $row['image_path'],
            "type" => $row['type']
        ],
        "candidates" => array_values($candidates)
    ];

    $json = json_encode($input);
    $cmd = "python ../matching/my_items.py";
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
        <h4>Top Matches</h4>
        <ul>
          <?php foreach ($matches as $match): ?>
            <?php
              $match_id = $match['id'];
              $stmt2 = $conn->prepare("SELECT location, date, contact FROM items WHERE item_id = ?");
              $stmt2->bind_param("i", $match_id);
              $stmt2->execute();
              $stmt2->bind_result($match_location, $match_date, $match_contact);
              $stmt2->fetch();
              $stmt2->close();

              $descOk    = isset($match['desc']) && trim($match['desc']) !== '';
              $locOk     = isset($match_location) && trim($match_location) !== '';
              $dateOk    = isset($match_date) && trim($match_date) !== '';
              $contactOk = isset($match_contact) && trim($match_contact) !== '';

              if (!$descOk || !$locOk || !$dateOk || !$contactOk) continue;
            ?>
            <li>
              <p><strong>Description:</strong> <?= htmlspecialchars($match['desc']) ?></p>
              <p><strong>Score:</strong> <?= round($match['score'], 3) ?></p>
              <p><strong>Location:</strong> <?= htmlspecialchars($match_location ?? '') ?></p>
              <p><strong>Date:</strong> <?= htmlspecialchars($match_date ?? '') ?></p>
              <p><strong>Contact:</strong> <?= htmlspecialchars($match_contact ?? '') ?></p>
              <a href="../items/view_full.php?id=<?= $match['id'] ?>&score=<?= $match['score'] ?>" target="_blank">View Full</a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
  </div>
<?php endwhile; ?>

</body>
</html>




