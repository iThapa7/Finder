<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

$sql = "SELECT * FROM items WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Finder Dashboard</title>
  <link rel="stylesheet" href="../css/dashboard.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"> 
  <style>
    /* Top header bar */
    .header-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: linear-gradient(135deg, #4facfe, #00f2fe);
      color: white;
      padding: 20px 32px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    .header-bar .welcome {
      font-size: 16px;
      font-weight: 500;
    }
    .header-bar nav {
      display: flex;
      gap: 20px;
    }
    .header-bar nav a {
      color: white;
      text-decoration: none;
      font-size: 15px;
      transition: color 0.3s;
    }
    .header-bar nav a:hover {
      color: #ffc107;
    }
    .header-bar .actions {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    .header-bar .actions i {
      cursor: pointer;
      font-size: 18px;
    }
  </style>
</head>
<body>
  <div class="dashboard-container">

    <!-- Top Header -->
  <div class="header-bar">
  <div class="welcome">Hello, <?php echo htmlspecialchars($name); ?>! 👋</div>
  <nav>
    <a href="about.php"><i class="fas fa-info-circle"></i> About</a>
    <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
    <a href="help.php"><i class="fas fa-question-circle"></i> Help</a>
    <a href="setting.php"><i class="fas fa-cog"></i> Settings</a>
    <a href="../notifications/notification.php"><i class="fas fa-bell"></i> Notifications</a>
    <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </nav>
</div>


    <!-- Logo + Welcome Section -->
    <div class="main-center">
      <div class="logo-area">
        <img src="../assets/logo.png" class="logo" alt="Finder Logo">
      </div>

      <p class="description">
        Welcome to Finder!
        Lost something? Found something? You're in the right place.
        If you've misplaced a valuable item, simply report it here — someone might already have it!
        If you’ve found something that seems important, share the details so the rightful owner can find it.
        Finder is where people come together to reunite lost items with their owners.
        Let’s help each other and bring things back where they belong.
      </p>

      <div class="actions">
        <button onclick="location.href='../items/lostpage.php'">Lost Page</button>
        <button onclick="location.href='../items/foundpage.php'">Found Page</button>
      </div>
    </div>

    <!-- Bottom Nav -->
    <div class="bottom-nav">
      <button onclick="location.href='dashboard.php'"><i class="fas fa-home"></i><span>Home</span></button>
      <button onclick="location.href='../feedback/feedback.php'">
        <i class="fas fa-chart-bar"></i>
        <span>Feedback & Rating</span>
      </button>
      <button onclick="location.href='status.php'"><i class="fas fa-info-circle"></i><span>Status</span></button>
      <button onclick="location.href='my_items.php'"><i class="fas fa-box"></i><span>My Items</span></button>
    </div>

  </div>
</body>
</html>

