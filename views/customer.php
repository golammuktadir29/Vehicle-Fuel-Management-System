<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pump Station Ticket System</title>
  <script src="public/js/customer.js" defer></script>
  <link rel="stylesheet" href="public/css/customer.css" />
</head>
<body>

<header>
  <h1>Pump Station Ticket System</h1>
</header>

<div class="sidebar">
  <div class="navigation">
    <button class="nav-link active" data-page="reserve">Reserve Fuel</button>
    <button class="nav-link" data-page="history">Reservation History</button>
    <button class="nav-link" data-page="settings">Settings</button>
    <button class="nav-link" data-page="complaints">Complain Box</button>
    <button class="nav-link" data-page="emergency">Emergency Ticket</button>
  </div>

  <a href="index.php?page=logout">
    <button id="logoutBtn" class="logout" type="button">Logout</button>
  </a>
</div>

<div class="main-content">
  <!-- RESERVE FUEL -->
  <section id="reserve" class="page active-page">
    <h2>Reserve Fuel</h2>

    <form id="reservationForm" method="POST" action="index.php?page=customer">
      <input type="hidden" name="formType" value="reservation" />

      <label for="fuelType">Fuel Type</label>
      <select id="fuelType" name="fuelType" required>
        <option value="">Select Fuel</option>
        <option>Petrol</option>
        <option>Octane</option>
        <option>Diesel</option>
        <option>CNG</option>
      </select>
      <p style="color:red;"><?php echo htmlspecialchars($fueltypeError); ?></p>

      <label for="quantity">Quantity (Liters)</label>
      <input
        type="number"
        id="quantity"
        name="quantity"
        min="1"
        placeholder="Example: 20"
        required
      />
      <p style="color:red;"><?php echo htmlspecialchars($quantityError); ?></p>

      <label for="pumpStation">Pump Station</label>
      <select id="pumpStation" name="pumpStation" required>
        <option value="">Select Fuel Pump</option>
        <option>ABC Fuel Station</option>
        <option>City Fuel Pump</option>
        <option>Green Road Fuel Station</option>
      </select>
      <p style="color:red;"><?php echo htmlspecialchars($stationError); ?></p>

      <label for="reservationDate">Date</label>
      <input
        type="date"
        id="reservationDate"
        name="reservationDate"
        required
      />
      <p style="color:red;"><?php echo htmlspecialchars($dateError); ?></p>

      <label for="timeSlot">Time Slot</label>
      <input
        type="time"
        id="timeSlot"
        name="timeSlot"
        required
      />
      <p style="color:red;"><?php echo htmlspecialchars($timeError); ?></p>

      <button type="submit">Reserve Slot</button>
      <p style="color:red;"><?php echo htmlspecialchars($ticketReservationmessage); ?></p>
    </form>
  </section>

  <!-- RESERVATION HISTORY -->
  <section id="history" class="page">
    <h2>Reservation History</h2>

    <div id="reservationList">
      <?php if (count($historyRows) > 0): ?>
        <?php foreach ($historyRows as $row): ?>
          <div class="reservation-item">
            <p>Fuel Type: <?php echo htmlspecialchars($row["fueltype"]); ?></p>
            <p>Quantity: <?php echo htmlspecialchars($row["quantity"]); ?> Liters</p>
            <p>Station: <?php echo htmlspecialchars($row["station"]); ?></p>
            <p>Date: <?php echo htmlspecialchars($row["tdate"]); ?></p>
            <p>Time: <?php echo htmlspecialchars($row["ttime"]); ?></p>

            <form method="POST" action="index.php?page=customer">
              <input type="hidden" name="ticketId" value="<?php echo (int)$row["id"]; ?>" />
              <button type="submit" name="cancelTicket">Cancel Ticket</button>
            </form>
          </div>
          <hr />
        <?php endforeach; ?>
      <?php else: ?>
        <p>No reservations yet.</p>
      <?php endif; ?>
    </div>
  </section>

  <!-- SETTINGS -->
  <section id="settings" class="page">
    <h2>Settings</h2>
    <h3>Update Password</h3>

    <form id="passwordForm" method="POST" action="index.php?page=customer">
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
      <p><?php echo htmlspecialchars($passwordMessage); ?></p>
    </form>
  </section>

  <!-- COMPLAINT BOX -->
  <section id="complaints" class="page">
    <h2>Complain Box</h2>

    <form id="complaintForm" method="POST" action="index.php?page=customer">
      <input type="hidden" name="formType" value="complaint" />

      <label for="complaintType">Complaint Type</label>
      <select id="complaintType" name="complaintType" required>
        <option value="">Select Complaint Type</option>
        <option>Fuel Quality</option>
        <option>Staff Behaviour</option>
        <option>Reservation Problem</option>
        <option>Payment Issue</option>
        <option>Other</option>
      </select>
      <p style="color:red;"><?php echo htmlspecialchars($complaintTypeError); ?></p>

      <label for="complaintDescription">Complaint Description</label>
      <textarea
        id="complaintDescription"
        name="complaintDescription"
        rows="6"
        placeholder="Describe your complaint..."
        required
      ></textarea>
      <p style="color:red;"><?php echo htmlspecialchars($complaintDescriptionError); ?></p>

      <button type="submit">Submit Complaint</button>
      <p><?php echo htmlspecialchars($complaintMessage); ?></p>
    </form>
  </section>

  <!-- EMERGENCY TICKET -->
  <section id="emergency" class="page">
    <h2>Emergency Ticket</h2>

    <div class="ticket-counter">
      <h3>Total Emergency Tickets</h3>
      <h1 id="emergencyTicketCount"><?php echo (int)$emergencyCount; ?></h1>
    </div>

    <form id="emergencyForm" method="POST" action="index.php?page=customer">
      <input type="hidden" name="formType" value="emergency" />

      <label for="emergencyType">Emergency Type</label>
      <select id="emergencyType" name="emergencyType" required>
        <option value="">Select Emergency Type</option>
        <option>Ambulance</option>
        <option>Fire Service</option>
        <option>Police</option>
        <option>Medical Assistance</option>
        <option>Other</option>
      </select>
      <p style="color:red;"><?php echo htmlspecialchars($emergencyTypeError); ?></p>

      <label for="emergencyLocation">Location</label>
      <input
        type="text"
        id="emergencyLocation"
        name="emergencyLocation"
        placeholder="Enter your location"
        required
      />
      <p style="color:red;"><?php echo htmlspecialchars($emergencyLocationError); ?></p>

      <label for="emergencyDescription">Emergency Description</label>
      <textarea
        id="emergencyDescription"
        name="emergencyDescription"
        rows="5"
        placeholder="Describe your emergency..."
        required
      ></textarea>
      <p style="color:red;"><?php echo htmlspecialchars($emergencyDescriptionError); ?></p>

      <button type="submit">Create Emergency Ticket</button>
      <p><?php echo htmlspecialchars($emergencyMessage); ?></p>
    </form>

    <h3>Emergency Ticket History</h3>

    <div id="emergencyTicketList">
      <?php if (count($emergencyRows) > 0): ?>
        <?php foreach ($emergencyRows as $row): ?>
          <div class="emergency-item">
            <p>Emergency Type: <?php echo htmlspecialchars($row["emergencytype"]); ?></p>
            <p>Location: <?php echo htmlspecialchars($row["elocation"]); ?></p>
            <p>Description: <?php echo htmlspecialchars($row["edescription"]); ?></p>
          </div>
          <hr />
        <?php endforeach; ?>
      <?php else: ?>
        <p>No emergency tickets yet.</p>
      <?php endif; ?>
    </div>
  </section>
</div>

</body>
</html>
