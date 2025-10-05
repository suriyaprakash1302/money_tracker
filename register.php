<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
     $name=$_POST['uname'];
     $mail=$_POST['mail'];
     $psw=$_POST['psw'];

    date_default_timezone_set('Asia/Kolkata'); // Set timezone to India
    $currentDateTime = date('Y-m-d H:i:s'); // Get current datetime in the format 'YYYY-MM-DD HH:MM:SS'

    $sql = "INSERT INTO `users` (username, email, password, created_at) VALUES ('$name', '$mail','$psw','$currentDateTime')";    

    if ($conn->query($sql) === TRUE) {
        header("location: login.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>