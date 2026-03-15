<?php
session_start();
include "db.php";

$error="";

if(isset($_POST['login']))
{
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM patients WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{
$row = mysqli_fetch_assoc($result);

$_SESSION['patient_id'] = $row['id'];
$_SESSION['patient_name'] = $row['name'];

header("Location: dashboard.php");
exit();
}
else
{
$error="Invalid Email or Password";
}
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login | Doctor Appointment</title>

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

/* Glass container */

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
margin-bottom:25px;
color:white;
}

/* Input groups */

.input-group{
margin-bottom:18px;
}

.input-group input{
width:100%;
padding:12px;
border:none;
border-radius:8px;
font-size:15px;
outline:none;
}

.input-group input:focus{
box-shadow:0 0 8px #00e5ff;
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

/* Error message */

.error{
background:#e74c3c;
padding:10px;
color:white;
text-align:center;
margin-bottom:15px;
border-radius:6px;
}

/* Register link */

.register-link{
text-align:center;
margin-top:15px;
color:white;
}

.register-link a{
color:#00e5ff;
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

<h2>Patient Login</h2>

<?php if($error!=""){ ?>

<div class="error"><?php echo $error; ?></div>

<?php } ?>

<form method="POST">

<div class="input-group">
<input type="email" name="email" placeholder="Enter Email" required>
</div>

<div class="input-group">
<input type="password" id="password" name="password" placeholder="Enter Password" required>
</div>

<button type="submit" name="login">Login</button>

</form>

<div class="register-link">
Don't have an account? <a href="register.php">Register</a>
</div>

</div>

<script>

/* Show / Hide password */

const password = document.getElementById("password");

password.addEventListener("dblclick", function(){

if(password.type === "password"){
password.type = "text";
}else{
password.type = "password";
}

});

</script>

</body>
</html>