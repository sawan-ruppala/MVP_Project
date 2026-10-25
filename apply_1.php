<?php

//note to sawan, ensure its in every page
session_start();
include "db.php";

//if the user has not signed in yet
// will take them to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $_SESSION["address"] = $_POST['address'];
    $_SESSION["postal"] = $_POST['postal'];
    $_SESSION["title"] = $_POST['title'];
    $_SESSION["description"] = $_POST['description'];
    $_SESSION["hourly_cost"] = $_POST['hourly_cost'];

    header("Location: apply_2.php");
    exit;
}



?>


<!-- //boilerplate code  -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply- Part 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>


<body>
    <?php include "navbar.php"; ?>
    <div class="flex items-center justify-center min-h-screen bg-gray-100">
   
    <div class="w-full max-w-lg bg-white p-8 border border-gray-200 rounded-xl">
        
    <div class="text-2xl font-bold text-center text-black mb-8">Application - General Info</div>


        <form method="post">

            
            <label for="address" class="block text-xs text-gray-500 uppercase mb-1">Address</label>
            
            <input type="text" id="address" name="address" class="mb-4 w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md" required>

            <label for="postal" class="block text-xs text-gray-500 uppercase mb-1">Postal Code</label>
            <input type="text" id="postal" name="postal" class="mb-8 w-1/3 px-3 py-2 bg-gray-100 border border-gray-300 rounded-md" required>

            <label for="title" class="block text-xs text-gray-500 uppercase mb-1">Title</label>
            <input type="text" id="title" name="title" class="mb-4 w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md" required>

            <br>

            <label for="description" class="block text-xs text-gray-500 uppercase mb-1">Description</label>
            <textarea id="description" name="description" class="mb-8 w-full px-3 py-4 bg-gray-100 border border-gray-300 rounded-md" required></textarea>

            <label for="hourly_cost" class="block text-xs text-gray-500 uppercase mb-1">Hourly Cost ($)</label>
            <input type="number" id="hourly_cost" name="hourly_cost" step="0.01" class="mb-4 w-1/4 px-3 py-2 bg-gray-100 border border-gray-300 rounded-md" required>

            <br><br>
            <button type="submit" class="rounded-md px-4 py-2 text-white bg-slate-500 transition duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-slate-600">Next Step</button>
        </form>
    </div>
    </div>
</body>

</html>