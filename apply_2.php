<?php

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

    <form method="post" enctype="multipart/form-data">
        <label>Image (PNG for testing)</label><br>
        <input type="file" name="image" accept=".png" required><br><br>

        <label>Proof of Ownership (PDF for testing)</label><br>
        <input type="file" name="ownership" accept=".pdf" required><br><br>

        <a href="apply_step1.php">Redo Part 1</a>
        <button type="submit">Submit Application</button>
    </form>


</body>

</html>