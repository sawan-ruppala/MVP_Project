<?php

//used to connect to the database
//ideally should be hidden in gitignore, but for collaboration purposes, it is not hidden
$server = "localhost"; 
$username = "root"; 
$password = ""; 
$database = "mvp_db";

$conn = new mysqli($server, $username, $password, $database);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>

 