<?php

include "connection.php";
include "security.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Employees</title>

    <style>
        table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        td,
        th {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        tr:nth-child(even) {
            background-color: #dddddd;
        }
    </style>
</head>

<body>

    <center>
        <h2> Website Administration </h2>
        <table width="60%">
            <tr>
                <td><a href="manageEmployees.php"> Manage Employees </a></td>
                <td><a href="addEmployees.php"> Add Employees </a></td>
                <td><a href="logout.php"> Logout </a></td>
            </tr>
        </table>
    </center>

    <center>
        <h2>Manage Employees</h2>

        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Gender</th>
                <th>Action</th>
            </tr>

            <?php

            $sql = "SELECT * FROM employees_info";
            $result = mysqli_query($con, $sql);

            while ($row = mysqli_fetch_assoc($result)) {

                echo "<tr>";
                echo "<td>" . $row['Name'] . "</td>";
                echo "<td>" . $row['Email'] . "</td>";
                echo "<td>" . $row['Gender'] . "</td>";

                echo "<td><a href= 'delete.php?ID=" . $row['Id'] . "'>Delete</a></td>";
                echo "</tr>";
            }
            ?>

        </table>
    </center>

</body>

</html>