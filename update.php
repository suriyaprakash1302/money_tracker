<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Update Expenses | KAASUplan</title>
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
          <ul>
            <li><a href="index.php">🏠 Home</a></li>
            <li><a href="data.php">📁 Import Data</a></li>
            <li><a href="tracker_new1.php">📌 Tracker</a></li>
          </ul>
          <a href="logout.php" id="logoutBtn" class="logout-btn">Log Out</a>
        </nav>
        <main class="main">
          <h2>Update Expenses</h2>
          <form id="updateForm" method="post" action="user_up.php">
            <div id="expensesContainer"></div>
            <label>Expense Name:</label>
        <input type="text" name="expenseName" required />
        <label>Expense Date:</label>
        <input type="date" name="expenseDate" min="0" required />
        <label>Expense Amount:</label>
        <input type="number" name="expenseAmount" min="0" required />
        <hr />
        <br><br>
            <button type="submit">Submit</button>
          </form>
        </main>
      </div>
    </div>
    
  </body>
</html>
