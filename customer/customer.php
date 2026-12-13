
<?php
session_start();

if(!isset($_SESSION["email"])){
  header("Location: ../login/login.php");
  exit();
}

include("../db.php");

$email = $_SESSION["email"];



// CANCEL RESERVATION TICKET

if(isset($_POST["cancelTicket"])){

    $ticketId = $_POST["ticketId"];

    $sql = "DELETE FROM ticket WHERE id='$ticketId' AND email='$email'";

    if(mysqli_query($conn, $sql)){

        header("Location: customer.php");
        exit();

    }

}


// Reservation variables
$fueltype="";
$date="";
$time="";
$quantity="";
$station="";

$fueltypeError="";
$dateError="";
$timeError="";
$quantityError="";
$stationError="";

$ticketReservationmessage="";

// Settings variables
$currentPassword="";
$newPassword="";
$confirmPassword="";

$currentPasswordError="";
$newPasswordError="";
$confirmPasswordError="";

$passwordMessage="";

// Complaint variables
$complaintType="";
$complaintDescription="";

$complaintTypeError="";
$complaintDescriptionError="";

$complaintMessage="";

// Emergency variables
$emergencyType="";
$emergencyLocation="";
$emergencyDescription="";

$emergencyTypeError="";
$emergencyLocationError="";
$emergencyDescriptionError="";

$emergencyMessage="";


// CHECK WHICH FORM IS SUBMITTED

if($_SERVER["REQUEST_METHOD"]=="POST"){

  $formType=$_POST["formType"] ?? "";

  // ==================================
  // 1. RESERVATION FORM
  // ==================================

  if($formType=="reservation"){

    $fueltype=$_POST["fuelType"] ?? "";
    $date=$_POST["reservationDate"] ?? "";
    $time=$_POST["timeSlot"] ?? "";
    $quantity=$_POST["quantity"] ?? "";
    $station=$_POST["pumpStation"] ?? "";

    if(empty($fueltype)){
      $fueltypeError="Enter fuel type";
    }

    if(empty($date)){
      $dateError="Enter Date";
    }

    if(empty($time)){
      $timeError="Enter Time";
    }

    if(empty($quantity)){
      $quantityError="Enter Quantity";
    }

    if(empty($station)){
      $stationError="Enter Station";
    }

    if($fueltypeError=="" && $dateError=="" && $quantityError=="" && $timeError=="" && $stationError==""){

      $sql="INSERT INTO ticket(email,fueltype,quantity,station,tdate,ttime)
      VALUES('$email','$fueltype','$quantity','$station','$date','$time')";

      if(mysqli_query($conn,$sql)){

        $ticketReservationmessage="Ticket Created";

      }else{

        $ticketReservationmessage="Internal Server Error";

      }

    }else{

      $ticketReservationmessage="Fill fields and try again";

    }

  }


  // ==================================
  // 2. SETTINGS FORM
  // ==================================

  elseif($formType=="settings"){

    $currentPassword=$_POST["currentPassword"] ?? "";
    $newPassword=$_POST["newPassword"] ?? "";
    $confirmPassword=$_POST["confirmPassword"] ?? "";

    if(empty($currentPassword)){
      $currentPasswordError="Enter current password";
    }

    if(empty($newPassword)){
      $newPasswordError="Enter new password";
    }
    elseif(strlen($newPassword)<8){
      $newPasswordError="Password must be at least 8 characters";
    }

    if(empty($confirmPassword)){
      $confirmPasswordError="Confirm your password";
    }
    elseif($newPassword!=$confirmPassword){
      $confirmPasswordError="Passwords do not match";
    }

    if($currentPasswordError=="" && $newPasswordError=="" && $confirmPasswordError==""){

      $sql="SELECT pass FROM account WHERE email='$email'";

      $result=mysqli_query($conn,$sql);

      if(mysqli_num_rows($result)>0){

        $row=mysqli_fetch_assoc($result);

        if(password_verify($currentPassword,$row["pass"])){

          $hashedPassword=password_hash($newPassword,PASSWORD_DEFAULT);

          $sql="UPDATE account SET pass='$hashedPassword' WHERE email='$email'";

          if(mysqli_query($conn,$sql)){

            $passwordMessage="Password Updated Successfully";

          }else{

            $passwordMessage="Internal Server Error";

          }

        }else{

          $currentPasswordError="Current password is incorrect";

        }

      }else{

        $passwordMessage="User not found";

      }

    }else{

      $passwordMessage="Fill fields correctly and try again";

    }

  }


  // ==================================
  // 3. COMPLAINT FORM
  // ==================================

  elseif($formType=="complaint"){

    $complaintType=$_POST["complaintType"] ?? "";
    $complaintDescription=$_POST["complaintDescription"] ?? "";

    if(empty($complaintType)){
      $complaintTypeError="Select complaint type";
    }

    if(empty($complaintDescription)){
      $complaintDescriptionError="Enter complaint description";
    }

    if($complaintTypeError=="" && $complaintDescriptionError==""){

      $sql="INSERT INTO complaints(email,complainttype,complaintdescription)
      VALUES('$email','$complaintType','$complaintDescription')";

      if(mysqli_query($conn,$sql)){

        $complaintMessage="Complaint Submitted Successfully";

      }else{

        $complaintMessage="Internal Server Error";

      }

    }else{

      $complaintMessage="Fill fields and try again";

    }

  }


  // ==================================
  // 4. EMERGENCY FORM
  // ==================================

  elseif($formType=="emergency"){

    $emergencyType=$_POST["emergencyType"] ?? "";
    $emergencyLocation=$_POST["emergencyLocation"] ?? "";
    $emergencyDescription=$_POST["emergencyDescription"] ?? "";

    if(empty($emergencyType)){
      $emergencyTypeError="Select emergency type";
    }

    if(empty($emergencyLocation)){
      $emergencyLocationError="Enter your location";
    }

    if(empty($emergencyDescription)){
      $emergencyDescriptionError="Enter emergency description";
    }

    if($emergencyTypeError=="" && $emergencyLocationError=="" && $emergencyDescriptionError==""){

      $sql="INSERT INTO emergency_ticket(email,emergencytype,elocation,edescription)
      VALUES('$email','$emergencyType','$emergencyLocation','$emergencyDescription')";

      if(mysqli_query($conn,$sql)){

        $emergencyMessage="Emergency Ticket Created Successfully";

      }else{

        $emergencyMessage="Internal Server Error";

      }

    }else{

      $emergencyMessage="Fill fields and try again";

    }

  }

}


// ==================================
// 5. RESERVATION HISTORY
// ==================================

$historySql="SELECT * FROM ticket WHERE email='$email' ORDER BY tdate DESC";

$historyResult=mysqli_query($conn,$historySql);


// ==================================
// 6. EMERGENCY TICKET HISTORY
// ==================================

$emergencySql="SELECT * FROM emergency_ticket WHERE email='$email' ORDER BY id DESC";

$emergencyResult=mysqli_query($conn,$emergencySql);

$emergencyCount=mysqli_num_rows($emergencyResult);

?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pump Station Ticket System</title>
  
    <script src="customer.js" defer></script>
  <link rel="stylesheet" href="customer.css">
</head>

<body>

<header>
  <h1>Pump Station Ticket System</h1>
</header>

<div class="sidebar">

  <div class="navigation">

    <button class="nav-link active" data-page="reserve">
      Reserve Fuel
    </button>

    <button class="nav-link" data-page="history">
      Reservation History
    </button>

    <button class="nav-link" data-page="settings">
      Settings
    </button>

    <button class="nav-link" data-page="complaints">
      Complain Box
    </button>

    <button class="nav-link" data-page="emergency">
      Emergency Ticket
    </button>

  </div>

  <a href="../logout.php">
    <button id="logoutBtn" class="logout">Logout</button>
  </a>

</div>


<div class="main-content">


  <!-- RESERVE FUEL -->

  <section id="reserve" class="page active-page">

    <h2>Reserve Fuel</h2>

    <form id="reservationForm" method="POST">

      <input type="hidden" name="formType" value="reservation">

      <label for="fuelType">Fuel Type</label>

      <select id="fuelType" name="fuelType" required>
        <option value="">Select Fuel</option>
        <option>Petrol</option>
        <option>Octane</option>
        <option>Diesel</option>
        <option>CNG</option>
      </select>

      <p style="color:red;"><?php echo $fueltypeError; ?></p>


      <label for="quantity">Quantity (Liters)</label>

      <input
        type="number"
        id="quantity"
        name="quantity"
        min="1"
        placeholder="Example: 20"
        required
      />

      <p style="color:red;"><?php echo $quantityError; ?></p>


      <label for="pumpStation">Pump Station</label>

      <select id="pumpStation" name="pumpStation" required>
        <option value="">Select Fuel Pump</option>
        <option>ABC Fuel Station</option>
        <option>City Fuel Pump</option>
        <option>Green Road Fuel Station</option>
      </select>

      <p style="color:red;"><?php echo $stationError; ?></p>


      <label for="reservationDate">Date</label>

      <input
        type="date"
        id="reservationDate"
        name="reservationDate"
        required
      />

      <p style="color:red;"><?php echo $dateError; ?></p>


      <label for="timeSlot">Time Slot</label>

      <input
        type="time"
        id="timeSlot"
        name="timeSlot"
        required
      />

      <p style="color:red;"><?php echo $timeError; ?></p>


      <button type="submit">Reserve Slot</button>

      <p style="color:red;"><?php echo $ticketReservationmessage; ?></p>

    </form>

  </section>



  <!-- RESERVATION HISTORY -->

  <section id="history" class="page">

    <h2>Reservation History</h2>

    <div id="reservationList">

      <?php

      if(mysqli_num_rows($historyResult)>0){

        while($row=mysqli_fetch_assoc($historyResult)){

      ?>

        
<div class="reservation-item">

    <p>Fuel Type: <?php echo htmlspecialchars($row["fueltype"]); ?></p>

    <p>Quantity: <?php echo htmlspecialchars($row["quantity"]); ?> Liters</p>

    <p>Station: <?php echo htmlspecialchars($row["station"]); ?></p>

    <p>Date: <?php echo htmlspecialchars($row["tdate"]); ?></p>

    <p>Time: <?php echo htmlspecialchars($row["ttime"]); ?></p>

    <!-- Cancel Ticket Button -->

    <form method="POST">

        <input type="hidden" name="ticketId"
        value="<?php echo $row["id"]; ?>">

        <button type="submit" name="cancelTicket">
            Cancel Ticket
        </button>

    </form>

</div>


        <hr>

      <?php

        }

      }else{

        echo "<p>No reservations yet.</p>";

      }

      ?>

    </div>

  </section>



  <!-- SETTINGS -->

  <section id="settings" class="page">

    <h2>Settings</h2>

    <h3>Update Password</h3>

    <form id="passwordForm" method="POST">

      <input type="hidden" name="formType" value="settings">


      <label for="currentPassword">Current Password</label>

      <input
        type="password"
        id="currentPassword"
        name="currentPassword"
        required
      />

      <p style="color:red;"><?php echo $currentPasswordError; ?></p>


      <label for="newPassword">New Password</label>

      <input
        type="password"
        id="newPassword"
        name="newPassword"
        minlength="8"
        required
      />

      <p style="color:red;"><?php echo $newPasswordError; ?></p>


      <label for="confirmPassword">Confirm New Password</label>

      <input
        type="password"
        id="confirmPassword"
        name="confirmPassword"
        minlength="8"
        required
      />

      <p style="color:red;"><?php echo $confirmPasswordError; ?></p>


      <button type="submit">Update Password</button>

      <p><?php echo $passwordMessage; ?></p>

    </form>

  </section>



  <!-- COMPLAINT BOX -->

  <section id="complaints" class="page">

    <h2>Complain Box</h2>

    <form id="complaintForm" method="POST">

      <input type="hidden" name="formType" value="complaint">


      <label for="complaintType">Complaint Type</label>

      <select id="complaintType" name="complaintType" required>

        <option value="">Select Complaint Type</option>
        <option>Fuel Quality</option>
        <option>Staff Behaviour</option>
        <option>Reservation Problem</option>
        <option>Payment Issue</option>
        <option>Other</option>

      </select>

      <p style="color:red;"><?php echo $complaintTypeError; ?></p>


      <label for="complaintDescription">Complaint Description</label>

      <textarea
        id="complaintDescription"
        name="complaintDescription"
        rows="6"
        placeholder="Describe your complaint..."
        required
      ></textarea>

      <p style="color:red;"><?php echo $complaintDescriptionError; ?></p>


      <button type="submit">Submit Complaint</button>

      <p><?php echo $complaintMessage; ?></p>

    </form>

  </section>



  <!-- EMERGENCY TICKET -->

  <section id="emergency" class="page">

    <h2>Emergency Ticket</h2>

    <div class="ticket-counter">

      <h3>Total Emergency Tickets</h3>

      <h1 id="emergencyTicketCount">
        <?php echo $emergencyCount; ?>
      </h1>

    </div>


    <form id="emergencyForm" method="POST">

      <input type="hidden" name="formType" value="emergency">


      <label for="emergencyType">Emergency Type</label>

      <select id="emergencyType" name="emergencyType" required>

        <option value="">Select Emergency Type</option>
        <option>Ambulance</option>
        <option>Fire Service</option>
        <option>Police</option>
        <option>Medical Assistance</option>
        <option>Other</option>

      </select>

      <p style="color:red;"><?php echo $emergencyTypeError; ?></p>


      <label for="emergencyLocation">Location</label>

      <input
        type="text"
        id="emergencyLocation"
        name="emergencyLocation"
        placeholder="Enter your location"
        required
      />

      <p style="color:red;"><?php echo $emergencyLocationError; ?></p>


      <label for="emergencyDescription">Emergency Description</label>

      <textarea
        id="emergencyDescription"
        name="emergencyDescription"
        rows="5"
        placeholder="Describe your emergency..."
        required
      ></textarea>

      <p style="color:red;"><?php echo $emergencyDescriptionError; ?></p>


      <button type="submit">Create Emergency Ticket</button>

      <p><?php echo $emergencyMessage; ?></p>

    </form>


    <h3>Emergency Ticket History</h3>

    <div id="emergencyTicketList">

      <?php

      if(mysqli_num_rows($emergencyResult)>0){

        while($row=mysqli_fetch_assoc($emergencyResult)){

      ?>

        <div class="emergency-item">

          <p>Emergency Type: <?php echo htmlspecialchars($row["emergencytype"]); ?></p>

          <p>Location: <?php echo htmlspecialchars($row["elocation"]); ?></p>

          <p>Description: <?php echo htmlspecialchars($row["edescription"]); ?></p>

        </div>

        <hr>

      <?php

        }

      }else{

        echo "<p>No emergency tickets yet.</p>";

      }

      ?>

    </div>

  </section>


</div>



</body>
</html>
