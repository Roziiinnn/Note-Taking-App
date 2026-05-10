<?php
include 'db.php';

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['add'])){

$title = $_POST['title'];
$content = $_POST['content'];
$category = $_POST['category'];

$sql = "INSERT INTO notes(user_id,title,content,category)
VALUES('$user_id','$title','$content','$category')";

mysqli_query($conn,$sql);

}

$notes = mysqli_query($conn,
"SELECT * FROM notes WHERE user_id='$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'DM Sans',sans-serif;
}

body{
background:#fffaf7;
padding:50px;
overflow-x:hidden;
position:relative;
color:#6f5d66;
}

body::before{
content:'';
position:fixed;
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
position:fixed;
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
max-width:1200px;
margin:auto;
}

.topbar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:35px;
flex-wrap:wrap;
gap:15px;
}

.topbar h1{
font-size:48px;
font-weight:700;
color:#7b5d68;
letter-spacing:-2px;
}

.actions{
display:flex;
gap:12px;
flex-wrap:wrap;
}

.action-btn{
text-decoration:none;
padding:14px 22px;
border-radius:18px;
background:white;
color:#ff8ab5;
font-weight:700;
box-shadow:0 8px 20px rgba(0,0,0,0.05);
transition:0.3s;
}

.action-btn:hover{
transform:translateY(-2px);
}

.card{
background:rgba(255,255,255,0.7);
padding:35px;
border-radius:35px;
backdrop-filter:blur(14px);
box-shadow:0 10px 40px rgba(0,0,0,0.05);
margin-bottom:35px;
border:1px solid rgba(255,255,255,0.8);
}

.card h3{
font-size:28px;
margin-bottom:22px;
color:#7b5d68;
}

input,
textarea{
width:100%;
padding:18px;
margin-bottom:18px;
border:none;
border-radius:18px;
background:white;
font-size:15px;
outline:none;
color:#7b5d68;
}

input::placeholder,
textarea::placeholder{
color:#c4a7b1;
}

textarea{
height:140px;
resize:none;
}

button{
padding:16px 28px;
border:none;
border-radius:18px;
background:linear-gradient(135deg,#ff9ec4,#ffb38a);
color:white;
font-size:15px;
font-weight:700;
cursor:pointer;
transition:0.3s;
}

button:hover{
transform:translateY(-2px);
}

table{
width:100%;
border-collapse:collapse;
overflow:hidden;
border-radius:20px;
}

table th{
background:#fff0f6;
padding:20px;
text-align:left;
font-weight:700;
color:#b97390;
}

table td{
padding:20px;
background:white;
border-bottom:1px solid #f4e7ec;
}

.action-links a{
text-decoration:none;
font-weight:700;
margin-right:14px;
}

.edit{
color:#ff8ab5;
}

.delete{
color:#ff7b7b;
}

.dataTables_wrapper{
margin-top:10px;
}

.dataTables_filter input{
border:none !important;
background:white !important;
border-radius:12px !important;
padding:10px !important;
outline:none !important;
}

.dataTables_length select{
border:none !important;
background:white !important;
border-radius:12px !important;
padding:8px !important;
}

</style>

</head>

<body>

<div class="container">

<div class="topbar">

<h1>My Notes</h1>

<div class="actions">

<a class="action-btn" href="chatbot.php">
AI Chatbot
</a>

<a class="action-btn" href="privacy.php">
Privacy Policy
</a>

<a class="action-btn"
href="delete_account.php"
onclick="return confirm('Delete your account permanently?')">
Delete Account
</a>

<a class="action-btn" href="logout.php">
Logout
</a>

</div>

</div>

<div class="card">

<h3>Create Note</h3>

<form method="POST">

<input type="text" name="title" placeholder="Title" required>

<textarea name="content" placeholder="Write your note..." required></textarea>

<input type="text" name="category" placeholder="Category">

<button name="add">Save Note</button>

</form>

</div>

<div class="card">

<table id="notesTable">

<thead>

<tr>
<th>Title</th>
<th>Content</th>
<th>Category</th>
<th>Date</th>
<th>Actions</th>
</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($notes)){ ?>

<tr>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['content']; ?></td>

<td><?php echo $row['category']; ?></td>

<td><?php echo $row['created_at']; ?></td>

<td class="action-links">

<a class="edit"
href="edit.php?id=<?php echo $row['id']; ?>">
Edit
</a>

<a class="delete"
href="delete.php?id=<?php echo $row['id']; ?>">
Delete
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<script>

$(document).ready(function () {

$('#notesTable').DataTable();

});

</script>

</body>
</html>