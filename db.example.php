<?php
// db.example.php 
$host = "localhost";
$user = "root";
$pass = "";          
$db   = "cos_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB connection failed");
}
?>
