<?php

session_start();
include("config.php");

$email = $_POST['email'];
$pass = $_POST['password'];

$sql = "SELECT * FROM users WHERE email = '$email' AND password = '$pass'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $_SESSION['email'] = $email;
    $_SESSION['user_id'] = $row['id']; // Store user ID in session
    header("Location: index.php"); // Redirect to dashboard or home
    exit();
} else {
    echo "Invalid email or password!";
}

$conn->close();

?>