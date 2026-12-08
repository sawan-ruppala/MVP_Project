<?php

require_once 'camera_api_requester.php';

// Capture output from other functions
ob_start();

// $img = 'test1.jpg';  // *** Uncomment and modify this value to test different images manually ***
// recognizer($img);    // *** Uncomment to manually test ***

check_camera();
while (FALSE) {      // *** Set to TRUE to enable ***
    check_camera();
    sleep(15);            // Scan interval duration
}

function check_camera() {
    // Save image from IP camera
    // https://www.geeksforgeeks.org/php/saving-an-image-from-url-in-php/
    $url = 'http://localhost:8888/out.jpg'; 
    $img = 'image.jpg';

    // Function to write image into file
    file_put_contents($img, file_get_contents($url));

    echo "File downloaded!";

    recognizer($img);       // Call recognizer function in camera_api_requester.php
}

$results = ob_get_clean();


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Camera</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>

    <?php include "navbar.php"; ?>

    <div class="min-h-screen bg-gray-100 py-10 px-4">
        <div class="text-2xl font-bold text-center text-black mb-2">My Camera</div>
        
        <div>
            <img src="image.jpg?t=<?php echo time(); ?>"
                 alt="Camera snapshot"
                 width="600"
                 class="mx-auto">
        </div>

        <div class="text-center">
            <?php echo $results; ?>
        </div>

    </div>
</body>

</html>