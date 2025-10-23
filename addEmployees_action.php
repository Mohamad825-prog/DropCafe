<?php
include "connection.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$gender = $_POST['gender'];

$sql = "INSERT INTO employees_info (name,email,password,gender)
        VALUES('$name','$email','$password','$gender')";

mysqli_query($con, $sql) or die("Error: " . mysqli_error($con));

header("location:adminControlPanel.php");
?>