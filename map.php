<?php
session_start();

include "db.php";

include "coordinate.php";

//default map
$lat = 49.2827;
$long = -123.1207;


//testing array data
$cars = array(
    array("id" => 1, "Title" => "Ford",       "lat" => 49.2827,  "long" => -123.1207, "cost" => 15000),
    array("id" => 2, "Title" => "BMW",        "lat" => 49.28255, "long" => -123.12034, "cost" => 30000),
    array("id" => 3, "Title" => "Saab",       "lat" => 49.2853,  "long" => -123.12022, "cost" => 25000),
    array("id" => 4, "Title" => "Land Rover", "lat" => 49.9632,  "long" => -123.677,  "cost" => 40000),
);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    //additional support to check if searchbar empty
    $searchbar = $_POST["searchbar"] ?? 'Vancouver, BC';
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
    <div class="min-h-screen bg-gray-100 px-6 py-8">

        <form method="POST" class="flex gap-2 mb-2">

            <input type="text" id="searchbar" name="searchbar" placeholder="Type an Address"
                class="border border-gray-300 px-4 py-3 w-1/5">

            <button type="submit" class="bg-slate-600 text-white font-bold py-2 px-4 rounded w-1/5">Submit</button>

        </form>


        <!--  LeafletJS Map Part   -->

        <div class="flex items-center justify-center h-screen bg-gray-100">
            <div id="map" class="w-full max-w-7xl h-[600px]"></div>
        </div>

        <script>
            var map = L.map('map').setView([<?php echo $lat; ?>, <?php echo $long; ?>], 18);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            <?php foreach ($cars as $car): ?>

                // variables from PHP to Javascript
                var long = <?php echo $car['long']; ?>;
                var lat = <?php echo $car['lat']; ?>;
                var title = "<?php echo $car['Title']; ?>";
                var cost = "<?php echo $car['cost']; ?>";

                var marker = L.marker([lat, long]).addTo(map);

                var form = 
                '<form action="welcome.php" method="post">' +
                '<input type="hidden" name="name" value="<?php echo $car['id']; ?>"><br>' +
                '<input class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" type="submit" value="Book Now">' +
                '</form>';


                //displays title and cost, will have to do form later. 
                marker.bindPopup( "<b>" + title + "</b>" + "<br>" + cost + "<br>" + form);

            <?php endforeach; ?>
        </script>

    </div>
</body>