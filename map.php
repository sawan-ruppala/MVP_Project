<?php
session_start();

include "db.php";

include "coordinate.php";

//if user hasnt signed in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}


//default map
$lat = 49.2827;
$long = -123.1207;

//Selects all the driveways
//get the driveway info from the database
$stmt = $conn->prepare("SELECT * FROM driveways WHERE owner_id != ? AND status = 'open'");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$driveway = $stmt->get_result();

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

            //saved markers as an array, for some reason, you have to use an array to store them all
            var markers = [];

            //goes through each row and adds them individually
            <?php while ($driveways = $driveway->fetch_assoc()): ?>

                //had to echo location as an int to be able to use in booking.php when time to book. 

                var long = <?php echo $driveways['long']; ?>;
                var lat = <?php echo $driveways['lat']; ?>;
                var title = <?php echo json_encode(htmlspecialchars($driveways['title'])); ?>;
                var cost = <?php echo json_encode('$' . $driveways['hourly_cost'] . '/hr'); ?>;

                var marker = L.marker([lat, long]).addTo(map);

                var form =
                    '<form action="booking.php" method="post">' +
                    '<input type="hidden" name="name" value="<?php echo (int) $driveways['id']; ?>">' +
                    '<input class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" type="submit" value="Book Now">' +
                    '</form>';

                marker.bindPopup("<b>" + title + "</b><br>" + cost + "<br>" + form);

                //pushes all markers everytime to ensure no driveways are lost.
                markers.push(marker);

             <?php endwhile; ?>

        </script>

    </div>
</body>