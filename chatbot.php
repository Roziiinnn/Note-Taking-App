<?php
include 'db.php';

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}

$response = "";

if(isset($_POST['send'])){

$message = strtolower(trim($_POST['message']));

if(str_contains($message,"hello") || str_contains($message,"hi")){
$response = "Hello!";
}

elseif(str_contains($message,"thanks") || str_contains($message,"thank you")){
$response = "You're welcome!";
}

elseif(str_contains($message,"bye")){
$response = "Goodbye!";
}

else{
$response = "I only understand: hello, thanks, and bye.";
}

}
?>

<!DOCTYPE html>
<html>

<head>

<title>AI Chatbot</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'DM Sans',sans-serif;
}

body{
background:#fffaf7;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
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
z-index:-1;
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
z-index:-1;
}

.card{
width:700px;
background:rgba(255,255,255,0.7);
padding:45px;
border-radius:35px;
backdrop-filter:blur(14px);
box-shadow:0 10px 40px rgba(0,0,0,0.05);
border:1px solid rgba(255,255,255,0.8);
}

h1{
font-size:48px;
margin-bottom:25px;
color:#7b5d68;
letter-spacing:-2px;
}

.chat{
background:white;
padding:22px;
border-radius:22px;
margin-bottom:20px;
line-height:1.8;
color:#7b5d68;
min-height:100px;
}

.user{
font-weight:700;
margin-bottom:10px;
color:#ff8ab5;
}

.bot{
color:#7b5d68;
}

input{
width:100%;
padding:18px;
border:none;
border-radius:18px;
background:white;
outline:none;
font-size:15px;
color:#7b5d68;
margin-top:15px;
}

input::placeholder{
color:#c4a7b1;
}

button{
margin-top:15px;
padding:16px 24px;
border:none;
border-radius:18px;
background:linear-gradient(135deg,#ff9ec4,#ffb38a);
color:white;
font-weight:700;
cursor:pointer;
}

a{
display:inline-block;
margin-top:25px;
text-decoration:none;
color:#ff8ab5;
font-weight:700;
}

</style>

</head>

<body>

<div class="card">

<h1>AI Chatbot</h1>

<div class="chat">

<?php if($response != ""){ ?>

<div class="user">
You: <?php echo $_POST['message']; ?>
</div>

<div class="bot">
AI: <?php echo $response; ?>
</div>

<?php } else { ?>

<div class="bot">
Say hello, thanks, or bye.
</div>

<?php } ?>

</div>

<form method="POST">

<input type="text"
name="message"
placeholder="Type something..."
required>

<button name="send">Send</button>

</form>

<a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>