<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Lost Page</title> 
  <link rel="stylesheet" href="../css/lost.css">
</head>
<body>
  <div class="container">
    <h2>Report Lost Item</h2>

    <form action="confirm.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="type" value="lost">
      <input type="hidden" name="origin" value="lostpage">

      <label for="image">Upload Image (optional):</label>
      <input type="file" id="image" name="image" accept="image/*">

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




