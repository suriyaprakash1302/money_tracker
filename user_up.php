<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $userId = $_SESSION['user_id'];
    $exp=$_POST['expenseName'];
    $expdt=$_POST['expenseDate'];
    $expamt=$_POST['expenseAmount'];

    $sql="INSERT INTO `user_expense`(userId,expenseName,expenseDate,expenseAmount)values('$userId','$exp','$expdt','$expamt')";

    if ($conn->query($sql) === TRUE) {
         header('location:data.php');
         exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}


?>