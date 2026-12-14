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


mysqli_query(
  $conn,
  "CREATE TABLE IF NOT EXISTS fuel_stock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fueltype VARCHAR(100) NOT NULL UNIQUE,
    quantity DECIMAL(10,2) NOT NULL DEFAULT 0,
    price DECIMAL(10,2) NOT NULL DEFAULT 0
  )"
);

mysqli_query(
  $conn,
  "CREATE TABLE IF NOT EXISTS fuel_purchases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    fueltype VARCHAR(100) NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    cost DECIMAL(10,2) NOT NULL,
    pdate DATE NOT NULL
  )"
);

// Stock variables
$stockFuelType = "";
$stockQuantity = "";

$stockFuelTypeError = "";
$stockQuantityError = "";
$stockMessage = "";

// Price variables
$priceFuelType = "";
$newPrice = "";

$priceFuelTypeError = "";
$newPriceError = "";
$priceMessage = "";

// Purchase variables
$purchaseFuelType = "";
$purchaseQuantity = "";
$purchaseCost = "";

$purchaseFuelTypeError = "";
$purchaseQuantityError = "";
$purchaseCostError = "";
$purchaseMessage = "";

// Settings variables
$currentPassword = "";
$newPassword = "";
$confirmPassword = "";

$currentPasswordError = "";
$newPasswordError = "";
$confirmPasswordError = "";
$passwordMessage = "";

// FORM IS SUBMITTED

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $formType = $_POST["formType"] ?? "";

  
  // 1. FUEL STOCK FORM
 

  if ($formType == "stock") {

    $stockFuelType = $_POST["stockFuelType"] ?? "";
    $stockQuantity = $_POST["stockQuantity"] ?? "";

    if (empty($stockFuelType)) {
      $stockFuelTypeError = "Select fuel type";
    }

    if ($stockQuantity === "" || !is_numeric($stockQuantity) || floatval($stockQuantity) < 0) {
      $stockQuantityError = "Enter valid quantity";
    }

    if ($stockFuelTypeError == "" && $stockQuantityError == "") {

      $safeFuelType = mysqli_real_escape_string($conn, $stockFuelType);
      $safeQuantity = floatval($stockQuantity);

      $checkSql = "SELECT id FROM fuel_stock WHERE fueltype='$safeFuelType'";
      $checkResult = mysqli_query($conn, $checkSql);

      if ($checkResult && mysqli_num_rows($checkResult) > 0) {
        $sql = "UPDATE fuel_stock SET quantity='$safeQuantity' WHERE fueltype='$safeFuelType'";
      } else {
        $sql = "INSERT INTO fuel_stock(fueltype, quantity, price) VALUES('$safeFuelType', '$safeQuantity', 0)";
      }

      if (mysqli_query($conn, $sql)) {
        $stockMessage = "Stock updated successfully!";
      } else {
        $stockMessage = "Internal Server Error";
      }

    } else {
      $stockMessage = "Fill fields and try again";
    }

  }

  
  // 2. UPDATE PRICES FORM
 

  elseif ($formType == "price") {

    $priceFuelType = $_POST["priceFuelType"] ?? "";
    $newPrice = $_POST["newPrice"] ?? "";

    if (empty($priceFuelType)) {
      $priceFuelTypeError = "Select fuel type";
    }

    if ($newPrice === "" || !is_numeric($newPrice) || floatval($newPrice) < 0) {
      $newPriceError = "Enter valid price";
    }

    if ($priceFuelTypeError == "" && $newPriceError == "") {

      $safeFuelType = mysqli_real_escape_string($conn, $priceFuelType);
      $safePrice = floatval($newPrice);

      $checkSql = "SELECT id FROM fuel_stock WHERE fueltype='$safeFuelType'";
      $checkResult = mysqli_query($conn, $checkSql);

      if ($checkResult && mysqli_num_rows($checkResult) > 0) {
        $sql = "UPDATE fuel_stock SET price='$safePrice' WHERE fueltype='$safeFuelType'";
      } else {
        $sql = "INSERT INTO fuel_stock(fueltype, quantity, price) VALUES('$safeFuelType', 0, '$safePrice')";
      }

      if (mysqli_query($conn, $sql)) {
        $priceMessage = "Fuel price updated successfully!";
      } else {
        $priceMessage = "Internal Server Error";
      }

    } else {
      $priceMessage = "Fill fields and try again";
    }

  }

 
  // 3. PURCHASE & INVENTORY FORM
  

  elseif ($formType == "purchase") {

    $purchaseFuelType = $_POST["purchaseFuelType"] ?? "";
    $purchaseQuantity = $_POST["purchaseQuantity"] ?? "";
    $purchaseCost = $_POST["purchaseCost"] ?? "";

    if (empty($purchaseFuelType)) {
      $purchaseFuelTypeError = "Select fuel type";
    }

    if ($purchaseQuantity === "" || !is_numeric($purchaseQuantity) || floatval($purchaseQuantity) <= 0) {
      $purchaseQuantityError = "Enter valid purchased quantity";
    }

    if ($purchaseCost === "" || !is_numeric($purchaseCost) || floatval($purchaseCost) < 0) {
      $purchaseCostError = "Enter valid purchase cost";
    }

    if ($purchaseFuelTypeError == "" && $purchaseQuantityError == "" && $purchaseCostError == "") {

      $safeEmail = mysqli_real_escape_string($conn, $email);
      $safeFuelType = mysqli_real_escape_string($conn, $purchaseFuelType);
      $safeQuantity = floatval($purchaseQuantity);
      $safeCost = floatval($purchaseCost);
      $today = date("Y-m-d");

      $sql = "INSERT INTO fuel_purchases(email, fueltype, quantity, cost, pdate)
              VALUES('$safeEmail', '$safeFuelType', '$safeQuantity', '$safeCost', '$today')";

      if (mysqli_query($conn, $sql)) {

        $checkSql = "SELECT id FROM fuel_stock WHERE fueltype='$safeFuelType'";
        $checkResult = mysqli_query($conn, $checkSql);

        if ($checkResult && mysqli_num_rows($checkResult) > 0) {
          mysqli_query(
            $conn,
            "UPDATE fuel_stock SET quantity = quantity + '$safeQuantity' WHERE fueltype='$safeFuelType'"
          );
        } else {
          mysqli_query(
            $conn,
            "INSERT INTO fuel_stock(fueltype, quantity, price) VALUES('$safeFuelType', '$safeQuantity', 0)"
          );
        }

        $purchaseMessage = "Purchase recorded and stock updated!";

      } else {
        $purchaseMessage = "Internal Server Error";
      }

    } else {
      $purchaseMessage = "Fill fields and try again";
    }

  }

 
  // 4. SETTINGS FORM
  

  elseif ($formType == "settings") {

    $currentPassword = $_POST["currentPassword"] ?? "";
    $newPassword = $_POST["newPassword"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    if (empty($currentPassword)) {
      $currentPasswordError = "Enter current password";
    }

    if (empty($newPassword)) {
      $newPasswordError = "Enter new password";
    } elseif (strlen($newPassword) < 8) {
      $newPasswordError = "Password must be at least 8 characters";
    }

    if (empty($confirmPassword)) {
      $confirmPasswordError = "Confirm your password";
    } elseif ($newPassword != $confirmPassword) {
      $confirmPasswordError = "Passwords do not match";
    }

    if ($currentPasswordError == "" && $newPasswordError == "" && $confirmPasswordError == "") {

      $safeEmail = mysqli_real_escape_string($conn, $email);
      $sql = "SELECT pass FROM account WHERE email='$safeEmail'";
      $result = mysqli_query($conn, $sql);

      if ($result && mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($currentPassword, $row["pass"])) {

          $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
          $safeHash = mysqli_real_escape_string($conn, $hashedPassword);

          $updateSql = "UPDATE account SET pass='$safeHash' WHERE email='$safeEmail'";

          if (mysqli_query($conn, $updateSql)) {
            $passwordMessage = "Password Updated Successfully";
          } else {
            $passwordMessage = "Internal Server Error";
          }

        } else {
          $currentPasswordError = "Current password is incorrect";
        }

      } else {
        $passwordMessage = "User not found";
      }

    } else {
      $passwordMessage = "Fill fields correctly and try again";
    }

  }

}


// 5. STOCK & PRICE DATA


$stockRows = [];
$priceByFuel = [];
$totalStock = 0;
$totalStockValue = 0;

$stockResult = mysqli_query($conn, "SELECT * FROM fuel_stock ORDER BY fueltype ASC");
if ($stockResult && mysqli_num_rows($stockResult) > 0) {
  while ($row = mysqli_fetch_assoc($stockResult)) {
    $stockRows[] = $row;
    $qty = floatval($row["quantity"]);
    $price = floatval($row["price"]);
    $totalStock += $qty;
    $totalStockValue += ($qty * $price);
    $priceByFuel[$row["fueltype"]] = $price;
  }
}

$fuelTypesCount = count($stockRows);


// 6. DAILY SALES & REVENUE (FROM TICKET)


$salesRows = [];
$todayDate = date("Y-m-d");
$dailySalesCount = 0;
$dailyRevenue = 0;
$totalRevenue = 0;

$salesResult = mysqli_query($conn, "SELECT * FROM ticket ORDER BY tdate DESC, id DESC");
if ($salesResult && mysqli_num_rows($salesResult) > 0) {
  while ($row = mysqli_fetch_assoc($salesResult)) {
    $qty = floatval($row["quantity"]);
    $unitPrice = $priceByFuel[$row["fueltype"]] ?? 0;
    $saleAmount = $qty * $unitPrice;
    $row["amount"] = $saleAmount;
    $salesRows[] = $row;

    $totalRevenue += $saleAmount;
    if ($row["tdate"] == $todayDate) {
      $dailySalesCount++;
      $dailyRevenue += $saleAmount;
    }
  }
}


// 7. PURCHASE HISTORY


$purchaseResult = mysqli_query($conn, "SELECT * FROM fuel_purchases ORDER BY id DESC");

?>

<!doctype html>
<html>
  <head>
    <title>Pump Station Manager Panel</title>
    <script src="station-manager.js" defer></script>
    <link rel="stylesheet" href="station-manager.css" />
  </head>
  <body>
    <header>
      <h1>Pump Station Manager Panel</h1>
      <div class="user-actions">
        <span>
          <?php echo htmlspecialchars($cookieEmail); ?>
        </span>
      </div>
    </header>

    <div class="sidebar">
      <div class="navigation">
        <button class="nav-link active" data-page="dashboard">Dashboard</button>
        <button class="nav-link" data-page="fuel-stock">Fuel Stock</button>
        <button class="nav-link" data-page="daily-sales">Daily Sales</button>
        <button class="nav-link" data-page="update-prices">
          Update Prices
        </button>
        <button class="nav-link" data-page="inventory">Inventory</button>
        <button class="nav-link" data-page="reports">Reports</button>
        <button class="nav-link" data-page="settings">Settings</button>
      </div>

      <a href="../logout.php">
        <button id="logoutBtn" class="logout" type="button">Logout</button>
      </a>
    </div>

    <div class="main-content">
      <!-- Dashboard -->

      <section id="dashboard" class="page active-page">
        <h2>Dashboard</h2>

        <div class="ticket-counter">
          <h3>Total Fuel Types</h3>
          <h1 id="fuelTypesCount"><?php echo $fuelTypesCount; ?></h1>
        </div>

        <div class="ticket-counter">
          <h3>Total Stock (Liters)</h3>
          <h1 id="totalStock"><?php echo number_format($totalStock, 2); ?></h1>
        </div>

        <div class="ticket-counter">
          <h3>Today's Sales</h3>
          <h1 id="todaysSales"><?php echo number_format($dailyRevenue, 2); ?></h1>
        </div>

        <p>
          Welcome to the Station Manager panel. Use the sidebar to manage fuel
          stock, update prices, track inventory, and view sales reports.
        </p>
      </section>

      <!-- Fuel Stock -->

      <section id="fuel-stock" class="page">
        <h2>Manage Fuel Stock</h2>

        <form id="stockForm" method="POST">
          <input type="hidden" name="formType" value="stock" />

          <label for="stockFuelType">Fuel Type</label>
          <select id="stockFuelType" name="stockFuelType" required>
            <option value="">Select Fuel Type</option>
            <option>Petrol</option>
            <option>Octane</option>
            <option>Diesel</option>
            <option>CNG</option>
          </select>
          <p style="color:red;"><?php echo $stockFuelTypeError; ?></p>

          <label for="stockQuantity">Available Quantity (Liters)</label>
          <input
            type="number"
            id="stockQuantity"
            name="stockQuantity"
            step="0.01"
            min="0"
            placeholder="Example: 5000"
            required
          />
          <p style="color:red;"><?php echo $stockQuantityError; ?></p>

          <button type="submit">Update Stock</button>

          <p id="stockMessage"><?php echo $stockMessage; ?></p>
        </form>

        <h3>Current Stock</h3>

        <div id="stockList">
          <?php
          if (count($stockRows) > 0) {
            foreach ($stockRows as $row) {
          ?>
            <div class="stock-card">
              <h3><?php echo htmlspecialchars($row["fueltype"]); ?></h3>
              <p><strong>Available Quantity:</strong> <?php echo htmlspecialchars($row["quantity"]); ?> Liters</p>
              <p><strong>Price Per Liter:</strong> <?php echo htmlspecialchars($row["price"]); ?> BDT</p>
            </div>
          <?php
            }
          } else {
            echo "<p class=\"empty-message\">No stock records yet.</p>";
          }
          ?>
        </div>
      </section>

      <!-- Daily Sales -->

      <section id="daily-sales" class="page">
        <h2>Daily Sales</h2>

        <div class="ticket-counter">
          <h3>Total Sales Today</h3>
          <h1 id="dailySalesCount"><?php echo $dailySalesCount; ?></h1>
        </div>

        <div class="ticket-counter">
          <h3>Revenue Today</h3>
          <h1 id="dailyRevenue"><?php echo number_format($dailyRevenue, 2); ?></h1>
        </div>

        <h3>Sales History</h3>

        <div id="dailySalesList">
          <?php
          if (count($salesRows) > 0) {
            foreach ($salesRows as $row) {
          ?>
            <div class="sales-card">
              <h3><?php echo htmlspecialchars($row["fueltype"]); ?></h3>
              <p><strong>Customer:</strong> <?php echo htmlspecialchars($row["email"]); ?></p>
              <p><strong>Quantity:</strong> <?php echo htmlspecialchars($row["quantity"]); ?> Liters</p>
              <p><strong>Station:</strong> <?php echo htmlspecialchars($row["station"]); ?></p>
              <p><strong>Date:</strong> <?php echo htmlspecialchars($row["tdate"]); ?></p>
              <p><strong>Amount:</strong> <?php echo number_format($row["amount"], 2); ?> BDT</p>
            </div>
          <?php
            }
          } else {
            echo "<p class=\"empty-message\">No sales recorded yet.</p>";
          }
          ?>
        </div>
      </section>

      <!-- Update Prices -->

      <section id="update-prices" class="page">
        <h2>Update Fuel Prices</h2>

        <form id="priceForm" method="POST">
          <input type="hidden" name="formType" value="price" />

          <label for="priceFuelType">Fuel Type</label>
          <select id="priceFuelType" name="priceFuelType" required>
            <option value="">Select Fuel Type</option>
            <option>Petrol</option>
            <option>Octane</option>
            <option>Diesel</option>
            <option>CNG</option>
          </select>
          <p style="color:red;"><?php echo $priceFuelTypeError; ?></p>

          <label for="newPrice">New Price Per Liter</label>
          <input
            type="number"
            id="newPrice"
            name="newPrice"
            step="0.01"
            min="0"
            placeholder="Example: 110.00"
            required
          />
          <p style="color:red;"><?php echo $newPriceError; ?></p>

          <button type="submit">Update Price</button>

          <p id="priceMessage"><?php echo $priceMessage; ?></p>
        </form>

        <h3>Current Fuel Prices</h3>

        <div id="priceList">
          <?php
          if (count($stockRows) > 0) {
            foreach ($stockRows as $row) {
          ?>
            <div class="stock-card">
              <h3><?php echo htmlspecialchars($row["fueltype"]); ?></h3>
              <p><strong>Price Per Liter:</strong> <?php echo htmlspecialchars($row["price"]); ?> BDT</p>
            </div>
          <?php
            }
          } else {
            echo "<p class=\"empty-message\">No price records yet.</p>";
          }
          ?>
        </div>
      </section>

      <!-- Inventory -->

      <section id="inventory" class="page">
        <h2>Fuel Purchases &amp; Inventory</h2>

        <form id="purchaseForm" method="POST">
          <input type="hidden" name="formType" value="purchase" />

          <label for="purchaseFuelType">Fuel Type</label>
          <select id="purchaseFuelType" name="purchaseFuelType" required>
            <option value="">Select Fuel Type</option>
            <option>Petrol</option>
            <option>Octane</option>
            <option>Diesel</option>
            <option>CNG</option>
          </select>
          <p style="color:red;"><?php echo $purchaseFuelTypeError; ?></p>

          <label for="purchaseQuantity">Purchased Quantity (Liters)</label>
          <input
            type="number"
            id="purchaseQuantity"
            name="purchaseQuantity"
            step="0.01"
            min="0.01"
            placeholder="Example: 10000"
            required
          />
          <p style="color:red;"><?php echo $purchaseQuantityError; ?></p>

          <label for="purchaseCost">Total Purchase Cost</label>
          <input
            type="number"
            id="purchaseCost"
            name="purchaseCost"
            step="0.01"
            min="0"
            placeholder="Example: 1100000"
            required
          />
          <p style="color:red;"><?php echo $purchaseCostError; ?></p>

          <button type="submit">Record Purchase</button>

          <p id="purchaseMessage"><?php echo $purchaseMessage; ?></p>
        </form>

        <h3>Purchase History</h3>

        <div id="purchaseList">
          <?php
          if ($purchaseResult && mysqli_num_rows($purchaseResult) > 0) {
            while ($row = mysqli_fetch_assoc($purchaseResult)) {
          ?>
            <div class="purchase-card">
              <h3><?php echo htmlspecialchars($row["fueltype"]); ?></h3>
              <p><strong>Quantity:</strong> <?php echo htmlspecialchars($row["quantity"]); ?> Liters</p>
              <p><strong>Total Cost:</strong> <?php echo htmlspecialchars($row["cost"]); ?> BDT</p>
              <p><strong>Date:</strong> <?php echo htmlspecialchars($row["pdate"]); ?></p>
            </div>
          <?php
            }
          } else {
            echo "<p class=\"empty-message\">No purchases recorded yet.</p>";
          }
          ?>
        </div>
      </section>

      <!-- Reports -->

      <section id="reports" class="page">
        <h2>Sales &amp; Stock Reports</h2>

        <div class="ticket-counter">
          <h3>Total Revenue</h3>
          <h1 id="totalRevenue"><?php echo number_format($totalRevenue, 2); ?></h1>
        </div>

        <div class="ticket-counter">
          <h3>Total Stock Value</h3>
          <h1 id="stockValue"><?php echo number_format($totalStockValue, 2); ?></h1>
        </div>

        <h3>Stock Summary</h3>

        <div id="reportList">
          <?php
          if (count($stockRows) > 0) {
            foreach ($stockRows as $row) {
              $itemValue = floatval($row["quantity"]) * floatval($row["price"]);
          ?>
            <div class="stock-card">
              <h3><?php echo htmlspecialchars($row["fueltype"]); ?></h3>
              <p>Available Stock: <?php echo htmlspecialchars($row["quantity"]); ?> Liters</p>
              <p>Price Per Liter: <?php echo htmlspecialchars($row["price"]); ?> BDT</p>
              <p>Stock Value:     <?php echo number_format($itemValue, 2); ?> BDT</p>
            </div>
          <?php
            }
          } else {
            echo "<p class=\"empty-message\">No report data available.</p>";
          }
          ?>
        </div>
      </section>

    

      <section id="settings" class="page">
        <h2>Settings</h2>

        <h3>Update Password</h3>

        <form id="passwordForm" method="POST">
          <input type="hidden" name="formType" value="settings" />

          <label for="currentPassword">Current Password</label>
          <input type="password" id="currentPassword" name="currentPassword" required />
          <p style="color:red;">
          <?php echo $currentPasswordError; ?></p>

          <label for="newPassword">New Password</label>
          <input type="password" id="newPassword" name="newPassword" minlength="8" required />
          <p style="color:red;">
          <?php echo $newPasswordError; ?></p>

          <label for="confirmPassword">Confirm New Password</label>
          <input type="password" id="confirmPassword" name="confirmPassword" minlength="8" required />
          <p style="color:red;">
          <?php echo $confirmPasswordError; ?></p>

          <button type="submit">Update Password</button>

          <p id="passwordMessage">
          <?php echo $passwordMessage; ?></p>
        </form>
      </section>
    </div>

  </body>
</html>
