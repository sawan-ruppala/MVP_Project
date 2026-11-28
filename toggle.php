<?php

session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"]);
    $status = $_POST["status"];

    
    if ($id > 0 && ($status =="open" || $status =="closed" )) {
        
        $stmt = $conn->prepare("UPDATE driveways SET status = ? WHERE id = ? AND owner_id = ?");
        $stmt->bind_param("sii", $status, $id, $_SESSION["user_id"]);
        $stmt->execute();
    }
}

header("Location: my_driveway.php");
exit;