<?php

session_start();
include "db.php";


$id        = $_POST["id"];
$driver_id = $_SESSION["user_id"];

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if(!isset($_POST["id"])) {
    header("Location: map.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST") {

//deletes from booking
$stmt = $conn->prepare("DELETE FROM booking WHERE id = ? AND driver_id = ?"
);

//uses id and driver id aka the user
$stmt->bind_param("ii", $id, $driver_id);
$stmt->execute();

header("Location: my_bookings.php");
exit();

}