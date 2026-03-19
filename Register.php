<?php
include "db.php";

if(isset($_POST['name'])){

$name = $_POST['name'];
$email = $_POST['email'];
$username = $_POST['username'];


$sql = "INSERT INTO students (name,email,username,status)
VALUES ('$name','$email','$username','pending')";

$result = mysqli_query($conn,$sql);

if($result){
echo "<script>alert('Registered Successfully! Wait for Admin Approval');</script>";
}else{
echo "Error: ".mysqli_error($conn);
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Register</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;

background-image:url('20.jpg');
background-size:cover;
background-position:center;
background-repeat:no-repeat;
}

/* REGISTER BOX */

.box{
width:420px;
padding:40px;

background: rgba(255,255,255,0.15);
backdrop-filter: blur(10px);

border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.3);

color:white;
text-align:center;

animation:fadeIn 1s ease;
}



@keyframes fadeIn{
from{
opacity:0;
transform:translateY(30px);
}
to{
opacity:1;
transform:translateY(0);
}
}

h2{
margin-bottom:20px;
}

h2{
margin-bottom:20px;
color:black;
}

input{
width:100%;
padding:12px;
margin:10px 0;

border:none;
border-radius:8px;

outline:none;

background:rgba(255,255,255,0.8);
}

/* BUTTON */

button{
width:100%;
padding:12px;
margin-top:10px;

border:none;
border-radius:8px;

background:linear-gradient(45deg,#0d5c90,#2980b9);
color:white;

font-size:16px;
cursor:pointer;

transition:0.3s;
}

button:hover{
transform:scale(1.05);
background:linear-gradient(45deg,#2980b9,#0d5c90);
}

/* TAKE EXAM BUTTON */

.takebtn{
display:block;
margin-top:15px;

background:#27ae60;
padding:12px;

border-radius:8px;

color:white;
text-decoration:none;

transition:0.3s;
}

.takebtn:hover{
background:#2ecc71;
transform:scale(1.05);
}

/* LOGIN BUTTON */

.loginbtn{
display:block;
margin-top:10px;

background:#34495e;
padding:12px;

border-radius:8px;

color:white;
text-decoration:none;

transition:0.3s;
}

.loginbtn:hover{
background:#2c3e50;
transform:scale(1.05);
}

</style>

</head>

<body>

<div class="box">

<h2>Student Register</h2>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="text" name="username" placeholder="Username" required>

<button type="submit">Register</button>

</form>

<a href="Take_exam.php" class="takebtn">Take Exam</a>

<a href="Login.php" class="loginbtn">Back to Login</a>

</div>

</body>
</html>