<?php
include "connection.php";

$mID = $_GET['ID'];
$sql = "DELETE FROM employees_info WHERE id=$mID";
mysqli_query($con, $sql);

header("location:manageEmployees.php");
?>
