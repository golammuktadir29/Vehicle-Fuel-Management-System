<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Vehicle Fuel Management System - Login</title>
    <link rel="stylesheet" href="public/css/login.css" />
  </head>
  <body>
    <div class="login-container">
      <div class="login-box">
        <div class="login-header">
          <h1>Vehicle Fuel</h1>
          <p>Management System</p>
        </div>

        <form id="loginForm" method="POST" action="index.php?page=login">
          <label for="email">Email</label>
          <input
            type="email"
            id="email"
            name="email"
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

          <p id="loginMessage"><?php echo htmlspecialchars($error); ?></p>
        </form>

        <p style="text-align: center; margin-top: 12px; font-size: 14px;">
          Don't have an account? <a href="index.php?page=signup">Sign Up</a>
        </p>
      </div>
    </div>

    <script src="public/js/login.js"></script>
  </body>
</html>
