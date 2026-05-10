<?php
include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM notes WHERE id=$id");

$note = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$title = $_POST['title'];
$content = $_POST['content'];
$category = $_POST['category'];

mysqli_query($conn,"
UPDATE notes
SET
title='$title',
content='$content',
category='$category'
WHERE id=$id
");

header("Location: dashboard.php");

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Note</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Inter',sans-serif;
}

body{
background:#f3f4f6;
padding:40px;
}

.container{
max-width:700px;
margin:auto;
}

.card{
background:white;
padding:35px;
border-radius:24px;
box-shadow:0 10px 30px rgba(0,0,0,0.07);
}

h2{
margin-bottom:25px;
font-size:30px;
color:#111827;
}

input, textarea{
width:100%;
padding:16px;
margin-bottom:18px;
border:none;
background:#f3f4f6;
border-radius:16px;
font-size:15px;
outline:none;
}

textarea{
height:160px;
resize:none;
}

button{
padding:16px 24px;
border:none;
border-radius:16px;
background:#111827;
color:white;
font-size:15px;
cursor:pointer;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<h2>Edit Note</h2>

<form method="POST">

<input
type="text"
name="title"
value="<?php echo $note['title']; ?>"
required
>

<textarea
name="content"
required
><?php echo $note['content']; ?></textarea>

<input
type="text"
name="category"
value="<?php echo $note['category']; ?>"
>

<button name="update">Update Note</button>

</form>

</div>

</div>

</body>
</html>