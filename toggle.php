<?php

session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)($_POST["id"]);
    $status = $_POST["status"];

    //if the status is open or closed, then update the driveway status
    if ($status =="open" || $status =="closed" ) {
        
    //updates regardless, switches the status based on the opposite
        $stmt = $conn->prepare("UPDATE driveways SET status = ? WHERE id = ? AND owner_id = ?");
        $stmt->bind_param("sii", $status, $id, $_SESSION["user_id"]);
        $stmt->execute();
    }
}

header("Location: my_driveway.php");
exit;