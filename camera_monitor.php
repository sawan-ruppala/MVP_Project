<?php

require_once 'camera_api_requester.php';

$img = 'test1.jpg';  // *** Uncomment and modify this value to test different images manually ***
recognizer($img);    // *** Uncomment to manually test ***

while (FALSE) {      // *** Set to TRUE to enable ***
    check_camera();
    sleep(30);            // Scan interval duration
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

?>

