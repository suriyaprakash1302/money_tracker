<?php
session_start();
include 'config.php';

// Get logged-in user's ID
$userId = $_SESSION['user_id'];

// Fetch username
$email = $_SESSION['email'];
$gname = "SELECT username FROM users WHERE email='$email'";
$res = mysqli_query($conn, $gname);

if ($row = mysqli_fetch_assoc($res)) {
    $name = $row['username'];
}

// Detect current month (YYYY-MM)
$currentMonth = date("Y-m");

// Get salary (considered as monthly income)
$sql_sal = "SELECT salary FROM user_import WHERE userId = '$userId' LIMIT 1";
$stmt = mysqli_query($conn, $sql_sal);
$sal = 0;
if ($row = mysqli_fetch_assoc($stmt)) {
    $sal = $row['salary'];
}

// Expenses (only current month)
$sql_expense = "SELECT expenseAmount 
                FROM user_expense 
                WHERE userId = '$userId'
                  AND DATE_FORMAT(expenseDate, '%Y-%m') = '$currentMonth'";

$sql_rent_emi = "SELECT rentAmount AS expenseAmount
                 FROM user_import
                 WHERE userId = '$userId'
                   AND rentAmount IS NOT NULL
                   AND DATE_FORMAT(rentDate, '%Y-%m') = '$currentMonth'";

$sql_emi = "SELECT emiAmount AS expenseAmount
            FROM user_import
            WHERE userId = '$userId'
              AND emiAmount IS NOT NULL
              AND DATE_FORMAT(emiDueDate, '%Y-%m') = '$currentMonth'";

$total_expense = 0;

// user_expense
$result_expense = $conn->query($sql_expense);
if ($result_expense && $result_expense->num_rows > 0) {
    while ($row = $result_expense->fetch_assoc()) {
        $total_expense += $row['expenseAmount'];
    }
}

// rent
$result_rent_emi = $conn->query($sql_rent_emi);
if ($result_rent_emi && $result_rent_emi->num_rows > 0) {
    while ($row = $result_rent_emi->fetch_assoc()) {
        $total_expense += $row['expenseAmount'];
    }
}

// emi
$result_emi = $conn->query($sql_emi);
if ($result_emi && $result_emi->num_rows > 0) {
    while ($row = $result_emi->fetch_assoc()) {
        $total_expense += $row['expenseAmount'];
    }
}

$conn->close();

// Balance
$balance = $sal - $total_expense;

// Balance color (warning if <25% of income left)
$balanceColor = ($balance < ($sal * 0.25)) ? "yellow" : "green";
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Home | KAASUplan</title>
    <link rel="stylesheet" href="styles.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  </head>
  <body>
    <div class="bg">
      <div class="container">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
          <div class="side-logo">
            <img src="logo1.jpg" alt="" />
            <p>KaasuPlan</p>
          </div>
          <div class="user-greeting"><h3>Welcome, <?php echo $name; ?>!</h3></div>
          <button id="closeBtn" class="close-btn">✖</button>
          <ul>
            <li><a href="index.php">🏠 Home</a></li>
            <li><a href="data.php">📁 Import Data</a></li>
            <li><a href="track_try.php">📌 Tracker</a></li>
          </ul>
          <a href="logout.php" id="logoutBtn" class="logout-btn">Log Out</a>
        </nav>
        <!-- Main Content -->
        <main class="main">
          <section>
             <h2>Welcome!</h2><br>
            <div style="width:500px; height:500px; margin:auto;">
              <canvas id="myChart" ></canvas>
            </div>
          </section>
        </main>
      </div>
    </div>
  </body>
</html>


<script src="script.js"></script>


<script>
        const ctx = document.getElementById('myChart').getContext('2d');
        const myChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Expenses', 'Balance'],
                datasets: [{
                    data: [
                        <?php echo $total_expense; ?>, 
                        <?php echo $balance; ?>
                    ],
                    backgroundColor: [
                        'red',   // Expenses
                        '<?php echo $balanceColor; ?>' // Balance
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    title: {
                        display: true,
                        text: 'Available Balance'
                    }
                }
            }
        });
    </script>




