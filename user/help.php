<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Help - Finder App</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 30px;
      background-color: #f5f5f5;
    }
    .container {
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      max-width: 800px;
      margin: auto;
    }
    h2 {
      color: #333;
      margin-top: 0;
    }
    h3 {
      color: #444;
      margin-top: 30px;
    }
    p {
      line-height: 1.6;
      color: #555;
    }
    ul {
      margin-left: 20px;
      color: #555;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Help & Support</h2>

  <p>Welcome to the <strong>Finder App</strong>. This platform helps users report lost or found items and uses AI to suggest possible matches.</p>

  <h3>🧭 How to Report a Lost Item</h3>
  <ul>
    <li>Go to <strong>Lost Page</strong>.</li>
    <li>Fill out the description, location, date, and your contact information.</li>
    <li>Image upload is optional but recommended.</li>
  </ul>

  <h3>🕵️ How to Report a Found Item</h3>
  <ul>
    <li>Go to <strong>Found Page</strong>.</li>
    <li>Upload a photo of the found item (required).</li>
    <li>Describe it briefly, mention where and when you found it, and provide your contact info.</li>
  </ul>

  <h3>🤖 How Matching Works</h3>
  <ul>
    <li>The system compares lost and found items using AI (text and image similarity).</li>
    <li>Matches are suggested based on description, image, date, and location.</li>
    <li>You can view matches in the <strong>Status</strong> section and confirm if correct.</li>
  </ul>

  <h3>📋 Status & History</h3>
  <ul>
    <li><strong>Status</strong> shows active matched items waiting for user confirmation.</li>
    <li><strong>History</strong> stores past confirmed matches or archived items.</li>
  </ul>

  <div class="contact-section">
  <h3>📞 Contact & Support</h3>
  <p>If you need help, contact us at <strong>support@finderapp.com</strong> or use the contact form (coming soon).</p>

  <!-- AI Help Bot Starts Here -->
  <div id="chat-bot" style="margin-top: 20px;">
    <h4>🤖 Ask the Help Bot</h4>
    <textarea id="userQuestion" placeholder="Type your question here..."></textarea>
    <button id="askBtn" onclick="askBot()">Ask</button>
    <div id="botResponse"></div>
  </div>
</div>

<style>
#chat-bot {
  width: 100%;
  max-width: 400px;
  background: #f9f9f9;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  padding: 15px;
  font-family: sans-serif;
}

#chat-bot h4 {
  margin: 0 0 10px;
  font-size: 16px;
  color: #333;
}

#userQuestion {
  width: 100%;
  height: 60px;
  padding: 8px;
  border-radius: 6px;
  border: 1px solid #ccc;
  resize: none;
}

#askBtn {
  background-color: #007bff;
  color: white;
  border: none;
  margin-top: 10px;
  padding: 6px 12px;
  border-radius: 5px;
  cursor: pointer;
  float: right;
}

#botResponse {
  margin-top: 15px;
  font-size: 14px;
  color: #444;
  clear: both;
}
</style>

<script>
function askBot() {
    const question = document.getElementById('userQuestion').value;

    fetch('../ai/help_bot.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'question=' + encodeURIComponent(question)
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('botResponse').innerText = data.response;
    })
    .catch(err => {
        document.getElementById('botResponse').innerText = "Sorry, I couldn't respond.";
    });
}
</script>

  
</div>

</body>
</html>
