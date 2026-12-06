
<?php

include("../db.php");

$message = "";

$fullName="";
$email="";
$phoneNumber="";
$vehicleType="";
$vehicleRegistrationNumber="";
$password="";
$confirmPassword="";

$fullNameError="";
$emailError="";
$phoneNumberError="";
$vehicleTypeError="";
$vehicleRegistrationNumberError="";
$passwordError="";
$confirmPasswordError="";

if($_SERVER["REQUEST_METHOD"]=="POST")
{

$fullName=$_POST["fullName"];
$email=$_POST["email"];
$phoneNumber=$_POST["phoneNumber"];
$vehicleType=$_POST["vehicleType"];
$vehicleRegistrationNumber=$_POST["vehicleRegistrationNumber"];
$password=$_POST["password"];
$confirmPassword=$_POST["confirmPassword"];


if(empty($fullName))
{
$fullNameError= "Enter your Name";
}

if(empty($email))
{
$emailError= "Enter Your Email";
}

if(empty($phoneNumber))
{
$phoneNumberError= "Enter Your Phone Number";
}

if(empty($vehicleType))
{
$vehicleTypeError= "Enter Your Vehicle Type";
}

if(empty($vehicleRegistrationNumber))
{
$vehicleRegistrationNumberError= "Enter Your Vehicle Registration Number";
}

if(empty($password))
{
$passwordError= "Enter Your Password";
}

if(empty($confirmPassword))
{
$confirmPasswordError= "Enter Your Confirm Password";
}


if($fullNameError=="" && $emailError=="" && $phoneNumberError=="" && $vehicleTypeError=="" && $vehicleRegistrationNumberError=="" && $passwordError=="" && $confirmPasswordError== "")
{

$check="SELECT * FROM account WHERE email ='$email'";

$result=mysqli_query($conn,$check);

if(mysqli_num_rows($result)>0)
{
$message="User Already Exists, Please Log in to Continue";
}

else
{

if($password != $confirmPassword)
{
$message= "Password and Confirm Password Must Be Same";
}

else
{

$password = password_hash($password, PASSWORD_DEFAULT);

$sql="INSERT INTO account(username,email,phone,vehicletype,vehicleregistrationnumber,pass)
VALUES('$fullName','$email','$phoneNumber','$vehicleType','$vehicleRegistrationNumber','$password')";

if(mysqli_query($conn,$sql))
{
$message="Registration Successful";
}
else
{
$message="Registration Failed: ".mysqli_error($conn);
}

}

}

}

}

?>

<!doctype html>
<html>

<head>

<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>Sign Up - Vehicle Fuel Management System</title>

<link rel="stylesheet" href="signup.css" />

</head>

<body>

<div class="top-bar"></div>

<div class="container">

<h2 class="title">Vehicle Fuel</h2>

<p class="subtitle">Management System</p>

<hr class="divider" />

<form id="signupForm" method="POST">

<!-- Full Name -->

<div class="form-group">

<label for="fullName">Full Name</label>

<input type="text" id="fullName" name="fullName" placeholder="Enter your full name" />
<p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo $fullNameError; ?></p>

</div>


<!-- Email -->

<div class="form-group">

<label for="email">Email</label>

<input type="email" id="email" name="email" placeholder="Enter your email" />
<p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo $emailError; ?></p>


</div>


<!-- Phone Number -->

<div class="form-group">

<label for="phone">Phone Number</label>

<input type="text" id="phone" name="phoneNumber" placeholder="Enter your phone number" />
<p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo $phoneNumberError; ?></p>


</div>


<!-- Vehicle Details -->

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
<p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo $vehicleTypeError; ?></p>


</div>


<div class="form-group">

<label for="vehicleNumber">Vehicle Registration Number</label>

<input
type="text"
id="vehicleNumber"
name="vehicleRegistrationNumber"
placeholder="Enter vehicle number"
/>
<p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo $vehicleRegistrationNumberError; ?></p>

</div>

</div>


<!-- Password -->

<div class="form-group">

<label for="password">Password</label>

<input
type="password"
id="password"
name="password"
placeholder="Enter your password"
/>
<p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo $passwordError; ?></p>


</div>


<!-- Confirm Password -->

<div class="form-group">

<label for="confirmPassword">Confirm Password</label>

<input
type="password"
id="confirmPassword"
name="confirmPassword"
placeholder="Re-enter your password"
/>
<p style="color: red; font-size: 15px; margin-top: 0px; margin-bottom: 0px;"><?php echo $confirmPasswordError; ?></p>

</div>


<button type="submit">Sign Up</button>

</form>

<p id="message"><?php echo $message; ?></p>

</div>

<script src="signup.js"></script>

</body>

</html>
