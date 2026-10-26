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


//if user hasn't done step 1 yet
if (!isset($_SESSION['address'])) {
    header("Location: apply_step1.php");
    exit();
}




if ($_SERVER['REQUEST_METHOD'] == 'POST') {

//Both of these comments were used to check if the image is a correct file type.
    //https://stackoverflow.com/a/15595610
    if ($_FILES["image"]["type"] != "image/png") {
        echo "Image must be a PNG.";
    }

    //https://stackoverflow.com/a/15595610
    //https://stackoverflow.com/a/52166378
    if ($_FILES["ownership"]["type"] != "application/pdf") {
        echo "Proof of ownership must be a PDF.";
    }

    else {

        $image = $_SESSION["user_id"] . ".png";
        $pdf = $_SESSION["user_id"] . ".pdf";


        $image_path = "driveway_pics/". $image;
        $pdf_path = "ownership/". $pdf;

        //https://www.w3schools.com/php/func_filesystem_move_uploaded_file.asp
        //Used in previous web application class, it moves the image to the folder.
        //https://stackoverflow.com/a/59892716
        move_uploaded_file($_FILES["image"]["tmp_name"], $image_path);
        move_uploaded_file($_FILES["ownership"]["tmp_name"], $pdf_path);

     $stmt = $conn->prepare("INSERT INTO application (owner_id, address, postal, title, description, hourly_cost, ownership,image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    //binding param part,, very long binding 
     $stmt -> bind_param("isssssss", $_SESSION['user_id'], $_SESSION['address'], 

    $_SESSION['postal'], $_SESSION['title'], $_SESSION['description'], $_SESSION['hourly_cost'], $pdf, $image);

    $stmt->execute();

    //clear session variables for the next application if same users has multiple driveways to apply for
    unset($_SESSION['address']);
    unset($_SESSION['postal']);
    unset($_SESSION['title']);
    unset($_SESSION['description']);
    unset($_SESSION['hourly_cost']);

    header("Location: my_listings.php");

    }


}

?>


<!-- //boilerplate code  -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply- Part 2</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>


<body>

<?php include "navbar.php"; ?>

 <div class="flex items-center justify-center min-h-screen bg-gray-100">
   
    <div class="w-full max-w-lg bg-white p-8 border border-gray-200 rounded-xl">
        
    <div class="text-2xl font-bold text-center text-black mb-8">Application - Ownership Docs</div>


    <form method="post" enctype="multipart/form-data">
        <label class="block text-xs text-gray-500 uppercase mb-1">Image (PNG for testing)</label><br>
        <input type="file" name="image" class="mb-4 w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md"  accept=".png" required><br><br>

        <label class="block text-xs text-gray-500 uppercase mb-1">Proof of Ownership (PDF for testing)</label><br>
        <input type="file" name="ownership" class="mb-4 w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md" accept=".pdf" required><br><br>

        <div class="flex justify-between">
        <a href="apply_1.php" class="bg-slate-600 hover:bg-rose-700 text-white font-bold py-2 px-4 rounded">
            Redo Part 1
        </a>

        <button type="submit" class="bg-slate-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Submit Application
        </button>
        </div>
    </form>
</div>
</div>


</body>

</html>