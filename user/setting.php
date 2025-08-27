<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Settings</title>
  <link rel="stylesheet" href="../css/dashboard.css">
  <style>
    body { font-family: Arial, sans-serif; background:#f0f0f0; }
    .settings-container {
      max-width: 900px;
      margin: 40px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      display: flex;
      overflow: hidden;
    }
    .sidebar {
      width: 220px;
      background: #007bff;
      color: white;
      display: flex;
      flex-direction: column;
    }
    .sidebar button {
      padding: 15px;
      border: none;
      background: none;
      color: white;
      text-align: left;
      cursor: pointer;
      font-size: 16px;
      border-bottom: 1px solid rgba(255,255,255,0.2);
    }
    .sidebar button:hover, .sidebar button.active {
      background: #0056b3;
    }
    .content {
      flex: 1;
      padding: 25px;
    }
    .tab-content { display: none; }
    .tab-content.active { display: block; }
  </style>
</head>
<body>
  <div class="settings-container">
    <!-- Sidebar Tabs -->
    <div class="sidebar">
      <button class="tab-btn active" data-tab="privacy">🔒 Privacy</button>
      <button class="tab-btn" data-tab="history">📜 History</button>
      <button class="tab-btn" data-tab="backup">💾 Backup</button>
      <button class="tab-btn" data-tab="themes">🎨 Themes</button>
      <button class="tab-btn" data-tab="fonts">✍️ Fonts</button>
      <button class="tab-btn" data-tab="photos">🖼️ Photos</button>
    </div>

    <!-- Content Area -->
    <div class="content">
      <div id="privacy" class="tab-content active">
        <h2>Privacy Settings</h2>
        <p>Manage who can see your items and notifications.</p>
        <label><input type="checkbox"> Allow others to see my lost items</label><br>
        <label><input type="checkbox"> Allow email notifications</label><br>
        <label><input type="checkbox"> Allow match suggestions</label>
      </div>

      <div id="history" class="tab-content">
        <h2>History</h2>
        <p>View your full activity history.</p>
        <a href="../user/history.php" target="_blank">Open History Page</a>
      </div>

      <div id="backup" class="tab-content">
        <h2>Backup & Export</h2>
        <p>Download a backup of your account data.</p>
        <button>Download as CSV</button>
        <button>Download as JSON</button>
      </div>

      <div id="themes" class="tab-content">
        <h2>Choose Theme</h2>
        <button onclick="setTheme('light')">🌞 Light</button>
        <button onclick="setTheme('dark')">🌙 Dark</button>
      </div>

      <div id="fonts" class="tab-content">
        <h2>Font Settings</h2>
        <label>Choose Font:</label>
        <select onchange="document.body.style.fontFamily=this.value">
          <option value="Arial">Arial</option>
          <option value="Verdana">Verdana</option>
          <option value="Tahoma">Tahoma</option>
          <option value="Georgia">Georgia</option>
        </select>
      </div>

      <div id="photos" class="tab-content">
        <h2>Photos</h2>
        <p>Manage uploaded photos.</p>
        <button>View Uploaded Photos</button>
        <button>Delete All Photos</button>
      </div>
    </div>
  </div>

  <script>
    // Tab switching
    const tabBtns = document.querySelectorAll(".tab-btn");
    const tabContents = document.querySelectorAll(".tab-content");

    tabBtns.forEach(btn => {
      btn.addEventListener("click", () => {
        tabBtns.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");

        tabContents.forEach(c => c.classList.remove("active"));
        document.getElementById(btn.dataset.tab).classList.add("active");
      });
    });

    // Theme switcher
    function setTheme(mode) {
      if (mode === "dark") {
        document.body.style.background = "#222";
        document.body.style.color = "white";
      } else {
        document.body.style.background = "#f0f0f0";
        document.body.style.color = "black";
      }
    }
  </script>
</body>
</html>
