<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];

    // Read from POST, not GET
    $item_id = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
    $matched_item_id = isset($_POST['matched_item_id']) ? (int)$_POST['matched_item_id'] : 0;

    if ($item_id === 0 || $matched_item_id === 0) {
        echo "❌ Missing item information.";
        exit();
    }

    if ($item_id === $matched_item_id) {
        echo "❌ You cannot match an item with itself.";
        exit();
    }

    // Step 1: Validate ownership
    $stmt = $conn->prepare("SELECT * FROM items WHERE item_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $item_id, $user_id);
    $stmt->execute();
    $item_result = $stmt->get_result();

    if ($item_result->num_rows === 0) {
        echo "❌ Item not found or not authorized.";
        exit();
    }

    // Step 2: Insert match
    $stmt = $conn->prepare("INSERT INTO matched_items (item_id_1, item_id_2, matched_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("ii", $item_id, $matched_item_id);
    if (!$stmt->execute()) {
        if ($stmt->errno === 1062) {
            echo "⚠️ This match has already been confirmed.";
        } else {
            echo "❌ Failed to confirm match. Error: " . $stmt->error;
        }
        exit();
    }

    // Step 3: Get the matched item's owner
    $stmt = $conn->prepare("SELECT user_id FROM items WHERE item_id = ?");
    $stmt->bind_param("i", $matched_item_id);
    $stmt->execute();
    $stmt->bind_result($matched_user_id);
    $stmt->fetch();
    $stmt->close();

    if (!$matched_user_id) {
        echo "❌ Could not find the matched item's owner.";
        exit();
    }

    // Step 4: Insert notification for matched user
    $notif_msg = "Someone confirmed a match for your item!";
    $notif_link = "status.php"; // or matched details page
    $notif_stmt = $conn->prepare("INSERT INTO notifications (user_id, message, link) VALUES (?, ?, ?)");
    $notif_stmt->bind_param("iss", $matched_user_id, $notif_msg, $notif_link);
    $notif_stmt->execute();

    // Optional: notify current user too
    $notif_msg_self = "You confirmed a match. Check your status.";
    $notif_stmt2 = $conn->prepare("INSERT INTO notifications (user_id, message, link) VALUES (?, ?, ?)");
    $notif_stmt2->bind_param("iss", $user_id, $notif_msg_self, $notif_link);
    $notif_stmt2->execute();

    // Redirect or return success
    header("Location: confirm_success.php");
    exit();
} else {
    echo "Invalid request method.";
    exit();
}
?>

