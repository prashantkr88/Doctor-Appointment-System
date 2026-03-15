<!DOCTYPE html>
<html>
<head>

<title>Doctor Appointment System</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

/* Background */

body{
background:url('image/back.jpg');
background-size:cover;
background-position:center;
height:100vh;
}

/* Header */

header{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 60px;
background:rgba(0,0,0,0.7);
}

.logo{
color:white;
font-size:26px;
font-weight:bold;
}

/* Navigation */

nav a{
color:white;
text-decoration:none;
margin:0 15px;
font-size:18px;
transition:0.3s;
}

nav a:hover{
color:#00e5ff;
}

/* Hero Section */

.hero{
height:80vh;
display:flex;
flex-direction:column;
justify-content:center;
align-items:center;
text-align:center;
color:white;
animation:fadeIn 2s;
}

.hero h1{
font-size:50px;
margin-bottom:20px;
}

.hero p{
font-size:20px;
margin-bottom:30px;
}

/* Button */

.btn{
padding:12px 30px;
background:#00bcd4;
color:white;
text-decoration:none;
border-radius:30px;
font-size:18px;
transition:0.3s;
}

.btn:hover{
background:#0097a7;
transform:scale(1.1);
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

</style>

</head>

<body>

<header>

<h2 class="logo">HealthCare+</h2>

<nav>

<a href="index.php">Home</a>
<a href="register.php">Register</a>
<a href="login.php">Login</a>

</nav>

</header>

<section class="hero">

<h1>Doctor Appointment Booking System</h1>

<p>Book appointments with trusted doctors anytime</p>

<a href="register.php" class="btn">Get Started</a>

</section>

</body>
</html>