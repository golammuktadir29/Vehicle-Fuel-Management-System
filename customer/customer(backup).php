 <?php 
session_start();
// echo "Test";


if(!isset($_SESSION["email"])){
  header("Location: ../login/login.php");
}
include("../db.php");
$fueltype="";
$date="";
$time=""; 
$quantity=""; 
$station="";
$email="";
$ticketReservationmessage="";
$currentPassword= "";
$newPassword= "";
$confirmPassword= "";

$fueltypeError="";
$dateError="";
$timeError=""; 
$quantityError=""; 
$stationError="";
$currentPasswordError= "";
$newPasswordError= "";
$confirmPasswordError= "";




if($_SERVER["REQUEST_METHOD"]=="POST"){
  $email=$_SESSION["email"];
  $fueltype=$_POST["fuelType"];
  $date=$_POST["reservationDate"];
  $time=$_POST["timeSlot"];; 
  $quantity=$_POST["quantity"];; 
  $station=$_POST["pumpStation"];;

  if(empty($fueltype)){$fueltypeError= "Enter fuel type";}
  if(empty($date)){$dateError= "Enter Date";}
  if(empty($time)){$timeError="Enter Time";}
  if(empty($quantity)){$quantityError="Enter Quantity";}
  if(empty($station)){$stationError="Enter Station";}
  if($fueltypeError=="" && $dateError== ""&& $quantityError== "" && $timeError =="" && $stationError=="" ){
    
   $sql="INSERT INTO ticket(email,fueltype,quantity,station,tdate,ttime)
    VALUES('$email','$fueltype','$quantity','$station','$date','$time')";
   
    if(mysqli_query($conn,$sql)){
      
      $ticketReservationmessage= "Ticket Created ";
    }else{
     $ticketReservationmessage= "Internal Server Error";
    }

    
  }else{
    $ticketReservationmessage= "Fill fields and try again";
  }


  


}



?>







<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pump Station Ticket System</title>
    <link rel="stylesheet" href="customer.css" />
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
        <button class="nav-link" data-page="settings">Settings</button>
        <button class="nav-link" data-page="complaints">Complain Box</button>
        <button class="nav-link" data-page="emergency">Emergency Ticket</button>
      </div>

      <a href="../logout.php"><button id="logoutBtn" class="logout">Logout</button></a>
    </div>

    <div class="main-content">
     

      <section id="reserve" class="page active-page">
        <h2>Reserve Fuel</h2>

        <form id="reservationForm" method="post">
          <label for="fuelType">Fuel Type</label>
          <select id="fuelType" name="fuelType" required >
            <option value="">Select Fuel</option>
            <option>Petrol</option>
            <option>Octane</option>
            <option>Diesel</option>
            <option>CNG</option>
          </select>
          <p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo $fueltypeError; ?></p>

          <label for="quantity">Quantity (Liters)</label>
          <input
            type="number"
            id="quantity"
            name="quantity"
            min="1"
            placeholder="Example: 20"
            required
          />
          <p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo $quantityError; ?></p>

          <label for="pumpStation">Pump Station</label>
          <select id="pumpStation"  name="pumpStation"required>
            <option value="">Select Fuel Pump</option>
            <option>ABC Fuel Station</option>
            <option>City Fuel Pump</option>
            <option>Green Road Fuel Station</option>
          </select>
          <p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo $stationError; ?></p>

          <label for="reservationDate">Date</label>
          <input type="date" id="reservationDate" name="reservationDate" required />
          <p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo $dateError; ?></p>

          <label for="timeSlot">Time Slot</label>
          <input type="time" id="timeSlot" name="timeSlot" required />
          <p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo $timeError; ?></p>

          <button type="submit">Reserve Slot</button>

          <p id="reservationMessage"><p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo $ticketReservationmessage; ?></p></p>
        </form>
      </section>

     

      <section id="history" class="page">
        <h2>Reservation History</h2>

        <div id="reservationList">
          <p>No reservations yet.</p>
        </div>
      </section>

     

      <section id="settings" class="page">
        <h2>Settings</h2>

        <h3>Update Password</h3>

        <form id="passwordForm" action="POST">
          <label for="currentPassword">Current Password</label>
          <input type="password" id="currentPassword" required />

          <label for="newPassword">New Password</label>
          <input type="password" id="newPassword" minlength="8" required />

          <label for="confirmPassword">Confirm New Password</label>
          <input type="password" id="confirmPassword" minlength="8" required />

          <button type="submit">Update Password</button>

          <p id="passwordMessage"></p>
        </form>
      </section>

     

      <section id="complaints" class="page">
        <h2>Complain Box</h2>

        <form id="complaintForm">
          <label for="complaintType">Complaint Type</label>
          <select id="complaintType" required>
            <option value="">Select Complaint Type</option>
            <option>Fuel Quality</option>
            <option>Staff Behaviour</option>
            <option>Reservation Problem</option>
            <option>Payment Issue</option>
            <option>Other</option>
          </select>

          <label for="complaintDescription">Complaint Description</label>
          <textarea
            id="complaintDescription"
            rows="6"
            placeholder="Describe your complaint..."
            required
          ></textarea>

          <button type="submit">Submit Complaint</button>

          <p id="complaintMessage"></p>
        </form>
      </section>


      <section id="emergency" class="page">
        <h2>Emergency Ticket</h2>

        <div class="ticket-counter">
          <h3>Total Emergency Tickets</h3>

          <h1 id="emergencyTicketCount">0</h1>
        </div>

        <form id="emergencyForm">
          <label for="emergencyType">Emergency Type</label>
          <select id="emergencyType" required>
            <option value="">Select Emergency Type</option>
            <option>Ambulance</option>
            <option>Fire Service</option>
            <option>Police</option>
            <option>Medical Assistance</option>
            <option>Other</option>
          </select>

          <label for="emergencyLocation">Location</label>
          <input
            type="text"
            id="emergencyLocation"
            placeholder="Enter your location"
            required
          />

          <label for="emergencyDescription">Emergency Description</label>
          <textarea
            id="emergencyDescription"
            rows="5"
            placeholder="Describe the emergency..."
            required
          ></textarea>

          <button type="submit">Create Emergency Ticket</button>

          <p id="emergencyMessage"></p>
        </form>

        <h3>Emergency Ticket History</h3>

        <div id="emergencyTicketList">
          <p>No emergency tickets yet.</p>
        </div>
      </section>
    </div>

    <script src="customer.js"></script>
  </body>
</html> 
