<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $userId = $_SESSION['user_id'];
    $age=$_POST['age'];
    $con=$_POST['contact'];
    $salary=$_POST['salary'];
    $ms=$_POST['maritalStatus'];
    $ht=$_POST['houseType'];
    $ramt=$_POST['rentalAmount'];
    $rdt=$_POST['rentalDate'];
    $emi=$_POST['hasEmi'];
    $emiName=$_POST['emiName'];
    $emiamt=$_POST['emiAmount'];
    $emiSdt=$_POST['emiStartDate'];
    $emiEdt=$_POST['emiEndDate'];
    $emidt=$_POST['emiDate'];

    //mobile number duplication
    $num = "SELECT * FROM `user_import` WHERE mobile = '$con'";
$result = $conn->query($num);

if ($result->num_rows > 0) {
    // Mobile already exists
    echo "<script>alert('Mobile number already exists!'); window.history.back();</script>";
} else{ 

    $sql="INSERT INTO `user_import`(userId,age,mobile,salary,maritalStatus,houseType,rentDate,rentAmount,emi,emiName,emiAmount,emiStartDate,emiEndDate,emiDueDate)
    values('$userId','$age','$con','$salary','$ms','$ht','$rdt','$ramt','$emi','$emiName','$emiamt','$emiSdt','$emiEdt','$emidt')";

    if ($conn->query($sql) === TRUE) {
        //echo $sql;
        header('location:data.php');
         exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
    $conn->close();
}
?>