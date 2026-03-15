<?php
session_start();
include "db.php";

if(!isset($_SESSION['patient_id']))
{
header("Location: login.php");
exit();
}

$doctor_id = $_GET['doctor_id'];
$patient_id = $_SESSION['patient_id'];

$success="";

if(isset($_POST['book']))
{
$date = $_POST['date'];

$sql = "INSERT INTO appointments(patient_id,doctor_id,appointment_date,status)
VALUES('$patient_id','$doctor_id','$date','Pending')";

mysqli_query($conn,$sql);

$success="Appointment Booked Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Book Appointment</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, Helvetica, sans-serif;
}

/* Background */

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:url("image/back.jpg");
background-size:cover;
background-position:center;
}

/* Container */

.container{
background:rgba(255,255,255,0.15);
backdrop-filter:blur(12px);
padding:40px;
border-radius:15px;
width:350px;
box-shadow:0 10px 30px rgba(0,0,0,0.4);
animation:fadeIn 1s ease;
}

/* Title */

.container h2{
text-align:center;
color:white;
margin-bottom:25px;
}

/* Input */

input{
width:100%;
padding:12px;
border:none;
border-radius:8px;
margin-bottom:20px;
font-size:15px;
outline:none;
}

/* Button */

button{
width:100%;
padding:12px;
background:#00c6ff;
border:none;
border-radius:8px;
color:white;
font-size:16px;
cursor:pointer;
transition:0.3s;
}

button:hover{
background:#0072ff;
transform:scale(1.05);
}

/* Success */

.success{
background:#4CAF50;
padding:10px;
text-align:center;
color:white;
margin-bottom:15px;
border-radius:6px;
}

/* Back link */

.back{
display:block;
text-align:center;
margin-top:15px;
color:white;
text-decoration:none;
}

/* Animation */

@keyframes fadeIn{
from{
opacity:0;
transform:translateY(20px);
}
to{
opacity:1;
transform:translateY(0);
}
}

/* Responsive */

@media(max-width:500px){
.container{
width:90%;
padding:30px;
}
}

</style>

</head>

<body>

<div class="container">

<h2>Select Appointment Date</h2>

<?php if($success!=""){ ?>
<div class="success"><?php echo $success; ?></div>
<?php } ?>

<form method="POST">

<input type="date" name="date" required>

<button type="submit" name="book">Book Appointment</button>

</form>

<a class="back" href="book_appointment.php">← Back to Doctors</a>

</div>

</body>
</html>