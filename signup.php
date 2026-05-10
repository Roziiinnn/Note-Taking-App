<?php
include 'db.php';

if(isset($_POST['signup'])){

$username = $_POST['username'];
$email = $_POST['email'];

$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO users(username,email,password)
VALUES('$username','$email','$password')";

mysqli_query($conn,$sql);

header("Location: login.php");

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Signup</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'DM Sans',sans-serif;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:#fffaf7;
overflow:hidden;
position:relative;
}

body::before{
content:'';
position:absolute;
width:500px;
height:500px;
background:#ffd9ec;
border-radius:50%;
filter:blur(130px);
top:-220px;
right:-120px;
opacity:0.7;
}

body::after{
content:'';
position:absolute;
width:450px;
height:450px;
background:#ffe6c7;
border-radius:50%;
filter:blur(130px);
bottom:-180px;
left:-120px;
opacity:0.7;
}

.card{
position:relative;
width:430px;
padding:50px;
background:rgba(255,255,255,0.7);
border:1px solid rgba(255,255,255,0.8);
border-radius:35px;
backdrop-filter:blur(14px);
box-shadow:0 10px 40px rgba(0,0,0,0.06);
z-index:2;
}

.small{
font-size:12px;
letter-spacing:2px;
text-transform:uppercase;
color:#d48ca6;
margin-bottom:14px;
}

h2{
font-size:46px;
font-weight:700;
color:#7b5d68;
margin-bottom:30px;
letter-spacing:-2px;
}

input{
width:100%;
padding:18px;
margin-bottom:16px;
border:none;
border-radius:18px;
background:#fff;
font-size:15px;
outline:none;
color:#7b5d68;
}

input::placeholder{
color:#c4a7b1;
}

button{
width:100%;
padding:18px;
border:none;
border-radius:18px;
background:linear-gradient(135deg,#ff9ec4,#ffb38a);
color:white;
font-size:15px;
font-weight:700;
cursor:pointer;
}

.bottom{
margin-top:24px;
text-align:center;
font-size:14px;
color:#9f8a92;
}

a{
text-decoration:none;
color:#ff8ab5;
font-weight:700;
}

</style>

</head>

<body>

<div class="card">

<div class="small">new account</div>

<h2>Sign Up</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="signup">Create Account</button>

</form>

<div class="bottom">

Already have an account?
<a href="login.php">Login</a>

</div>

</div>

</body>
</html>