<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// STEP 1: Store form data in session if POSTed
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION['origin']      = $_POST['origin'] ?? '';
    $_SESSION['type']        = $_POST['type'] ?? '';
    $_SESSION['description'] = $_POST['description'] ?? '';
    $_SESSION['date']        = $_POST['date'] ?? '';
    $_SESSION['location']    = $_POST['location'] ?? '';
    $_SESSION['contact']     = $_POST['contact'] ?? '';

    if (!empty($_FILES['image']['name'])) {
        $tmp_name = $_FILES['image']['tmp_name'];
        $original_name = basename($_FILES['image']['name']);

        $temp_dir = '../temp/';
        if (!is_dir($temp_dir)) {
            mkdir($temp_dir, 0777, true);
        }

        $unique_name = uniqid('temp_') . '_' . $original_name;
        $image_path = $temp_dir . $unique_name;

        if (move_uploaded_file($tmp_name, $image_path)) {
            $_SESSION['image_path'] = $image_path;
        } else {
            echo "❌ Failed to store temporary image.";
            exit();
        }
    }
}

// STEP 2: Load session data for display
$origin      = $_SESSION['origin'] ?? 'foundpage';
$type        = $_SESSION['type'] ?? '';
$desc        = $_SESSION['description'] ?? '';
$date        = $_SESSION['date'] ?? '';
$location    = $_SESSION['location'] ?? '';
$contact     = $_SESSION['contact'] ?? '';
$image_path  = $_SESSION['image_path'] ?? '';

$editPage = "../items/" . $origin . ".php";
$target   = ($type === 'found') ? 'uploaditem.php' : 'upload_lost.php';

// STEP 3: AI Matching
include('../includes/db.php');
$oppositeType = $type === "lost" ? "found" : "lost";
$sql = "SELECT item_id, description, image_path, location, date FROM items WHERE type = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $oppositeType);
$stmt->execute();
$result = $stmt->get_result();

$targets = [];
$id_map = [];
$meta_map = [];
while ($row = $result->fetch_assoc()) {
    $targets[] = $row['description'];
    $id_map[$row['description']] = $row['item_id'];
    $meta_map[$row['description']] = [
        'location' => $row['location'],
        'date' => $row['date']
    ];
}

$mode = ($type === "lost" && empty($image_path)) ? "desc2desc" : "img2desc";
$queryInput = escapeshellarg($mode === "desc2desc" ? $desc : $image_path);
$escapedTargets = array_map('escapeshellarg', $targets);
$cmd = "python ../matching/match_items.py $mode $queryInput " . implode(" ", $escapedTargets);
$output = shell_exec($cmd);

$matches = [];
$output = is_string($output) ? $output : '';
$lines = explode("\n", trim($output));
foreach ($lines as $line) {
    if (strpos($line, '|') !== false) {
        list($matched_desc, $score) = explode('|', $line);
        $matched_desc = trim($matched_desc);
        $score = trim($score);

        $meta = $meta_map[$matched_desc] ?? ['location' => '', 'date' => ''];
        if (!empty($date) && !empty($meta['date']) && $date > $meta['date']) {
            continue; // Skip invalid date matches
        }

        $matches[] = [
            'desc' => $matched_desc,
            'score' => $score,
            'id' => $id_map[$matched_desc] ?? null,
            'location' => $meta['location'],
            'date' => $meta['date']
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Confirm</title>
  <link rel="stylesheet" href="../css/confirm.css">
</head>
<body>
  <div class="confirm-container">
    <h2>Confirm Details</h2>
    <div class="confirm-box">
      <p><strong>Type:</strong> <?= htmlspecialchars($type) ?></p>
      <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($desc)) ?></p>
      <p><strong>Date:</strong> <?= htmlspecialchars($date) ?></p>
      <p><strong>Location:</strong> <?= htmlspecialchars($location) ?></p>
      <p><strong>Contact info:</strong> <?= htmlspecialchars($contact) ?></p>

      <?php if (!empty($image_path) && file_exists($image_path)): ?>
        <p><strong>Uploaded Image:</strong></p>
        <img src="<?= htmlspecialchars($image_path) ?>" style="max-width:100%; border-radius:5px;">
      <?php endif; ?>
    </div>

    <?php if (!empty($matches)): ?>
      <div class="match-box">
        <h3>AI Match Suggestions</h3>
        <ul>
          <?php foreach ($matches as $match): ?>
            <li>
              <?= htmlspecialchars($match['desc']) ?> —
              <strong>Score:</strong> <?= htmlspecialchars($match['score']) ?>
              <em>(<?= htmlspecialchars($match['location']) ?> / <?= htmlspecialchars($match['date']) ?>)</em>
              <?php if (!empty($match['id'])): ?>
                <a href="../items/viewitem.php?id=<?= $match['id'] ?>" target="_blank">View</a>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="<?= $target ?>">
      <button type="button" onclick="window.location.href='<?= $editPage ?>'">EDIT</button>
      <button type="submit">NEXT</button>
    </form>
  </div>
</body>
</html>

