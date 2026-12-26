<!doctype html>
<html>
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sign Up - Vehicle Fuel Management System</title>
    <link rel="stylesheet" href="../public/css/signup.css" />
  </head>
  <body>
    <div class="top-bar"></div>

    <div class="container">
      <h2 class="title">Vehicle Fuel</h2>
      <p class="subtitle">Management System</p>
      <hr class="divider" />

      <form id="signupForm" method="POST" action="index.php?page=signup">
        <div class="form-group">
          <label for="fullName">Full Name</label>
          <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" />
          <p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo htmlspecialchars($fullNameError); ?></p>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="Enter your email" />
          <p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo htmlspecialchars($emailError); ?></p>
        </div>

        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input type="text" id="phone" name="phoneNumber" placeholder="Enter your phone number" />
          <p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo htmlspecialchars($phoneNumberError); ?></p>
        </div>

        <div id="vehicleSection">
          <div class="form-group">
            <label for="vehicleType">Vehicle Type</label>
            <select id="vehicleType" name="vehicleType">
              <option value="">Select vehicle type</option>
              <option value="Car">Car</option>
              <option value="Bike">Bike</option>
              <option value="Pickup">Pickup</option>
              <option value="Van">Van</option>
            </select>
            <p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo htmlspecialchars($vehicleTypeError); ?></p>
          </div>

          <div class="form-group">
            <label for="vehicleNumber">Vehicle Registration Number</label>
            <input
              type="text"
              id="vehicleNumber"
              name="vehicleRegistrationNumber"
              placeholder="Enter vehicle number"
            />
            <p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo htmlspecialchars($vehicleRegistrationNumberError); ?></p>
          </div>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
          />
          <p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo htmlspecialchars($passwordError); ?></p>
        </div>

        <div class="form-group">
          <label for="confirmPassword">Confirm Password</label>
          <input
            type="password"
            id="confirmPassword"
            name="confirmPassword"
            placeholder="Re-enter your password"
          />
          <p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo htmlspecialchars($confirmPasswordError); ?></p>
        </div>

        <button type="submit">Sign Up</button>
      </form>

      <p id="message"><?php echo htmlspecialchars($message); ?></p>

      <p style="text-align: center; margin-top: 12px; font-size: 14px;">
        Already have an account? <a href="index.php?page=login">Login</a>
      </p>
    </div>

    <script src="public/js/signup.js"></script>
  </body>
</html>
