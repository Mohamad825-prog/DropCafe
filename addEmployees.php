<?php

include "connection.php";
include "security.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employees</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        /* Add padding to containers */
        .container {
            padding: 16px;
            background-color: white;
        }

        /* Full-width input fields */
        input[type=text],
        input[type=password] {
            width: 100%;
            padding: 15px;
            margin: 5px 0 22px 0;
            display: inline-block;
            border: none;
            background: #f1f1f1;
        }

        input[type=text]:focus,
        input[type=password]:focus {
            background-color: #ddd;
            outline: none;
        }

        /* Overwrite default styles of hr */
        hr {
            border: 1px solid #f1f1f1;
            margin-bottom: 25px;
        }

        /* Set a style for the submit button */
        .registerbtn {
            background-color: #04AA6D;
            color: white;
            padding: 16px 20px;
            margin: 8px 0;
            border: none;
            cursor: pointer;
            width: 100%;
            opacity: 0.9;
        }

        .registerbtn:hover {
            opacity: 1;
        }

        /* Add a blue text color to links */
        a {
            color: dodgerblue;
        }
    </style>
</head>

<body>
    <center>
        <h2>Website Administration</h2>
        <table width="60%">
            <tr>
                <td><a href="manageEmployees.php"> Manage Employees </a></td>
                <td><a href="addEmployees.php"> Add Employees </a></td>
                <td><a href="logout.php"> Logout </a></td>
            </tr>
        </table>
    </center>

    <form action="addEmployees_action.php" method="post">
        <div class="container">
            <h1>Register</h1>
            <p>Please Fill in this Form to Create an Account</p>
            <hr>

            <label for="name"><b>Name</b></label>
            <input type="text" placeholder="Enter Name" name="name" id="name" required>

            <label for="email"><b>Email</b></label>
            <input type="text" placeholder="Enter Email" name="email" id="email" required>

            <label for="password"><b>Password</b></label>
            <input type="password" placeholder="Enter Password" name="password" id="password" required>

            <label for="gender"><b>Gender</b></label>
            <select name="gender" id="gender">
                <option>Male</option>
                <option>Female</option>
            </select>

            <hr>

            <button type="submit" class="registerbtn">Register</button>
        </div>
    </form>

</body>

</html>