<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ventraka_db";

$dbc = mysqli_connect($host, $user, $pass, $db) OR die('Could not connect to MySQL: ' . mysqli_connect_error());
mysqli_set_charset($dbc, 'utf8');

// Jembatan sementara agar file lama yang masih pakai $conn tetap jalan
$conn = $dbc;