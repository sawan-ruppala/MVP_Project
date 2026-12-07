<?php

//session starts
session_start();
include "db.php";

//if user hasnt signed in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

   //validation for support form
   //for some reason, it doesnt work unless i check isset for the id, even though it should be set from my_bookings.php
    if (isset($_POST["id"])) {
        $_SESSION["bookid"] = (int) $_POST["id"];
    }
    
    //if user submits the support form
    if (isset($_POST["sendsupport"])) {

    if ($_FILES["image"]["type"] != "image/png") {
        $error = "Image must be a PNG.";
    }

    if($error =="") {

    //gets the booking id, title and description from the form
        $id    = (int) ($_SESSION["bookid"] ?? 0);
        $title = $_POST["title"];
        $desc  = $_POST["description"];
        $user_id = $_SESSION["user_id"];

        $image = $_SESSION["user_id"]. rand(1,9) . uniqid() . ".png";
        $image_path = "problem/". $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $image_path);


            
        $stmt = $conn->prepare("INSERT INTO report (booking_id, title, description, problem, user_id) VALUES (?, ?, ?, ?, ?)");
            
        $stmt->bind_param("isssi", $id, $title, $desc, $image, $user_id);
        
        $stmt->execute();

        //once done, unsets the booking id part and sends back to booking

        unset($_SESSION["bookid"]);

        //goes to user bookings
        header("Location: my_bookings.php");
        exit();
    }
    }
}

//if user tries to access the support.php without in dashboard
//redirects them back
if (empty($_SESSION["bookid"])) {

    header("Location: my_bookings.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>


<body>


    <?php include "navbar.php"; ?>

    <div class="flex flex-col items-center min-h-screen bg-gray-100">

        <div class="mt-16 text-left text-2xl font-bold text-black mb-1">Support</div>
        <p class="text-sm text-left text-gray-500 mb-6">Use this Form to Submit a Formal Complaint</p>

        <div class="w-full max-w-md bg-white p-8 border border-gray-200 rounded-xl">

            <form method="POST" enctype="multipart/form-data" class="space-y-4">

                <div>
                    <label for="title" class="block text-xs text-gray-500 uppercase mb-1">Title of Issue</label>
                    <input type="text" id="title" name="title" required
                        class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md">
                </div>


                <div>
                    <label for="description" class="block text-xs text-gray-500 uppercase mb-1">Describe Issue</label>
                    <input type="text" id="description" name="description" required
                        class="w-full px-4 py-16 bg-gray-100 border border-gray-300 rounded-md">
                </div>

                 <div>
                <label for="image" class="block text-xs text-gray-500 uppercase mb-1">Photo of Problem (PNG)</label>
                <input type="file" id="image" name="image" required accept=".png" class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md">
            </div>

                <br>


                <button type="submit" name="sendsupport" class="w-full mt-4 bg-black text-white py-2 rounded-md hover:bg-gray-800">
                    Submit Report
                </button>

            </form>

        </div>
    </div>
</body>

</html>