<?php

require_once 'camera_response_processor.php';


$img = 'test1.jpg';  // *** Uncomment and modify this value to test different images ***
recognizer($img);    // *** Uncomment to manually test ***


function recognizer($img) {
    
    header('Content-Type: application/json');

    // Create CURL file
    $cFile = curl_file_create(
        realpath($img),$img,basename($img)
    );

    // Data to send to Plate Recognizer
    $data = [
        'upload' => $cFile,
        'config' => json_encode([
            'detection_mode' => 'vehicle'
        ]),
    ];


    // Initialize CURL
    $ch = curl_init('https://api.platerecognizer.com/v1/plate-reader/');

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_2TLS);

    // API authentication
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Token 79ee41c29a43cff454bcf1b38774067caf99cd37'
    ]);

    // Execute request
    $result = curl_exec($ch);

    // Check for CURL errors
    if ($result === false) {

        echo json_encode([
            'error' => curl_error($ch)
        ]);

        curl_close($ch);
        exit;
    }

    curl_close($ch);

    // Return Plate Recognizer response
    echo $result;

    // Extract plate value and vehicle type from JSON response
    $data = json_decode($result, true);
    $plate = $data['results'][0]['plate']['props']['plate'][0]['value'];
    $vehicle = $data['results'][0]['vehicle']['type'];

    echo "\n$plate";
    echo "\n$vehicle";

    process_results($plate, $vehicle);  // Pass plate value and vehicle type to processing function in camera_response_processor.php
}

?>

