<?php

session_start();

if (!isset($_POST["name"])) {
    header("Location: map.php");
    exit();
}


echo $_POST["name"];


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>



<body>


<?php include "navbar.php"; ?>

<div class="min-h-screen bg-gray-100 py-10 px-4">
    <div class="max-w-4xl justify-center mx-auto">

        <a class="text-sm text-gray-500 hover:text-black" href="map.php">← Back to Map.PHP</a>

        <div class="mt-4 mb-6">
            <div class="text-xs text-gray-500 uppercase"><?php echo $_POST["name"]; ?></div>
            <div class="text-2xl font-bold text-black mt-2 pt-2">Book Driveway</div>
            <div class="text-sm text-gray-500">Sawan Street</div>
        </div>




    </div>
</div>

</body>
</html>