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

        $image = $_SESSION["user_id"] . ".png";
        $pdf = $_SESSION["user_id"] . ".pdf";


        $image_path = "driveway_pics/". $image;
        $pdf_path = "ownership/". $pdf;

        //https://www.w3schools.com/php/func_filesystem_move_uploaded_file.asp
        //Used in previous web application class, it moves the image to the folder.
        //https://stackoverflow.com/a/59892716
        move_uploaded_file($_FILES["image"]["tmp_name"], $image_path);
        move_uploaded_file($_FILES["ownership"]["tmp_name"], $pdf_path);

        
        echo "all done for moving files, its tested";

     $stmt = $conn->prepare("INSERT INTO application (owner_id, address, postal, title, description, hourly_cost, ownership,image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    //binding param part,, very long binding 
     $stmt -> bind_param("isssssss", $_SESSION['user_id'], $_SESSION['address'], 

    $_SESSION['postal'], $_SESSION['title'], $_SESSION['description'], $_SESSION['hourly_cost'], $pdf, $image);


     echo "all done for testing it sends to db";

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

    <form method="post" enctype="multipart/form-data">
        <label>Image (PNG for testing)</label><br>
        <input type="file" name="image" accept=".png" required><br><br>

        <label>Proof of Ownership (PDF for testing)</label><br>
        <input type="file" name="ownership" accept=".pdf" required><br><br>

        <a href="apply_1.php">Redo Part 1</a>
        <button type="submit">Submit Application</button>
    </form>


</body>

</html>