<?php

$host = "localhost";

$user = "";

$password = "";

$database = "";

$conn = new mysqli(
$host,
$user,
$password,
$database
);

if($conn->connect_error){

    die(
    "Database Connection Failed : "
    . $conn->connect_error
    );
}

?>