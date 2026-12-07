<?php

//checks for if account status if user is logged, redirects otherwise
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$stmt = $conn->prepare("SELECT access FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();


//Checks users access if not admin redirect to main user page otherwise goes to user management
if (($user['access'] ?? '') != 'admin') {
    header("Location: map.php");
    exit();
}