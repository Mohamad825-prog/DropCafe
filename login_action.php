<?php
session_start();
include "connection.php";

if(isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE email='$email' AND password='$password'";
    $result = mysqli_query($con,$sql);

    if(!$result) {
        die("Query Failed: " .mysqli_error($con));
    }

    if(mysqli_num_rows($result) == 1) {
        $_SESSION['email'] = $email;
        header("Location: adminControlPanel.php");
        exit();
    } else {
        $_SESSION['login_error'] = "Admin Only";
        header("Location: login.php");
        exit();
    }
} else {
    $_SESSION['login_error'] = "Enter email and password";
    header("Location: login.php");
    exit();
}
?>