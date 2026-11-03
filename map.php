<?php

include "db.php";

include "coordinate.php";

//default map
$lat = 49.2827;
$long = -123.1207;

//retrieves the coordinates for searchbar
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $searchbar = $_POST["searchbar"] ?? 'Vancouver, BC';

    //gets array of coordinates from get_coordinates function
    [$long, $lat] = get_coordinates($searchbar);

}


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>


    <!--
    
    
    #Initiates the CDN network for Leaflet.JS, this is version 1.9.4.
    
    https://leafletjs.com/examples-v1/quick-start
    
    -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="anonymous">

    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="anonymous"></script>
</head>


<body>



    <!--  Includes Navbar   -->
    <?php include "navbar.php"; ?>


    <!-- Searchbar for typing address to focus on specific area -->
    <div class="min-h-screen bg-gray-100 px-6 py-8 mb-4">

        <form method="POST" class="flex gap-2">

            <input type="text" id="searchbar" name="searchbar" placeholder="Type an Address"
                class="border border-gray-300 px-4 py-3 w-1/5">

            <button type="submit"
                class="bg-slate-600 text-white font-bold py-2 px-4 rounded w-1/5">Submit</button>

        </form>


        <!--  LeafletJS Map Part   -->

        <div class="flex items-center justify-center h-screen bg-gray-100">
            <div id="map" class="w-full max-w-7xl h-3/4"></div>
        </div>
        
        <script>

            // Initiates the map with the focused point entered by user
            //default coordinates are set to Vancouver BC as shown in coorddinates.php
            var map = L.map('map').setView([<?php echo $lat; ?>, <?php echo $long; ?>], 18);

            //adds tile layer of default OpenStreetMap as the tile layer. 
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);


        </script>

    </div>
</body>