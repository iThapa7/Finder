<?php
session_start();
include '../includes/db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Found Page</title> 
  <link rel="stylesheet" href="../css/found.css">
</head>
<body>
  <div class="container">
    <h2>Report Found Item</h2>
    <form action="../items/confirm.php" method="post" enctype="multipart/form-data">
      <input type="hidden" name="origin" value="foundpage">
      <input type="hidden" name="type" value="found">

      <label for="image">Upload Pic:</label>
      <input type="file" id="image" name="image" accept="image/*" required>

      <label for="description">Description <span>*</span></label>
      <textarea id="description" name="description" required></textarea>

      <label for="date">Date</label>
      <input type="date" id="date" name="date">

      <label for="location">Location</label>
      <input type="text" id="location" name="location">

      <label for="contact">Contact <span>*</span></label>
      <input type="text" id="contact" name="contact" required>

      <button type="submit">Continue</button>
    </form>
  </div>
</body>
</html>

