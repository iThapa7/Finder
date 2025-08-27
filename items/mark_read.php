<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['match_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$match_id = (int)$_POST['match_id'];

// First, find the item ID that belongs to this user from the match
$sql = "SELECT m.match_id, i.item_id
        FROM matched_items m
        JOIN items i ON (m.item_id_1 = i.item_id OR m.item_id_2 = i.item_id)
        WHERE m.match_id = ? AND i.user_id = ?
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $match_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "❌ You are not authorized to mark this match.";
    exit();
}

// Mark as read
$updateStmt = $conn->prepare("UPDATE matched_items SET status = 'read' WHERE match_id = ?");
$updateStmt->bind_param("i", $match_id);
$updateStmt->execute();
$updateStmt->close();

header("Location: ../user/status.php");
exit();
?>
