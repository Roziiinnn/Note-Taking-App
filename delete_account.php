<?php
include 'db.php';

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['delete_account'])){

$stars = $_POST['stars'];
$feedback = $_POST['feedback'];

$file = fopen("feedback.txt","a");

fwrite($file,
"Delete Account Feedback\nStars: ".$stars."\nFeedback: ".$feedback."\n-------------------\n"
);

fclose($file);

mysqli_query($conn,"DELETE FROM notes WHERE user_id='$user_id'");

mysqli_query($conn,"DELETE FROM users WHERE id='$user_id'");

session_destroy();

header("Location: signup.php");

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Delete Account</title>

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
width:500px;
padding:45px;
background:rgba(255,255,255,0.7);
border-radius:35px;
backdrop-filter:blur(14px);
box-shadow:0 10px 40px rgba(0,0,0,0.05);
border:1px solid rgba(255,255,255,0.8);
}

h1{
font-size:42px;
margin-bottom:20px;
color:#7b5d68;
}

p{
color:#9f8a92;
margin-bottom:20px;
line-height:1.7;
}

select,
textarea{
width:100%;
padding:18px;
border:none;
border-radius:18px;
background:white;
margin-top:15px;
outline:none;
font-size:15px;
}

textarea{
height:130px;
resize:none;
}

button{
width:100%;
padding:18px;
margin-top:20px;
border:none;
border-radius:18px;
background:linear-gradient(135deg,#ff7f9f,#ff9f7a);
color:white;
font-size:15px;
font-weight:700;
cursor:pointer;
}

</style>

</head>

<body>

<div class="card">

<h1>Delete Account</h1>

<p>
Before deleting your account, please rate your experience and leave feedback.
</p>

<form method="POST">

<select name="stars" required>
<option value="">Choose Rating</option>
<option>⭐</option>
<option>⭐⭐</option>
<option>⭐⭐⭐</option>
<option>⭐⭐⭐⭐</option>
<option>⭐⭐⭐⭐⭐</option>
</select>

<textarea
name="feedback"
placeholder="Tell us what could be improved..."
required></textarea>

<button name="delete_account">
Delete My Account
</button>

</form>

</div>

</body>
</html>