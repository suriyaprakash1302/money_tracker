<?php
session_start();
include 'config.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email=$_SESSION['email'];

$gname="SELECT username FROM users where email='$email'";
$res=mysqli_query($conn,$gname);

if($row=mysqli_fetch_assoc($res)){
  $name=$row['username'];
}
?>