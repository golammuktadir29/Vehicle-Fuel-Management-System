<!doctype html>
<html>
  <head>
    <title>Pump Station Admin Panel</title>
    <script src="public/js/admin.js" defer></script>
    <link rel="stylesheet" href="public/css/admin.css" />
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

      <a href="index.php?page=logout">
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
          <h1 id="totalUsers"><?php echo (int)$totalUsersCount; ?></h1>
        </div>

        <div class="ticket-counter">
          <h3>Total Transactions</h3>
          <h1 id="totalTransactions"><?php echo (int)$totalTransactionsCount; ?></h1>
        </div>
      </section>

      <!-- ADD MANAGER -->
      <section id="add-manager" hidden>
        <h2>Add Manager</h2>

        <form id="addManagerForm" method="POST" action="index.php?page=admin">
          <input type="hidden" name="formType" value="addManager" />

          <label for="managerUsername">Username</label>
          <input
            type="text"
            id="managerUsername"
            name="managerUsername"
            placeholder="Enter manager username"
            required
          />
          <p style="color:red;"><?php echo htmlspecialchars($managerUsernameError); ?></p>

          <label for="managerPassword">Password</label>
          <input
            type="password"
            id="managerPassword"
            name="managerPassword"
            placeholder="Enter password"
            required
          />
          <p style="color:red;"><?php echo htmlspecialchars($managerPasswordError); ?></p>
          <p id="addManagerMessage"><?php echo htmlspecialchars($addManagerMessage); ?></p>

          <button type="submit">Add Manager</button>
        </form>
      </section>

      <!-- COMPLAINTS -->
      <section id="complaints" hidden>
        <h2>Customer Complaints</h2>

        <div class="ticket-counter">
          <h3>Total Customer Complaints</h3>
          <h1 id="totalComplaints"><?php echo (int)$totalComplaintsCount; ?></h1>
        </div>

        <div id="complaintsList">
          <?php if (count($complaintsRows) > 0): ?>
            <?php foreach ($complaintsRows as $row): ?>
              <div class="complaint-item">
                <p>Customer: <?php echo htmlspecialchars($row["email"]); ?></p>
                <p>Type: <?php echo htmlspecialchars($row["complainttype"]); ?></p>
                <p>Description: <?php echo htmlspecialchars($row["complaintdescription"]); ?></p>
              </div>
              <hr />
            <?php endforeach; ?>
          <?php else: ?>
            <p>No complaints yet.</p>
          <?php endif; ?>
        </div>
      </section>

      <!-- FUEL TYPES & PRICES -->
      <section id="fuel-types" hidden>
        <h2>Fuel Types &amp; Prices</h2>

        <form id="fuelTypeForm" method="POST" action="index.php?page=admin">
          <input type="hidden" name="formType" value="fuelType" />

          <label for="fuelName">Fuel type</label>
          <input id="fuelName" name="fuelName" type="text" required />
          <p style="color:red;"><?php echo htmlspecialchars($fuelNameError); ?></p>

          <label for="fuelPrice">Price per liter</label>
          <input id="fuelPrice" name="fuelPrice" type="number" min="0" step="0.01" required />
          <p style="color:red;"><?php echo htmlspecialchars($fuelPriceError); ?></p>

          <button type="submit">Add Fuel Type</button>
          <p><?php echo htmlspecialchars($fuelTypeMessage); ?></p>
        </form>

        <h3>Current fuel types</h3>
        <div id="fuelTypesList">
          <?php if (count($fuelTypesRows) > 0): ?>
            <?php foreach ($fuelTypesRows as $row): ?>
              <p><?php echo htmlspecialchars($row["fueltype"]) . " - " . htmlspecialchars($row["price"]) . " per liter"; ?></p>
            <?php endforeach; ?>
          <?php else: ?>
            <p>No fuel types added yet.</p>
          <?php endif; ?>
        </div>
      </section>

      <!-- TRANSACTION MONITOR -->
      <section id="transaction-monitor" hidden>
        <h2>Transaction Monitor</h2>
        <?php if (count($transactionsRows) > 0): ?>
          <?php foreach ($transactionsRows as $row): ?>
            <div class="transaction-item">
              <p>Customer: <?php echo htmlspecialchars($row["email"]); ?></p>
              <p>Fuel Type: <?php echo htmlspecialchars($row["fueltype"]); ?></p>
              <p>Quantity: <?php echo htmlspecialchars($row["quantity"]); ?> Liters</p>
              <p>Station: <?php echo htmlspecialchars($row["station"]); ?></p>
              <p>Date: <?php echo htmlspecialchars($row["tdate"]); ?></p>
              <p>Time: <?php echo htmlspecialchars($row["ttime"]); ?></p>
            </div>
            <hr />
          <?php endforeach; ?>
        <?php else: ?>
          <p>No Transactions yet.</p>
        <?php endif; ?>
      </section>
    </div>
  </body>
</html>
