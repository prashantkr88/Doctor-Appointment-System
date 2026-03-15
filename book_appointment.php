<?php
session_start();
include "db.php";

if(!isset($_SESSION['patient_id']))
{
header("Location: login.php");
exit();
}

$sql = "SELECT * FROM doctors";
$result = mysqli_query($conn,$sql);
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

body{
background:url("image/back.jpg");
background-size:cover;
background-position:center;
min-height:100vh;
padding:40px;
}

/* Back Button */

.back-btn{
display:inline-block;
margin-bottom:20px;
padding:10px 18px;
background:#00c6ff;
color:white;
text-decoration:none;
border-radius:6px;
transition:0.3s;
}

.back-btn:hover{
background:#0072ff;
}

/* Title */

.title{
text-align:center;
color:white;
margin-bottom:40px;
}

/* Container */

.container{
display:flex;
flex-wrap:wrap;
justify-content:center;
gap:25px;
}

/* Doctor Card */

.card{
background:rgba(255,255,255,0.9);
width:260px;
padding:25px;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
text-align:center;
transition:0.3s;
}

.card:hover{
transform:translateY(-10px);
box-shadow:0 15px 35px rgba(0,0,0,0.4);
}

/* Doctor Image */

.card img{
width:90px;
height:90px;
border-radius:50%;
margin-bottom:15px;
}

/* Doctor Name */

.card h3{
margin-bottom:10px;
}

/* Text */

.card p{
margin:5px 0;
color:#444;
}

/* Button */

.card a{
display:inline-block;
margin-top:15px;
padding:10px 18px;
background:#00c6ff;
color:white;
text-decoration:none;
border-radius:6px;
transition:0.3s;
}

.card a:hover{
background:#0072ff;
}

/* Responsive */

@media(max-width:768px){
.container{
flex-direction:column;
align-items:center;
}
}

</style>

</head>

<body>

<a href="dashboard.php" class="back-btn">← Back to Dashboard</a>

<h2 class="title">Available Doctors</h2>

<div class="container">

<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<div class="card">
<img src="image/doctors/<?php echo $row['image']; ?>" alt="Doctor">

<h3><?php echo $row['name']; ?></h3>

<p><strong>Specialization:</strong> <?php echo $row['specialization']; ?></p>

<p><strong>Available:</strong> <?php echo $row['available_day']; ?></p>

<a href="appointment_form.php?doctor_id=<?php echo $row['id']; ?>">
Book Appointment
</a>

</div>

<?php
}
?>

</div>

</body>
</html>