
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data | KAASUplan</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <div class="bg">
      <div class="container">
        <nav class="sidebar" id="sidebar">
          <div class="side-logo">
            <img src="logo1.jpg" alt="" />
            <p>KaasuPlan</p>
          </div>
          <div class="user-greeting"><h3>Welcome, <?php include 'greeting.php'; echo $name; ?>!</h3></div>
          <button id="closeBtn" class="close-btn">✖</button>
          <ul>
            <li><a href="index.php">🏠 Home</a></li>
            <li><a href="data.php">📁 Import Data</a></li>
            <li><a href="tracker_new1.php">📌 Tracker</a></li>
          </ul>
          <a href="logout.php" id="logoutBtn" class="logout-btn">Log Out</a>
        </nav>
        <main class="main">
          <h2 class="dt-head">Data Page</h2>
          <div class="dt-btns">
            <button class="imp-btn" onclick="location.href='import.php'">
              📁 Import Data
            </button>
            <button class="up-btn" onclick="location.href='update.php'">
              📌 Update Data
            </button>
          </div>
        </main>
      </div>
    </div>
  </body>
</html>

<script src="script.js"></script>
