<!DOCTYPE html>
<html>

<head>

<title>Privacy Policy</title>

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
padding:60px;
color:#6f5d66;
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

.container{
max-width:900px;
margin:auto;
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

h3{
margin-top:25px;
margin-bottom:12px;
color:#d48ca6;
font-size:24px;
}

p{
line-height:1.9;
margin-bottom:15px;
font-size:15px;
}

a{
text-decoration:none;
color:#ff8ab5;
font-weight:700;
}

</style>

</head>

<body>

<div class="container">

<h1>Privacy Policy</h1>

<p>
Your notes and account information are stored securely.
</p>

<h3>Information We Store</h3>

<p>
We store your username, email, encrypted password, and notes.
</p>

<h3>Security</h3>

<p>
Passwords are encrypted using PHP password hashing.
</p>

<h3>Your Rights</h3>

<p>
You may delete your account anytime.
</p>

<br>

<a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>