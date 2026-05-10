<?php

$conn = mysqli_connect("localhost","root","","notes_db");

if(!$conn){
die("Connection failed");
}

session_start();

?>