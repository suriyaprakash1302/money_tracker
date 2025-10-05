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

// Selected month (default current month)
$selectedMonth = isset($_GET['month']) ? $_GET['month'] : date("Y-m");

// Income (salary)
$sql_sal = "SELECT salary FROM user_import WHERE userId = '$userId' LIMIT 1";
$stmt = mysqli_query($conn, $sql_sal);
$sal = 0;
if ($row = mysqli_fetch_assoc($stmt)) {
    $sal = $row['salary'];
}


// --- RENT ---
$currentMonth = date("Y-m");

$sql_rent = "SELECT rentAmount, rentDate, houseType 
             FROM user_import 
             WHERE userId='$userId' AND rentAmount IS NOT NULL";
$res_rent = mysqli_query($conn, $sql_rent);

if ($res_rent && mysqli_num_rows($res_rent) > 0) {
    while ($rent = mysqli_fetch_assoc($res_rent)) {
        $rentDate  = date("Y-m", strtotime($rent['rentDate']));
        $rentName  = "Rent - {$rent['houseType']}";

        if ($currentMonth >= $rentDate) {
            // Check if rent already added for this month
            $checkRent = "SELECT 1 FROM user_expense 
                          WHERE userId='$userId' 
                            AND expenseName='$rentName' 
                            AND DATE_FORMAT(expenseDate,'%Y-%m')='$currentMonth'";
            $resCheck = mysqli_query($conn, $checkRent);

            if ($resCheck && mysqli_num_rows($resCheck) == 0) {
                $insertRent = "INSERT INTO user_expense (userId, expenseName, expenseAmount, expenseDate)
                               VALUES ('$userId', '$rentName', '{$rent['rentAmount']}', '{$currentMonth}-01')";
                mysqli_query($conn, $insertRent);
            }
        }
    }
}


// --- EMI ---
$sql_emi = "SELECT emiName, emiAmount, emiDueDate, emiEndDate 
            FROM user_import 
            WHERE userId='$userId' AND emiAmount IS NOT NULL";
$res_emi = mysqli_query($conn, $sql_emi);
while ($emi = mysqli_fetch_assoc($res_emi)) {
    $dueMonth = date("Y-m", strtotime($emi['emiDueDate']));
    $endDate = $emi['emiEndDate'] ? date("Y-m", strtotime($emi['emiEndDate'])) : null;

    if ($currentMonth >= $dueMonth && (!$endDate || $currentMonth <= $endDate)) {
        // Check if EMI already added for this month
        $checkEmi = "SELECT 1 FROM user_expense 
                     WHERE userId='$userId' 
                       AND expenseName='{$emi['emiName']}' 
                       AND DATE_FORMAT(expenseDate,'%Y-%m')='$currentMonth'";
        $resCheck = mysqli_query($conn, $checkEmi);
        if (mysqli_num_rows($resCheck) == 0) {
            $insertEmi = "INSERT INTO user_expense (userId, expenseName, expenseAmount, expenseDate)
                          VALUES ('$userId', '{$emi['emiName']}', '{$emi['emiAmount']}', NOW())";
            mysqli_query($conn, $insertEmi);
        }
    }
}


// Query all expenses for selected month
$sql_all = "
    SELECT expenseName, expenseAmount, expenseDate 
    FROM user_expense 
    WHERE userId = '$userId' 
      AND DATE_FORMAT(expenseDate, '%Y-%m') = '$selectedMonth'
    
    UNION ALL
    
    SELECT houseType AS expenseName, rentAmount AS expenseAmount, rentDate AS expenseDate
    FROM user_import
    WHERE userId = '$userId' 
      AND rentAmount IS NOT NULL
      AND DATE_FORMAT(rentDate, '%Y-%m') = '$selectedMonth'
    
    UNION ALL
    
    SELECT emiName AS expenseName, emiAmount AS expenseAmount, emiDueDate AS expenseDate
    FROM user_import
    WHERE userId = '$userId' 
      AND emiAmount IS NOT NULL
      AND DATE_FORMAT(emiDueDate, '%Y-%m') = '$selectedMonth'
    ORDER BY expenseDate ASC
";

$result_all = $conn->query($sql_all);

// Collect expenses
$expenses = [];
if ($result_all->num_rows > 0) {
    while ($row = $result_all->fetch_assoc()) {
        $expenses[] = $row;
    }
}

$total_expense = 0;
foreach ($expenses as $exp) {
    $total_expense += $exp['expenseAmount'];
}
$balance = $sal - $total_expense;

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tracker | KAASUplan</title>
    <link rel="stylesheet" href="styles.css" />
    <style>
        table {
            border-collapse: collapse;
            background-color: #f9f9f9;
            width: 60%;
            margin: 30px auto;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            text-align: center;
            background-color: #f4b084;
        }
        tr { height: 20px; }
        .filter-form {
            text-align: center;
            margin: 20px 0;
        }
        .filter-form input {
            padding: 5px;
            margin: 0 5px;
        }
        .filter-form button {
            padding: 5px 10px;
            background-color: rgb(252, 116, 116);
            border: none;
            cursor: pointer;
        }
        h2 { text-align: center; margin-top: 40px; }
    </style>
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
                <li><a href="tracker_new1.php">📌 Tracker</a></li>
            </ul>
            <a href="logout.php" id="logoutBtn" class="logout-btn">Log Out</a>
        </nav>

        <!-- Month Filter Form -->
        <form method="GET" class="filter-form" style="width:250px;height:150px; margin:auto; margin-left: 250px;">
            <label>Select Month: 
                <input type="month" name="month" value="<?php echo $selectedMonth; ?>">
            </label>
            <button type="submit" style="margin-left:0px">GET</button>
        </form>

        <table>
            <tr><th colspan="3"><?php echo date("F Y", strtotime($selectedMonth . "-01")); ?></th></tr>
            <tr><th colspan="3">Income : <?php echo number_format($sal, 2); ?>/-</th></tr>
            <tr><th colspan="3">Balance : <?php echo number_format($balance, 2); ?>/-</th></tr>
            <tr>
                <th>Expense Name</th>
                <th>Amount</th>
                <th>Date</th>
            </tr>
            <?php if (!empty($expenses)): ?>
                <?php foreach ($expenses as $expense): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($expense['expenseName']); ?></td>
                        <td><?php echo number_format($expense['expenseAmount'], 2); ?></td>
                        <td><?php echo htmlspecialchars($expense['expenseDate']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" style="text-align:center;">No expenses found for this month.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>
</body>
</html>
