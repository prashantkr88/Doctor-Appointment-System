<?php
session_start();
include "db.php";

if(!isset($_SESSION['patient_id']))
{
header("Location: login.php");
exit();
}

$patient_id = $_SESSION['patient_id'];

$sql = "SELECT doctors.name, doctors.specialization,
appointments.appointment_date, appointments.status
FROM appointments
JOIN doctors ON appointments.doctor_id = doctors.id
WHERE appointments.patient_id='$patient_id'";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Appointments</title>

<style>

body{
font-family:Arial;
background:url("image/back.jpg");
background-size:cover;
padding:40px;
}

/* Navigation */

.nav{
margin-bottom:20px;
}

.nav a{
padding:8px 14px;
background:#00c6ff;
color:white;
text-decoration:none;
border-radius:5px;
margin-right:10px;
}

.nav a:hover{
background:#0072ff;
}

/* Table */

table{
width:100%;
background:white;
border-collapse:collapse;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

th,td{
padding:12px;
text-align:center;
border-bottom:1px solid #ddd;
}

th{
background:#00c6ff;
color:white;
}

tr:hover{
background:#f2f2f2;
}

/* Status */

.pending{
color:orange;
font-weight:bold;
}

.approved{
color:green;
font-weight:bold;
}

</style>
</head>

<body>

<div class="nav">
<a href="dashboard.php">Dashboard</a>
<a href="book_appointment.php">Book Appointment</a>
<a href="logout.php">Logout</a>
</div>

<h2>My Appointments</h2>

<table>

<tr>
<th>Doctor</th>
<th>Specialization</th>
<th>Appointment Date</th>
<th>Status</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
$status_class = strtolower($row['status']);
?>

<tr>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['specialization']; ?></td>

<td><?php echo $row['appointment_date']; ?></td>

<td class="<?php echo $status_class; ?>">
<?php echo $row['status']; ?>
</td>

</tr>

<?php
}
?>

</table>

</body>
</html>