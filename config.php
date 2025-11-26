<?php
$host = "localhost";
$user = "root";       // change if you set MySQL user
$pass = "";           // change if you set MySQL password
$db   = "studio360";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

session_start();
?>
