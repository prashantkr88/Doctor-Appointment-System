<?php
include "db.php";

if(isset($_POST['register']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];

$sql="INSERT INTO patients(name,email,password)
VALUES('$name','$email','$password')";

mysqli_query($conn,$sql);

$success="Registered Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register | Doctor Appointment</title>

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

/* Glassmorphism form */

.container{

background:rgba(255,255,255,0.15);
backdrop-filter:blur(10px);
padding:40px;
border-radius:15px;
width:350px;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
animation:fadeIn 1s ease;

}

/* Title */

.container h2{
text-align:center;
margin-bottom:25px;
color:white;
}

/* Inputs */

.input-group{
margin-bottom:18px;
}

.input-group input{

width:100%;
padding:12px;
border:none;
border-radius:8px;
outline:none;
font-size:15px;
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

/* Message */

.success{
background:#4CAF50;
padding:10px;
color:white;
text-align:center;
margin-bottom:15px;
border-radius:6px;
}

/* Login link */

.login-link{
text-align:center;
margin-top:15px;
color:white;
}

.login-link a{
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

<h2>Create Account</h2>

<?php if(isset($success)){ ?>

<div class="success"><?php echo $success; ?></div>

<?php } ?>

<form method="POST">

<div class="input-group">
<input type="text" name="name" placeholder="Full Name" required>
</div>

<div class="input-group">
<input type="email" name="email" placeholder="Email Address" required>
</div>

<div class="input-group">
<input type="password" id="password" name="password" placeholder="Password" required>
</div>

<button type="submit" name="register">Register</button>

</form>

<div class="login-link">
Already have an account? <a href="login.php">Login</a>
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