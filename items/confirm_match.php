<?php
session_start();
include '../includes/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Validate request
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['match_id']) || !is_numeric($_POST['match_id'])) {
    // Redirect to success page with error flag
    header("Location: confirm_success.php?status=invalid");
    exit();
}

$match_id = (int)$_POST['match_id'];

// Step 1: Get the matched_items row
$stmt = $conn->prepare("SELECT item_id_1, item_id_2 FROM matched_items WHERE match_id = ?");
$stmt->bind_param("i", $match_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Redirect if match not found
    header("Location: confirm_success.php?status=notfound");
    exit();
}

$row = $result->fetch_assoc();
$item_id_1 = $row['item_id_1'];
$item_id_2 = $row['item_id_2'];

// Step 2: Mark confirmed
$updateStmt = $conn->prepare("UPDATE matched_items SET confirmed = 1 WHERE match_id = ?");
$updateStmt->bind_param("i", $match_id);
$updateStmt->execute();
$updateStmt->close();

// Step 3: Insert into history
$insertStmt = $conn->prepare("
    INSERT INTO history (item_id, matched_item_id, confirmed_at) 
    VALUES (?, ?, NOW()), (?, ?, NOW())
");
$insertStmt->bind_param("iiii", $item_id_1, $item_id_2, $item_id_2, $item_id_1);
$insertStmt->execute();
$insertStmt->close();

// Step 4: Delete from matched_items
$deleteStmt = $conn->prepare("DELETE FROM matched_items WHERE match_id = ?");
$deleteStmt->bind_param("i", $match_id);
$deleteStmt->execute();
$deleteStmt->close();

// ✅ Redirect to confirm success page
header("Location: confirm_success.php?status=success");
exit();
?>
