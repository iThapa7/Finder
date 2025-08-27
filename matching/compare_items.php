<?php
// Start the session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Example: simulate user login (optional for authorization)
// $_SESSION['user_id'] = 1; // Uncomment and set based on your auth system

// ✅ Check if matched_item_id is provided via GET
if (isset($_GET['matched_item_id'])) {
    $matchedItemId = $_GET['matched_item_id'];

    // ✅ Optional: Sanitize input
    $matchedItemId = intval($matchedItemId);

    // ✅ Connect to database (update with your DB credentials)
    $conn = new mysqli("localhost", "root", "", "finder");

    // ❌ Check for DB connection error
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // ✅ Fetch item from database
    $stmt = $conn->prepare("SELECT * FROM matched_items WHERE id = ?");
    $stmt->bind_param("i", $matchedItemId);
    $stmt->execute();
    $result = $stmt->get_result();

    // ✅ Check if item exists
    if ($result->num_rows > 0) {
        $item = $result->fetch_assoc();

        // ✅ (Optional) Check if the user is authorized to confirm this match
        // Example: check if $_SESSION['user_id'] matches item's owner
        // if ($item['user_id'] != $_SESSION['user_id']) {
        //     echo "❌ You are not authorized to confirm this match.";
        //     exit;
        // }

        // ✅ Confirm the match (example: update status)
        $updateStmt = $conn->prepare("UPDATE matched_items SET confirmed = 1 WHERE id = ?");
        $updateStmt->bind_param("i", $matchedItemId);
        $updateStmt->execute();

        echo "✅ Match confirmed successfully!";
    } else {
        echo "❌ Item not found or not authorized.";
    }

    $stmt->close();
    $conn->close();

} else {
    // ❌ matched_item_id was not provided in URL
    echo "❌ Item not found or not authorized.";
}
?>
