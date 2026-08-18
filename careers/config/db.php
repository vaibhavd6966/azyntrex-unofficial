<?php

// DATABASE CONFIGURATION

$host = "localhost";
$user = "";
$password = "";
$database = "";

// CREATE CONNECTION

$conn = new mysqli($host, $user, $password, $database);

// CHECK CONNECTION

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

?>