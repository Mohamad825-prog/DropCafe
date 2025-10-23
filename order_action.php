<?php
session_start();
include 'connection.php';

$name = $_POST['name'];
$number = $_POST['number'];
$address = $_POST['address'];
$date = $_POST['date'];
$special = $_POST['special'];

$sql = "INSERT INTO orders (name, phone_number, address, `date`, special_requests)
        VALUES ('$name', '$number', '$address', '$date', '$special')";

mysqli_query($con, $sql) or die("Error: " . mysqli_error($con));

header("Location: index.php");
?>