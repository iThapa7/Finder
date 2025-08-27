<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Only handle GET requests (show history)
$sql = "
    SELECT h.id, h.confirmed_at,
           i1.item_id AS item1_id, i1.description AS item1_desc, i1.user_id AS user1_id,
           i2.item_id AS item2_id, i2.description AS item2_desc, i2.user_id AS user2_id
    FROM history h
    JOIN items i1 ON h.item_id = i1.item_id
    JOIN items i2 ON h.matched_item_id = i2.item_id
    WHERE i1.user_id = ? OR i2.user_id = ?
    ORDER BY h.confirmed_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

echo "<h2>Your Match History</h2>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if ($row['user1_id'] == $user_id) {
            $your_item = $row['item1_desc'];
            $matched_item = $row['item2_desc'];
        } else {
            $your_item = $row['item2_desc'];
            $matched_item = $row['item1_desc'];
        }
        echo "<div style='padding: 10px; border: 1px solid #ccc; margin-bottom: 10px;'>";
        echo "<strong>Your Item:</strong> " . htmlspecialchars($your_item) . "<br>";
        echo "<strong>Matched With:</strong> " . htmlspecialchars($matched_item) . "<br>";
        echo "<strong>Date Confirmed:</strong> " . $row['confirmed_at'] . "<br>";
        echo "</div>";
    }
} else {
    echo "No confirmed matches found.";
}

$stmt->close();
$conn->close();
?>
