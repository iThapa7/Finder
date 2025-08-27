<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Finder</title>
  <link rel="stylesheet" href="../css/dashboard.css">
  <style>
    .about-container {
        background-color: rgba(255, 255, 255, 0.98);
        padding: 40px 30px;
        max-width: 800px;
        margin: 60px auto;
        border-radius: 16px;
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
        text-align: left;
        color: #333;
        line-height: 1.8;
    }

    .about-container h2 {
        color: #1976d2;
        font-size: 32px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: 700;
    }

    .about-container p {
        font-size: 18px;
        margin-bottom: 16px;
    }

    @media (max-width: 600px) {
        .about-container {
        padding: 25px 20px;
        }

        .about-container h2 {
        font-size: 26px;
        }

        .about-container p {
        font-size: 16px;
        }
    }


    .back-btn {
      text-align: center;
      margin-top: 2rem;
    }

    .back-btn a {
      color: #041e45ff;
      text-decoration: underline;
      font-weight: 500;
    }

    .back-btn a:hover {
      color: #ffffff;
      text-shadow: 0 0 6px rgba(255, 255, 255, 0.4);
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="about-container">
      <h1>About Finder</h1>
      <p>
        <strong>Finder</strong> is a practical tool designed to help people recover lost items or report found ones using smart matching powered by descriptions, images, and location data.
      </p>
      <p>
        We don’t believe in overcomplicating things. Whether you’ve lost something or found something valuable, you should be able to post it in seconds and see potential matches immediately.
      </p>
      <p>
        Our AI model compares both descriptions and images to suggest the most likely matches. Then, it's up to users to review and confirm them. Simple, transparent, and effective.
      </p>
      <p>
        Finder is built to serve real people — no endless forms, no corporate nonsense. Just a fast way to reconnect lost items with their owners.
      </p>

      <div class="back-btn">
        <a href="dashboard.php">← Back to Dashboard</a>
      </div>
    </div>
  </div>
</body>
</html>
