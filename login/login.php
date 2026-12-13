

<?php

session_start();

include("../db.php");

$email = "";
$password = "";
$error = "";

if (isset($_SESSION["error"])) {
    $error = $_SESSION["error"];
    unset($_SESSION["error"]);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  

    $email = $_POST["email"];
    $password = $_POST["password"];

    if (empty($email)) {

        $_SESSION["error"] = "Enter Email";
        header("Location: login.php");
        exit;

    } else if (empty($password)) {

        $_SESSION["error"] = "Enter Password";
        header("Location: login.php");
        exit;

    } else {

        $sql = "SELECT * FROM account
                WHERE email='$email'";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {

            $row = mysqli_fetch_assoc($result);

            if (password_verify($password, $row["pass"])) {

                $_SESSION["email"] = $row["email"];
                echo "Password matched. Login successful.";
                header("Location: ../customer/customer.php");
                exit;

            } else {
              

                $_SESSION["error"] = "Invalid Email or Password";
                header("Location: login.php");
                exit;
            }

        } else {

            $_SESSION["error"] = "Invalid Email or Password";
            header("Location: login.php");
            exit;
        }
    }
}

?>


















<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Vehicle Fuel Management System - Login</title>
    <link rel="stylesheet" href="login.css" />
  </head>
  <body>
    <div class="login-container">
      <div class="login-box">
        <div class="login-header">
          <h1>Vehicle Fuel</h1>
          <p>Management System</p>
        </div>

        <form id="loginForm" method="POST" action="login.php">
          <label for="email">Email</label>
          <input
            type="email"
            id="email"
            name ="email"
            placeholder="Enter Your Email"
            required
          />

          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            required
          />

          <button type="submit">Login</button>

          <p id="loginMessage"><?php echo $error ?></p>
        </form>

      </div>
    </div>

    <script src="login.js"></script>
  </body>
</html>