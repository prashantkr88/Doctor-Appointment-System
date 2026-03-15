<?php
session_start();
include "db.php";

if(!isset($_SESSION['patient_id']))
{
header("Location: login.php");
exit();
}

$patient_id = $_SESSION['patient_id'];

/* Statistics */
$total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM appointments WHERE patient_id='$patient_id'"));
$pending = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM appointments WHERE patient_id='$patient_id' AND status='Pending'"));
$completed = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM appointments WHERE patient_id='$patient_id' AND status='Completed'"));

/* Upcoming appointment */
$upcoming = mysqli_query($conn,"
SELECT doctors.name, appointments.appointment_date, appointments.status
FROM appointments
JOIN doctors ON appointments.doctor_id = doctors.id
WHERE appointments.patient_id='$patient_id'
ORDER BY appointment_date ASC LIMIT 1
");

$next = mysqli_fetch_assoc($upcoming);

/* Recent appointments */
$recent = mysqli_query($conn,"
SELECT doctors.name, appointments.appointment_date, appointments.status
FROM appointments
JOIN doctors ON appointments.doctor_id = doctors.id
WHERE appointments.patient_id='$patient_id'
ORDER BY appointment_date DESC LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Patient Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins', sans-serif;
}

body{
display:flex;
min-height:100vh;
background:url("image/back.jpg");
background-size:cover;
background-position:center;
}

/* Sidebar */

.sidebar{
width:230px;
background:rgba(0,0,0,0.85);
color:white;
padding-top:30px;
position:fixed;
height:100%;
transition:0.3s;
}

.sidebar h2{
text-align:center;
margin-bottom:35px;
font-weight:600;
letter-spacing:1px;
}

.sidebar a{
display:block;
padding:15px 25px;
color:white;
text-decoration:none;
transition:0.3s;
font-size:15px;
}

.sidebar a:hover{
background:#00c6ff;
padding-left:35px;
}

/* Main */

.main{
margin-left:230px;
padding:40px;
width:100%;
animation:fadeIn 0.8s ease;
}

/* Welcome */

.welcome{
background:rgba(255,255,255,0.25);
backdrop-filter:blur(10px);
padding:25px;
border-radius:12px;
color:white;
margin-bottom:30px;
box-shadow:0 5px 20px rgba(0,0,0,0.25);
}

.welcome h1{
font-weight:600;
}

/* Action Cards */

.cards{
display:flex;
flex-wrap:wrap;
gap:20px;
margin-bottom:30px;
}

.card{
background:white;
width:220px;
padding:25px;
border-radius:12px;
box-shadow:0 8px 25px rgba(0,0,0,0.2);
text-align:center;
transition:0.3s;
}

.card:hover{
transform:translateY(-8px);
box-shadow:0 15px 30px rgba(0,0,0,0.35);
}

.card h3{
margin-bottom:10px;
font-weight:500;
}

.card a{
display:inline-block;
margin-top:12px;
padding:8px 16px;
background:linear-gradient(135deg,#00c6ff,#0072ff);
color:white;
text-decoration:none;
border-radius:6px;
transition:0.3s;
font-size:14px;
}

.card a:hover{
transform:scale(1.05);
}

/* Statistics */

.stats{
display:flex;
gap:20px;
margin-bottom:30px;
}

.stat-card{
background:white;
padding:20px;
border-radius:12px;
width:180px;
text-align:center;
box-shadow:0 6px 18px rgba(0,0,0,0.2);
transition:0.3s;
}

.stat-card:hover{
transform:translateY(-5px);
}

.stat-card h3{
font-size:15px;
font-weight:500;
}

.stat-card p{
font-size:30px;
font-weight:600;
margin-top:8px;
color:#0072ff;
}

/* Upcoming */

.upcoming{
background:white;
padding:20px;
border-radius:12px;
margin-bottom:30px;
box-shadow:0 6px 18px rgba(0,0,0,0.2);
}

.upcoming h3{
margin-bottom:10px;
}

/* Table */

table{
width:100%;
background:white;
border-collapse:collapse;
border-radius:10px;
overflow:hidden;
box-shadow:0 6px 18px rgba(0,0,0,0.2);
}

th, td{
padding:12px;
border-bottom:1px solid #eee;
text-align:center;
}

th{
background:linear-gradient(135deg,#00c6ff,#0072ff);
color:white;
font-weight:500;
}

tr:hover{
background:#f4faff;
}

/* Status */

.status-pending{
color:#ff9800;
font-weight:600;
}

.status-completed{
color:#2ecc71;
font-weight:600;
}

/* Animation */

@keyframes fadeIn{
from{
opacity:0;
transform:translateY(10px);
}
to{
opacity:1;
transform:translateY(0);
}
}

/* Responsive */

@media(max-width:768px){

.sidebar{
width:100%;
height:auto;
position:relative;
}

.main{
margin-left:0;
}

.stats{
flex-wrap:wrap;
}

.cards{
justify-content:center;
}

}
</style>

</head>

<body>

<div class="sidebar">

<h2>HealthCare+</h2>

<a href="dashboard.php">Dashboard</a>
<a href="book_appointment.php">Book Appointment</a>
<a href="my_appointments.php">My Appointments</a>
<a href="logout.php">Logout</a>

</div>

<div class="main">

<div class="welcome">
<h1>Welcome, <?php echo $_SESSION['patient_name']; ?> 👋</h1>
<p>Manage your appointments easily from your dashboard.</p>
</div>

<!-- Statistics -->

<div class="stats">

<div class="stat-card">
<h3>Total Appointments</h3>
<p><?php echo $total; ?></p>
</div>

<div class="stat-card">
<h3>Pending</h3>
<p><?php echo $pending; ?></p>
</div>

<div class="stat-card">
<h3>Completed</h3>
<p><?php echo $completed; ?></p>
</div>

</div>

<!-- Action Cards -->

<div class="cards">

<div class="card">
<h3>Book Appointment</h3>
<p>Schedule a new doctor appointment.</p>
<a href="book_appointment.php">Book Now</a>
</div>

<div class="card">
<h3>My Appointments</h3>
<p>View your upcoming appointments.</p>
<a href="my_appointments.php">View</a>
</div>

<div class="card">
<h3>Logout</h3>
<p>Securely logout from your account.</p>
<a href="logout.php">Logout</a>
</div>

</div>

<!-- Upcoming Appointment -->

<div class="upcoming">

<h3>Upcoming Appointment</h3>

<?php if($next){ ?>

<p><strong>Doctor:</strong> <?php echo $next['name']; ?></p>
<p><strong>Date:</strong> <?php echo $next['appointment_date']; ?></p>

<span class="status-<?php echo strtolower($next['status']); ?>">
<?php echo $next['status']; ?>
</span>

<?php } else { ?>

<p>No upcoming appointments.</p>

<?php } ?>

</div>

<!-- Recent Appointments -->

<h3>Recent Appointments</h3>

<table>

<tr>
<th>Doctor</th>
<th>Date</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($recent)){ ?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['appointment_date']; ?></td>
<td class="status-<?php echo strtolower($row['status']); ?>">
<?php echo $row['status']; ?>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>