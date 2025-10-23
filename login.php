<?php
session_start();
if (isset($_SESSION['email'])) {
    header('Location: adminControlPanel.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <style>
        /* General body styling */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: black;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Container for the login form */
        .container {
            background-color: orange;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        /* Headings */
        h1 {
            text-align: center;
            color: #333;
        }

        /* Labels */
        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
            color: #444;
        }

        /* Input fields */
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 16px;
        }

        /* Button */
        .loginbtn {
            width: 100%;
            padding: 12px;
            background-color: red;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            margin-top: 20px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        /* Responsive adjustments for the login form itself */
        @media screen and (max-width: 600px) {

            /* Adjust breakpoint as needed */
            .container {
                margin-left: 20px;
                /* Add some side padding on very small screens */
                margin-right: 20px;
                padding: 20px 25px;
                /* Slightly reduce padding */
            }
        }

        @media screen and (max-width: 400px) {
            .container {
                margin-left: 10px;
                margin-right: 10px;
                padding: 15px 20px;
            }

            h1 {
                font-size: 1.8rem;
                /* Make heading slightly smaller */
            }

            input[type="text"],
            input[type="password"],
            .loginbtn {
                padding: 10px 12px;
                /* Slightly reduce input/button padding */
                font-size: 14px;
                /* Slightly reduce font size */
            }
        }
    </style>
</head>

<body>
    <form action="login_action.php" method="post">

        <div class="container">
            <h1>Admin Login</h1>
            <hr>

            <label for="email"><b>Email</b></label>
            <input type="text" placeholder="Enter Email" name="email" id="email" required>

            <label for="password"><b>Password</b></label>
            <input type="password" placeholder="Enter Password" name="password" id="password" required>

            <hr>

            <button type="submit" class="loginbtn">Login</button>

            <?php

            if (isset($_GET['error']))
                echo " Wrong Email or Password!! ";

            ?>
        </div>

    </form>
</body>

</html>