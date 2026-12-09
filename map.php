
<?php
session_start();

include "db.php";

include "coordinate.php";


$user_id = $_SESSION["user_id"] ?? "";

//default map
$lat = 49.2827;
$long = -123.1207;

//Selects all the driveways
//get the driveway info from the database
$stmt = $conn->prepare("SELECT * FROM driveways WHERE status = 'open'");
$stmt->execute();
$driveway = $stmt->get_result();

//Stores all driveways into an array to be used for displaying in the sidebar and map
$driveway_list = $driveway->fetch_all(MYSQLI_ASSOC);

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
    <title>Search Driveways</title>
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


<body class="bg-slate-50">



    <!--  Includes Navbar   -->
    <?php include "navbar.php"; ?>


    <main class="max-w-screen-2xl mx-auto px-6 py-8">

        <div class="mb-6">

            <h1 class="text-3xl font-bold text-gray-900">
                Search Driveways
            </h1>

        </div>


        <!-- Searchbar for typing address to focus on specific area -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">

            <form method="POST" class="flex flex-col sm:flex-row gap-3">

                <input type="text" id="searchbar" name="searchbar" placeholder="Type an Address"
                    value="<?php echo htmlspecialchars($searchbar ?? ''); ?>"
                    class="border border-gray-300 rounded-lg px-4 py-3 flex-1 focus:outline-none focus:ring-2 focus:ring-blue-500">

                <button type="Locate"
                    class="bg-slate-800 hover:bg-slate-700 text-white font-semibold py-3 px-8 rounded-lg">
                    Locate
                </button>

            </form>

        </div>

        <!-- Splits the page into 3 columns, 1 for the driveway list and 2 for the map -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

          
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 h-[650px] overflow-y-auto">

                <h2 class="text-xl font-semibold text-gray-900">
                    Available Parking
                </h2>

                <!-- displays the total number of available driveways -->
                <p class="text-sm text-gray-500 mt-1 mb-5">
                    <?php echo count($driveway_list); ?> parking listings
                </p>

                <!-- Checks if there are any driveways to display if none displays a message-->
                <?php if (empty($driveway_list)): ?>

                    <p class="text-gray-500 text-sm">
                        No parking listings found.
                    </p>

                <?php endif; ?>

                <!--Loops through driveways and assigns them an index to be later called by focusMarker for displaying-->
                <?php foreach ($driveway_list as $index => $driveways): ?>

                    <div class="border border-gray-200 rounded-xl p-4 mb-4 hover:shadow-md transition">

                        <div class="flex justify-between items-start gap-2">

                            <h3 class="font-semibold text-gray-900">
                                <?php echo htmlspecialchars($driveways['title']); ?>
                            </h3>

                                <!--displays your driveway in top right of listing if driveway is owned by user  -->
                                <?php if ($driveways["owner_id"] == $user_id): ?>

                                    <span class="bg-blue-50 text-blue-700 text-xs font-medium px-2 py-1 rounded-full">
                                        Your Driveway
                                    </span>
                                
                                    <?php endif; ?>
                            <span class="bg-green-50 text-green-700 text-xs font-medium px-2 py-1 rounded-full">
                                Open
                            </span>

                        </div>


                        <p class="text-sm text-gray-500 mt-2">
                            <?php echo htmlspecialchars($driveways['address']); ?>
                        </p>


                        <div class="mt-4">

                            <span class="text-xl font-bold text-slate-800">
                                $<?php echo number_format($driveways['hourly_cost'], 2); ?>
                            </span>

                            <span class="text-sm text-gray-500">
                                / hour
                            </span>

                        </div>


                        <div class="flex gap-2 mt-4">
                            <!-- passes the index of the driveway to focusMarker function to be able to locate it on the map-->
                            <button type="button"
                                onclick="focusMarker(<?php echo $index; ?>)"
                                class="flex-1 border border-gray-300 hover:bg-gray-100 text-gray-700 text-sm font-medium py-2 px-3 rounded-lg">

                                View on Map

                            </button>

                            <!-- Passes the id of the chosen driveway to booking.php-->
                            <form action="booking.php" method="post" class="flex-1">

                                <input type="hidden" name="name"
                                    value="<?php echo (int) $driveways['id']; ?>">

                                <button type="submit"
                                    class="w-full bg-slate-800 hover:bg-slate-700 text-white text-sm font-medium py-2 px-3 rounded-lg">

                                    Book Now

                                </button>

                            </form>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>


            <!--  LeafletJS Map Part   -->

            <div class="lg:col-span-2">

                <div id="map"
                    class="w-full h-[650px] rounded-xl border border-gray-200 shadow-sm z-0">
                </div>

            </div>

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
            <?php foreach ($driveway_list as $driveways): ?>

                //had to echo location as an int to be able to use in booking.php when time to book. 

                var long = <?php echo $driveways['long']; ?>;
                var lat = <?php echo $driveways['lat']; ?>;
                var title = <?php echo json_encode(htmlspecialchars($driveways['title'])); ?>;
                var cost = <?php echo json_encode('$' . $driveways['hourly_cost'] . '/hr'); ?>;

                var marker = L.marker([lat, long]).addTo(map);

                var form =
                    '<form action="booking.php" method="post">' +
                    '<input type="hidden" name="name" value="<?php echo (int) $driveways['id']; ?>">' +
                    '<input class="bg-slate-800 hover:bg-slate-700 text-white font-bold py-2 px-4 rounded-lg mt-2" type="submit" value="Book Now">' +
                    '</form>';

                marker.bindPopup("<b>" + title + "</b><br>" + cost + "<br>" + form);

                //pushes all markers everytime to ensure no driveways are lost.
                markers.push(marker);

             <?php endforeach; ?>


            //function to focus on the selected driveway from the sidebar
            function focusMarker(index) {

                //gets the marker from the array based on the index given
                var marker = markers[index];

                //checks if the marker exists
                if (marker) {

                    //centers the map based on the markers coordinates
                    map.setView(marker.getLatLng(), 18);

                    //opens the popup of the selected driveway
                    marker.openPopup();

                }

            }

        </script>

    </main>

</body>

</html>
