<?php

$host = "localhost";
$port = 3307;
$user = "root";
$pass = "";
$dbname = "pet_adoption";

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {

	die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>