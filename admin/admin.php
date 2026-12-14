<?php
session_start();

if (!isset($_SESSION["email"])) {
  header("Location: ../login/login.php");
  exit();
}

include("../db.php");

$email = $_SESSION["email"];

// Cookie (7 days)
setcookie("user_email", $email, time() + (86400 * 60), "/");
$cookieEmail = $_COOKIE["user_email"] ?? $email;

// Ensure admin tables exist in un1
mysqli_query(
  $conn,
  "CREATE TABLE IF NOT EXISTS managers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    pass VARCHAR(255) NOT NULL
  )"
);

mysqli_query(
  $conn,
  "CREATE TABLE IF NOT EXISTS fuel_stock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fueltype VARCHAR(100) NOT NULL UNIQUE,
    quantity DECIMAL(10,2) NOT NULL DEFAULT 0,
    price DECIMAL(10,2) NOT NULL DEFAULT 0
  )"
);

// Add Manager variables
$managerUsername = "";
$managerPassword = "";

$managerUsernameError = "";
$managerPasswordError = "";
$addManagerMessage = "";

// Fuel Types & Prices variables
$fuelName = "";
$fuelPrice = "";

$fuelNameError = "";
$fuelPriceError = "";
$fuelTypeMessage = "";

// CHECK WHICH FORM IS SUBMITTED

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $formType = $_POST["formType"] ?? "";

  
  // 1. ADD MANAGER FORM
 

  if ($formType == "addManager") {

    $managerUsername = trim($_POST["managerUsername"] ?? "");
    $managerPassword = $_POST["managerPassword"] ?? "";

    if (empty($managerUsername)) {
      $managerUsernameError = "Enter manager username";
    }

    if (empty($managerPassword)) {
      $managerPasswordError = "Enter manager password";
    } elseif (strlen($managerPassword) < 6) {
      $managerPasswordError = "Password must be at least 6 characters";
    }

    if ($managerUsernameError == "" && $managerPasswordError == "") {

      $safeUsername = mysqli_real_escape_string($conn, $managerUsername);
      $checkSql = "SELECT id FROM managers WHERE username='$safeUsername'";
      $checkResult = mysqli_query($conn, $checkSql);

      if ($checkResult && mysqli_num_rows($checkResult) > 0) {
        $addManagerMessage = "Manager username already exists";
      } else {
        $hashedPassword = password_hash($managerPassword, PASSWORD_DEFAULT);
        $safePass = mysqli_real_escape_string($conn, $hashedPassword);

        $sql = "INSERT INTO managers(username, pass) VALUES('$safeUsername', '$safePass')";

        if (mysqli_query($conn, $sql)) {
          $addManagerMessage = "Manager added successfully.";
        } else {
          $addManagerMessage = "Internal Server Error";
        }
      }

    } else {
      $addManagerMessage = "Fill fields correctly and try again";
    }

  }

  
  // 2. FUEL TYPES & PRICES FORM
  

  elseif ($formType == "fuelType") {

    $fuelName = trim($_POST["fuelName"] ?? "");
    $fuelPrice = $_POST["fuelPrice"] ?? "";

    if (empty($fuelName)) {
      $fuelNameError = "Enter fuel type";
    }

    if ($fuelPrice === "" || !is_numeric($fuelPrice) || floatval($fuelPrice) < 0) {
      $fuelPriceError = "Enter valid price per liter";
    }

    if ($fuelNameError == "" && $fuelPriceError == "") {

      $safeFuelName = mysqli_real_escape_string($conn, $fuelName);
      $safeFuelPrice = floatval($fuelPrice);

      $checkFuelSql = "SELECT id FROM fuel_stock WHERE fueltype='$safeFuelName'";
      $checkFuelResult = mysqli_query($conn, $checkFuelSql);

      if ($checkFuelResult && mysqli_num_rows($checkFuelResult) > 0) {
        $sql = "UPDATE fuel_stock SET price='$safeFuelPrice' WHERE fueltype='$safeFuelName'";
      } else {
        $sql = "INSERT INTO fuel_stock(fueltype, quantity, price) VALUES('$safeFuelName', 0, '$safeFuelPrice')";
      }

      if (mysqli_query($conn, $sql)) {
        $fuelTypeMessage = "Fuel type saved successfully.";
      } else {
        $fuelTypeMessage = "Internal Server Error";
      }

    } else {
      $fuelTypeMessage = "Fill fields correctly and try again";
    }

  }

}


// 3. DASHBOARD COUNTS


$accountResult = mysqli_query($conn, "SELECT email FROM account");
$accountCount = $accountResult ? mysqli_num_rows($accountResult) : 0;

$managerResult = mysqli_query($conn, "SELECT id FROM managers");
$managerCount = $managerResult ? mysqli_num_rows($managerResult) : 0;

$totalUsersCount = $accountCount + $managerCount;

$transactionsResult = mysqli_query($conn, "SELECT * FROM ticket ORDER BY id DESC");
$totalTransactionsCount = $transactionsResult ? mysqli_num_rows($transactionsResult) : 0;


// 4. CUSTOMER COMPLAINTS


$complaintsResult = mysqli_query($conn, "SELECT * FROM complaints ORDER BY id DESC");
$totalComplaintsCount = $complaintsResult ? mysqli_num_rows($complaintsResult) : 0;


// 5. FUEL TYPES LIST


$fuelTypesResult = mysqli_query($conn, "SELECT * FROM fuel_stock ORDER BY fueltype ASC");

?>

<!doctype html>
<html>

  <head>
    <title>Pump Station Admin Panel</title>
    <script src="admin.js" defer></script>
    <link rel="stylesheet" href="admin.css" />
  </head>

  <body>
 <header>
      <h1>Pump Station Admin Panel</h1>
    </header>
      <div id="adminSidebar">
      <div id="adminNavigation">
        <button id="dashboardButton" type="button">Dashboard</button>
        <button id="addManagerButton" type="button">Add Manager</button>
        <button id="complaintsButton" type="button">Complaints</button>
        <button id="fuelTypesButton" type="button">Fuel Types &amp; Prices</button>
        <button id="transactionMonitorButton" type="button">Transaction Monitor</button>
      </div>

      <a href="../logout.php">
        <button id="logoutBtn" type="button">Logout</button>
      </a>
    </div>

    <div class="main-content">

      <!-- DASHBOARD -->

      <section id="dashboard">
        <h2>Dashboard</h2>

        <p>Logged in as: <?php echo htmlspecialchars($cookieEmail); ?></p>

        <div class="ticket-counter">
          <h3>Total Users</h3>
          <h1 id="totalUsers"><?php echo $totalUsersCount; ?></h1>
        </div>

        <div class="ticket-counter">
          <h3>Total Transactions</h3>
          <h1 id="totalTransactions"><?php echo $totalTransactionsCount; ?></h1>
        </div>
      </section>

      <!-- ADD MANAGER -->

      <section id="add-manager" hidden>
        <h2>Add Manager</h2>

        <form id="addManagerForm" method="POST">

          <input type="hidden" name="formType" value="addManager" />

          <label for="managerUsername">Username</label>
          <input
            type="text"
            id="managerUsername"
            name="managerUsername"
            placeholder="Enter manager username"
            required
          />
          <p style="color:red;"><?php echo $managerUsernameError; ?></p>

          <label for="managerPassword">Password</label>
          <input
            type="password"
            id="managerPassword"
            name="managerPassword"
            placeholder="Enter password"
            required
          />
          
          <p style="color:red;"><?php echo $managerPasswordError; ?></p>
          <p id="addManagerMessage"><?php echo $addManagerMessage; ?></p>

          <button type="submit">Add Manager</button>

        </form>
      </section>

      <!-- COMPLAINTS -->

      <section id="complaints" hidden>
        <h2>Customer Complaints</h2>

        <div class="ticket-counter">
          <h3>Total Customer Complaints</h3>
          <h1 id="totalComplaints"><?php echo $totalComplaintsCount; ?></h1>
        </div>

        <div id="complaintsList">
          <?php
          if ($complaintsResult && mysqli_num_rows($complaintsResult) > 0) {
            while ($row = mysqli_fetch_assoc($complaintsResult)) {
          ?>
            <div class="complaint-item">
              <p><strong>Customer:</strong> <?php echo htmlspecialchars($row["email"]); ?></p>
              <p><strong>Type:</strong> <?php echo htmlspecialchars($row["complainttype"]); ?></p>
              <p><strong>Description:</strong> <?php echo htmlspecialchars($row["complaintdescription"]); ?></p>
            </div>
            <hr />
          <?php
            }
          } else {
            echo "<p>No complaints yet.</p>";
          }
          ?>
        </div>
      </section>

      <!-- FUEL TYPES & PRICES -->

      <section id="fuel-types" hidden>
        <h2>Fuel Types &amp; Prices</h2>

        <form id="fuelTypeForm" method="POST">

          <input type="hidden" name="formType" value="fuelType" />

          <label for="fuelName">Fuel type</label>
          <input id="fuelName" name="fuelName" type="text" required />
          <p style="color:red;"><?php echo $fuelNameError; ?></p>

          <label for="fuelPrice">Price per liter</label>
          <input id="fuelPrice" name="fuelPrice" type="number" min="0" step="0.01" required />
          <p style="color:red;"><?php echo $fuelPriceError; ?></p>

          <button type="submit">Add Fuel Type</button>
          <p><?php echo $fuelTypeMessage; ?></p>

        </form>

        <h3>Current fuel types</h3>
        <div id="fuelTypesList">
          <?php
          if ($fuelTypesResult && mysqli_num_rows($fuelTypesResult) > 0) {
            while ($row = mysqli_fetch_assoc($fuelTypesResult)) {
              echo "<p>" . htmlspecialchars($row["fueltype"]) . " - " . htmlspecialchars($row["price"]) . " per liter</p>";
            }
          } else {
            echo "<p>No fuel types added yet.</p>";
          }
          ?>
        </div>
      </section>

      <!-- TRANSACTION MONITOR -->

      <section id="transaction-monitor" hidden>
        <h2>Transaction Monitor</h2>
        <?php
        if ($transactionsResult && mysqli_num_rows($transactionsResult) > 0) {
          while ($row = mysqli_fetch_assoc($transactionsResult)) {
        ?>
          <div class="transaction-item">
            <p>Customer:   <?php echo htmlspecialchars($row ["email"]); ?></p>
            <p>Fuel Type:  <?php echo htmlspecialchars($row ["fueltype"]); ?></p>
            <p>Quantity:   <?php echo htmlspecialchars($row ["quantity"]); ?> Liters</p>
            <p>Station:    <?php echo htmlspecialchars($row ["station"]); ?></p>
            <p>Date:       <?php echo htmlspecialchars($row ["tdate"]); ?></p>
            <p>Time:       <?php echo htmlspecialchars($row ["ttime"]); ?></p>
          </div>
          <hr />
        <?php
          }
        } else {
          echo "<p>No Transactions yet.</p>";
        }
        ?>
      </section>

    </div>

  </body>
</html>
