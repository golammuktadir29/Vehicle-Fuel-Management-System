<!doctype html>
<html>
  <head>
    <title>Pump Station Manager Panel</title>
    <link rel="stylesheet" href="public/css/station-manager.css" />
  </head>
  <body data-active-page="<?php echo htmlspecialchars($activePage); ?>">
    <header>
      <h1>Pump Station Manager Panel</h1>
    </header>

    <div class="sidebar">
      <div class="navigation">
        <button class="nav-link active" data-page="dashboard">Dashboard</button>
        <button class="nav-link" data-page="fuel-stock">Fuel Stock</button>
        <button class="nav-link" data-page="daily-sales">Daily Sales</button>
        <button class="nav-link" data-page="update-prices">Update Prices</button>
        <button class="nav-link" data-page="inventory">Inventory</button>
        <button class="nav-link" data-page="reports">Reports</button>
        <button class="nav-link" data-page="emergency">Emergency Tickets</button>
        <button class="nav-link" data-page="settings">Settings</button>
      </div>

      <a href="index.php?page=logout">
        <button id="logoutBtn" class="logout" type="button">Logout</button>
      </a>
    </div>

    <div class="main-content">
      <section id="dashboard" class="page active-page">
        <h2>Dashboard</h2>

        <div class="ticket-counter">
          <h3>Total Fuel Types</h3>
          <h1 id="fuelTypesCount"><?php echo (int)$fuelTypesCount; ?></h1>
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

      <section id="fuel-stock" class="page">
        <h2>Manage Fuel Stock</h2>

        <form id="stockForm" method="POST" action="index.php?page=station-manager">
          <input type="hidden" name="formType" value="stock" />

          <label for="stockFuelType">Fuel Type</label>
          <select id="stockFuelType" name="stockFuelType" required>
            <option value="">Select Fuel Type</option>
            <?php foreach ($stockRows as $row): ?>
              <option><?php echo htmlspecialchars($row["fueltype"]); ?></option>
            <?php endforeach; ?>
          </select>
          <p style="color:red;"><?php echo htmlspecialchars($stockFuelTypeError); ?></p>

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
          <p style="color:red;"><?php echo htmlspecialchars($stockQuantityError); ?></p>

          <button type="submit">Update Stock</button>
          <p id="stockMessage"><?php echo htmlspecialchars($stockMessage); ?></p>
        </form>

        <h3>Current Stock</h3>
        <div id="stockList">
          <?php if (count($stockRows) > 0): ?>
            <?php foreach ($stockRows as $row): ?>
              <div class="stock-card">
                <h3><?php echo htmlspecialchars($row["fueltype"]); ?></h3>
                <p><strong>Available Quantity:</strong> <?php echo htmlspecialchars($row["quantity"]); ?> Liters</p>
                <p><strong>Price Per Liter:</strong> <?php echo htmlspecialchars($row["price"]); ?> BDT</p>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="empty-message">No stock records yet.</p>
          <?php endif; ?>
        </div>
      </section>

      <section id="daily-sales" class="page">
        <h2>Daily Sales</h2>

        <div class="ticket-counter">
          <h3>Total Sales Today</h3>
          <h1 id="dailySalesCount"><?php echo (int)$dailySalesCount; ?></h1>
        </div>

        <div class="ticket-counter">
          <h3>Revenue Today</h3>
          <h1 id="dailyRevenue"><?php echo number_format($dailyRevenue, 2); ?></h1>
        </div>

        <h3>Sales History</h3>
        <div id="dailySalesList">
          <?php if (count($salesRows) > 0): ?>
            <?php foreach ($salesRows as $row): ?>
              <div class="sales-card">
                <h3><?php echo htmlspecialchars($row["fueltype"]); ?></h3>
                <p><strong>Customer:</strong> <?php echo htmlspecialchars($row["email"]); ?></p>
                <p><strong>Quantity:</strong> <?php echo htmlspecialchars($row["quantity"]); ?> Liters</p>
                <p><strong>Station:</strong> <?php echo htmlspecialchars($row["station"]); ?></p>
                <p><strong>Reserved For:</strong> <?php echo htmlspecialchars($row["tdate"] . " " . $row["ttime"]); ?></p>
                <?php if ($row["created_at"] !== null): ?>
                  <p><strong>Sold On:</strong> <?php echo htmlspecialchars($row["created_at"]); ?></p>
                <?php endif; ?>
                <p><strong>Amount:</strong> <?php echo number_format($row["amount"], 2); ?> BDT</p>
                <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($row["payment_method"] ?? "Cash"); ?></p>
                <?php if (($row["payment_method"] ?? "Cash") === "Cash" && $row["cash_given"] !== null): ?>
                  <p><strong>Cash Given:</strong> <?php echo number_format(floatval($row["cash_given"]), 2); ?> BDT</p>
                  <p><strong>Change Given:</strong> <?php echo number_format(floatval($row["change_amount"] ?? 0), 2); ?> BDT</p>
                <?php elseif (!empty($row["payment_number"])): ?>
                  <p><strong>Paid From Number:</strong> <?php echo htmlspecialchars($row["payment_number"]); ?></p>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="empty-message">No sales recorded yet.</p>
          <?php endif; ?>
        </div>
      </section>

      <section id="update-prices" class="page">
        <h2>Update Fuel Prices</h2>

        <form id="priceForm" method="POST" action="index.php?page=station-manager">
          <input type="hidden" name="formType" value="price" />

          <label for="priceFuelType">Fuel Type</label>
          <select id="priceFuelType" name="priceFuelType" required>
            <option value="">Select Fuel Type</option>
            <?php foreach ($stockRows as $row): ?>
              <option><?php echo htmlspecialchars($row["fueltype"]); ?></option>
            <?php endforeach; ?>
          </select>
          <p style="color:red;"><?php echo htmlspecialchars($priceFuelTypeError); ?></p>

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
          <p style="color:red;"><?php echo htmlspecialchars($newPriceError); ?></p>

          <button type="submit">Update Price</button>
          <p id="priceMessage"><?php echo htmlspecialchars($priceMessage); ?></p>
        </form>

        <h3>Current Fuel Prices</h3>
        <div id="priceList">
          <?php if (count($stockRows) > 0): ?>
            <?php foreach ($stockRows as $row): ?>
              <div class="stock-card">
                <h3><?php echo htmlspecialchars($row["fueltype"]); ?></h3>
                <p><strong>Price Per Liter:</strong> <?php echo htmlspecialchars($row["price"]); ?> BDT</p>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="empty-message">No price records yet.</p>
          <?php endif; ?>
        </div>
      </section>

      <section id="inventory" class="page">
        <h2>Fuel Purchases &amp; Inventory</h2>

        <form id="purchaseForm" method="POST" action="index.php?page=station-manager">
          <input type="hidden" name="formType" value="purchase" />

          <label for="purchaseFuelType">Fuel Type</label>
          <select id="purchaseFuelType" name="purchaseFuelType" required>
            <option value="">Select Fuel Type</option>
            <?php foreach ($stockRows as $row): ?>
              <option><?php echo htmlspecialchars($row["fueltype"]); ?></option>
            <?php endforeach; ?>
          </select>
          <p style="color:red;"><?php echo htmlspecialchars($purchaseFuelTypeError); ?></p>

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
          <p style="color:red;"><?php echo htmlspecialchars($purchaseQuantityError); ?></p>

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
          <p style="color:red;"><?php echo htmlspecialchars($purchaseCostError); ?></p>

          <button type="submit">Record Purchase</button>
          <p id="purchaseMessage"><?php echo htmlspecialchars($purchaseMessage); ?></p>
        </form>

        <h3>Purchase History</h3>
        <div id="purchaseList">
          <?php if (count($purchaseRows) > 0): ?>
            <?php foreach ($purchaseRows as $row): ?>
              <div class="purchase-card">
                <h3><?php echo htmlspecialchars($row["fueltype"]); ?></h3>
                <p><strong>Quantity:</strong> <?php echo htmlspecialchars($row["quantity"]); ?> Liters</p>
                <p><strong>Total Cost:</strong> <?php echo htmlspecialchars($row["cost"]); ?> BDT</p>
                <p><strong>Date:</strong> <?php echo htmlspecialchars($row["pdate"]); ?></p>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="empty-message">No purchases recorded yet.</p>
          <?php endif; ?>
        </div>
      </section>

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
          <?php if (count($stockRows) > 0): ?>
            <?php foreach ($stockRows as $row): ?>
              <?php $itemValue = floatval($row["quantity"]) * floatval($row["price"]); ?>
              <div class="stock-card">
                <h3><?php echo htmlspecialchars($row["fueltype"]); ?></h3>
                <p>Available Stock: <?php echo htmlspecialchars($row["quantity"]); ?> Liters</p>
                <p>Total Sold: <?php echo number_format($soldByFuel[$row["fueltype"]] ?? 0, 2); ?> Liters</p>
                <p>Price Per Liter: <?php echo htmlspecialchars($row["price"]); ?> BDT</p>
                <p>Stock Value: <?php echo number_format($itemValue, 2); ?> BDT</p>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="empty-message">No report data available.</p>
          <?php endif; ?>
        </div>
      </section>

      <section id="emergency" class="page">
        <h2>Emergency Tickets</h2>

        <div class="ticket-counter">
          <h3>Total Emergency Tickets</h3>
          <h1 id="emergencyCount"><?php echo count($emergencyRows); ?></h1>
        </div>

        <div id="emergencyList">
          <?php if (count($emergencyRows) > 0): ?>
            <?php foreach ($emergencyRows as $row): ?>
              <div class="sales-card">
                <h3><?php echo htmlspecialchars($row["emergencytype"]); ?></h3>
                <p><strong>Customer:</strong> <?php echo htmlspecialchars($row["email"]); ?></p>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($row["elocation"]); ?></p>
                <p><strong>Description:</strong> <?php echo htmlspecialchars($row["edescription"]); ?></p>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="empty-message">No emergency tickets yet.</p>
          <?php endif; ?>
        </div>
      </section>

      <section id="settings" class="page">
        <h2>Settings</h2>
        <h3>Update Password</h3>

        <form id="passwordForm" method="POST" action="index.php?page=station-manager">
          <input type="hidden" name="formType" value="settings" />

          <label for="currentPassword">Current Password</label>
          <input type="password" id="currentPassword" name="currentPassword" required />
          <p style="color:red;"><?php echo htmlspecialchars($currentPasswordError); ?></p>

          <label for="newPassword">New Password</label>
          <input type="password" id="newPassword" name="newPassword" minlength="8" required />
          <p style="color:red;"><?php echo htmlspecialchars($newPasswordError); ?></p>

          <label for="confirmPassword">Confirm New Password</label>
          <input type="password" id="confirmPassword" name="confirmPassword" minlength="8" required />
          <p style="color:red;"><?php echo htmlspecialchars($confirmPasswordError); ?></p>

          <button type="submit">Update Password</button>
          <p id="passwordMessage"><?php echo htmlspecialchars($passwordMessage); ?></p>
        </form>
      </section>
    </div>
    <script src="public/js/station-manager-panel.js"></script>
  </body>
</html>
